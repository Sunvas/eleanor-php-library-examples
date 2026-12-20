<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Cache,E};
use Eleanor\Classes\Cache\Serialized;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$C=new Serialized($dir.'/');

Same('Missing value',$C->Get('missing'),null);
foreach(['string'=>'false','empty'=>'','bool'=>false,'zero'=>0,'array'=>['a'=>1]] as $key=>$value)
{
	$C->Put($key,$value,0);
	Same("Serialized round trip $key",$C->Get($key),$value);
	$C->Delete($key);
	Same("Deleted $key",$C->Get($key),null);
}

$C->Put('ttl','value',60);
Same('Fresh TTL',$C->Get('ttl'),'value');

# Serialized stores expiration in mtime; move it to the past without sleeping.
Check('Set expired timestamp',\touch($dir.'/ttl.s',\time()-60));
\clearstatcache(true,$dir.'/ttl.s');
Same('Expired TTL',$C->Get('ttl'),null);
$C->Delete('ttl');

# The manager selects Memcached automatically when the extension is present.
# Do not contact an external cache unless the operator opted in.
if(\extension_loaded('memcached') && !isset($opts['memcached']))
{
	Skip('Cache manager with Memcached extension requires --memcached');
	return;
}

if(isset($opts['memcached']) && !\extension_loaded('memcached'))
	throw new \RuntimeException('--memcached requires the Memcached extension');

$C=new Cache($dir.'/');
if(isset($opts['memcached']) && !$C->Engine instanceof Cache\Memcached)
	throw new \RuntimeException('Memcached unavailable, cache manager fell back to files');
$key='epl-test-'.\bin2hex(\random_bytes(16));
$data=['title'=>'Eleanor'];

try{
	$C->Put($key,$data,0,true);
	Same('Manager round trip',$C->Get($key),$data);
	$C->Delete($key);
	Same('Backup ignored by default',$C->Get($key),null);
	Same('Restore without expiration',$C->Get($key,0),$data);
	Same('Restored live value',$C->Get($key),$data);
	$C->Delete($key);
	Same('First caller regenerates',$C->Get($key,60),null);
	Same('Subsequent caller receives restored value',$C->Get($key),$data);
	$C->Put($key,null,backup:true);
	Same('Null removes live and backup',$C->Get($key,0),null);

	try{
		$C->Get('../invalid');
		Check('Invalid key rejected',false);
	}catch(E){
		Check('Invalid key rejected',true);
	}
}finally{
	$C->Delete($key,true);
}
