<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{E,TOTP};

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

if(!isset($opts['http']))
{
	Skip('HTTP checks require --http');
	return;
}

$base=$opts['http'];

function Request(string$url,array$headers=[],?array$form=null):array
{
	$http=[
		'ignore_errors'=>true,
		'follow_location'=>0,
		'timeout'=>5
	];
	if($form!==null)
	{
		$headers[]='Content-Type: application/x-www-form-urlencoded';
		$http['method']='POST';
		$http['content']=\http_build_query($form);
	}
	$http['header']=$headers;
	$context=\stream_context_create(['http'=>$http]);
	$body=\file_get_contents($url,false,$context);
	$raw=\http_get_last_response_headers();

	if($body===false || !$raw)
		throw new \RuntimeException('No HTTP response from '.$url);

	$status=(int)\explode(' ',$raw[0])[1];
	$head=[];
	foreach(\array_slice($raw,1) as $row)
	{
		[$key,$value]=\explode(':',$row,2);
		$head[\strtolower($key)]=\trim($value);
	}

	return [$status,$head,$body];
}

[$status,$head,$body]=Request($base.'/0-hello-world/?text');
Same('Text status',$status,200);
Check('Text MIME type',\str_starts_with($head['content-type'] ?? '','text/plain'));
Same('Text body',$body,'Hello, world!');
Same('No-cache header',$head['cache-control'] ?? null,'no-cache, no-store');

[$status,$head,$body]=Request($base.'/0-hello-world/?json');
Same('JSON status',$status,200);
Check('JSON MIME type',\str_starts_with($head['content-type'] ?? '','application/json'));
Same('JSON body',\json_decode($body,true,flags:\JSON_THROW_ON_ERROR),['ok'=>true,'text'=>'Hello, world!']);

[$status,$head,$body]=Request($base.'/0-hello-world/');
Same('HTML status',$status,200);
Check('HTML MIME type',\str_starts_with($head['content-type'] ?? '','text/html'));
Check('HTML body',\str_contains($body,'<h1>Hello, world!</h1>'));

$url=$base.'/0-hello-world/conditional-cache.php';
[$status,$head,$body]=Request($url);
Same('Initial ETag status',$status,200);
$etag=$head['etag'] ?? '';
Check('ETag present',$etag!=='');
if($etag!=='')
{
	[$status,$head,$body]=Request($url,['If-None-Match: '.$etag]);
	Same('Conditional status',$status,304);
	Same('304 empty body',$body,'');
	Same('304 retains ETag',$head['etag'] ?? null,$etag);
	[$status]=Request($url,['If-None-Match: "not-current"']);
	Same('Unmatched ETag status',$status,200);
}

[$status,$head]=Request($base.'/0-hello-world/unconditional-cache.php');
Same('Unconditional status',$status,200);
Check('Unconditional cache age',\str_contains($head['cache-control'] ?? '','max-age=3600'));

# Reading a second property must not run the factory again.
foreach([''=>['0'],'?report=1'=>['0','1','1']] as $query=>$expected)
{
	[$status,,$body]=Request($base.'/1-delayed-object-creation/'.$query);
	Same("Report status $query",$status,200);
	\preg_match_all('~<dd>(\d+)</dd>~',$body,$steps);
	Same("Report factory calls $query",$steps[1],$expected);
	if($query!=='')
		Check('Report order count and total',\str_contains($body,'3 orders worth $54.'));
}

# The direct call is printed first, followed by two independent chains.
[$status,,$body]=Request($base.'/2-templates-engine/variables.php');
Same('Template variables status',$status,200);
\preg_match_all('/^Item (\d+) \(\d\d:\d\d:\d\d UTC\)/m',$body,$items);
Same('Template chain order',$items[1],['0','1','3','2']);

$pages=[
	'/'=>['PHP examples','9-totp/enroll.php','php 9-totp/index.php'],
	'/?lang=ru'=>'Примеры на PHP',
	'/0-hello-world/overhead.php'=>'Load time',
	'/1-delayed-object-creation/mysqli.php'=>'No connection opened.',
	'/2-templates-engine/on-files.php'=>'File template',
	'/2-templates-engine/on-array.php'=>'Array template',
	'/2-templates-engine/on-object.php'=>'Object template',
	'/2-templates-engine/mixed.php'=>[
		'Eleanor &amp; PHP · File template · Eleanor PHP Library',
		'Template engine — Object template',
		'Footer content — Array template'
	],
	'/2-templates-engine/catalog.php'=>'<li>Notebook',
	'/2-templates-engine/catalog.php?table'=>'<td>Notebook',
	'/2-templates-engine/content.php'=>'<table><tbody><tr><th scope="row">HTML</th><td>text/html</td></tr>',
	'/3-localization/?lang=ru&apples=11&oranges=21'=>'Есть 11 яблок и 21 апельсин.',
	'/3-localization/?lang=en&apples=11&oranges=21'=>'We have 11 apples and 21 oranges.',
	'/4-cache/'=>['Stored false: false','Missing value: NULL'],
	'/5-mysql/insert.php'=>[
		'INSERT INTO `products`(`name`,`price`,`note`) VALUES (?,8,?),(?,24,NULL)',
		'["Notebook","Plain","Desk lamp"]'
	],
	'/6-error-handling/'=>'Error handling'
];

if(!\extension_loaded('memcached') || isset($opts['memcached']))
{
	$prices='{"notebook":8,"lamp":24}';
	$pages['/4-cache/backup.php']=['Get(key): null','Get(key,10): null',"Get(key): $prices"];
	$pages['/4-cache/backup.php?permanent']=['Get(key): null',"Get(key,0): $prices","Get(key): $prices"];
}
else
	Skip('HTTP cache manager checks require --memcached with this extension');

foreach($pages as $url=>$parts)
{
	[$status,,$body]=Request($base.$url);
	Check("Example $url",$status===200 && \array_all((array)$parts,fn($part)=>\str_contains($body,$part)));
}

[$status,$head,$body]=Request($base.'/6-error-handling/?mode=caught');
Same('Caught error status',$status,500);
Same('Caught error response',$body,'Price temporarily unavailable.');

[$status,$head,$body]=Request($base.'/6-error-handling/?mode=json');
Same('Global exception status',$status,503);
Check('Global exception JSON type',\str_starts_with($head['content-type'] ?? '','application/json'));
$data=\json_decode($body,true,flags:\JSON_THROW_ON_ERROR);
Same('Global exception classification',$data['code'],E::DATA);
Same('Global exception message',$data['error'],'Invalid catalog price');
Same('Global exception input',$data['input'],['price'=>-5]);

foreach(['html'=>'text/html','text'=>'text/plain'] as $mode=>$mime)
{
	[$status,$head,$body]=Request($base.'/6-error-handling/?mode='.$mode);
	Same("$mode diagnostic status",$status,503);
	Check("$mode diagnostic response",\str_starts_with($head['content-type'] ?? '',$mime) &&
		\str_contains($body,'Invalid catalog price'));
}

# The browser needs the QR module and a script nonce matching the page policy.
[$status,$head,$body]=Request($base.'/9-totp/vendor/qrcodegen.js');
Check('QR module response',$status===200 && $body!=='' &&
	\str_contains($head['content-type'] ?? '','javascript'));

$url=$base.'/9-totp/enroll.php';
[$status,$head,$body]=Request($url);
Same('TOTP enrollment status',$status,200);
Same('TOTP enrollment no-cache',$head['cache-control'] ?? null,'no-cache, no-store');
Check('QR script allowed by CSP',\str_contains($body,"'./vendor/qrcodegen.js'") &&
	\preg_match('~<script [^>]*nonce="([^"]+)"~',$body,$nonce) &&
	\str_contains($head['content-security-policy'] ?? '',"'nonce-$nonce[1]'"));

# Exercise enrollment, verification and replay protection using one session.
$cookie=\explode(';',$head['set-cookie'] ?? '',2)[0];
$ok=\str_starts_with($cookie,'EPLTOTP=') &&
	\preg_match('~secret=([A-Z2-7]{52})&amp;issuer=~',$body,$m)===1 &&
	\str_contains($body,'algorithm=SHA256&amp;digits=6&amp;period=30');
Check('TOTP enrollment URI and session',$ok);

if(!$ok)
	return;

# Emulate a separate authenticator reading the URI.
function AuthenticatorKey(string$secret):string
{
	$bits=$key='';
	foreach(\str_split($secret) as $char)
		$bits.=\str_pad(\decbin(\strpos('ABCDEFGHIJKLMNOPQRSTUVWXYZ234567',$char)),5,'0',\STR_PAD_LEFT);

	foreach(\str_split(\substr($bits,0,256),8) as $byte)
		$key.=\chr(\bindec($byte));

	return $key;
}

$headers=['Cookie: '.$cookie];
$submit=function(array$form)use($url,$headers):string{
	[$status,$head]=Request($url,$headers,$form);
	if($status!==303 || ($head['location'] ?? '')!=='enroll.php')
		throw new \RuntimeException('Expected a redirect to the enrollment page');

	[$status,,$body]=Request($url,$headers);
	if($status!==200)
		throw new \RuntimeException('Cannot load the enrollment result');

	return $body;
};

$secret=$m[1];
$body=$submit(['action'=>'verify','code'=>'abc']);
Check('TOTP rejects malformed code',\str_contains($body,'Invalid code.'));

$form=['action'=>'verify','code'=>TOTP::Code(AuthenticatorKey($secret))];
Check('TOTP accepts code',\str_contains($submit($form),'Code accepted.'));
[$status,,$body]=Request($url,$headers);
Check('Reload keeps the secret and clears the message',$status===200 &&
	\str_contains($body,$secret) && !\str_contains($body,'id="result"'));
Check('TOTP rejects replay',\str_contains($submit($form),'Code already used or superseded.'));

$body=$submit(['action'=>'reset']);
$rotated=\preg_match('~secret=([A-Z2-7]{52})&amp;issuer=~',$body,$m)===1 && $m[1]!==$secret;
Check('TOTP rotates secret',$rotated);
if($rotated)
{
	$form['code']=TOTP::Code(AuthenticatorKey($m[1]));
	Check('New secret has its own counter',\str_contains($submit($form),'Code accepted.'));
}
