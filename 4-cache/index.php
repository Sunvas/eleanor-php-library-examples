<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Cache\Serialized,Output};
use Eleanor\Library;

require \dirname(__DIR__).'/library/core.php';
require \dirname(__DIR__).'/shared/directory.php';

$path=TemporaryDirectory('cache');
if($path===false)
{
	Output::SendHeaders(Output::TEXT,503,0);
	exit('Cache directory unavailable.');
}

Library::$logs=$path;
$Cache=new Serialized($path);
$data=$Cache->Get('time');
$hit=$data!==null;

if(!$hit)
{
	$data=\time();
	$Cache->Put('time',$data,12);
}

# False is a value, not a cache miss.
if($Cache->Get('flag')===null)
	$Cache->Put('flag',false,12);

Output::SendHeaders(Output::TEXT,200,0);
echo $hit ? 'HIT' : 'MISS',\PHP_EOL;
echo 'Cached UTC time: ',\gmdate('H:i:s',$data),\PHP_EOL;
echo 'Stored false: ',\var_export($Cache->Get('flag'),true),\PHP_EOL;
echo 'Missing value: ',\var_export($Cache->Get('missing'),true),\PHP_EOL;
