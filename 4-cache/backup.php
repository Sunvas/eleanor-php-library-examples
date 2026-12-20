<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Cache,Output};
use Eleanor\Library;

require \dirname(__DIR__).'/library/core.php';
require \dirname(__DIR__).'/shared/directory.php';

$path=TemporaryDirectory('backup');
if($path===false)
{
	Output::SendHeaders(Output::TEXT,503,0);
	exit('Cache directory unavailable.');
}

Library::$logs=$path;
$Cache=new Cache($path);
$key='prices-'.\bin2hex(\random_bytes(8));
$data=['notebook'=>8,'lamp'=>24];
$ttl=isset($_GET['permanent']) ? 0 : 10;

try{
	$Cache->Put($key,$data,60,backup:true);
	$Cache->Delete($key);

	$missing=$Cache->Get($key);
	$first=$Cache->Get($key,$ttl);
	$next=$Cache->Get($key);
}finally{
	$Cache->Delete($key,backup:true);
}

Output::SendHeaders(Output::TEXT,200,0);
echo 'Engine: ',$Cache->Engine::class,\PHP_EOL;
echo 'Get(key): ',\json_encode($missing),\PHP_EOL;
echo "Get(key,$ttl): ",\json_encode($first),\PHP_EOL;
echo 'Get(key): ',\json_encode($next),\PHP_EOL;
