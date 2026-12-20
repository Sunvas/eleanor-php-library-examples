<?php
namespace WhatEverYouWant;

use Eleanor\Assign;
use Eleanor\Classes\Output;

require \dirname(__DIR__).'/library/core.php';

$calls=0;
$Report=null;

# Pass the order amounts to the deferred calculation.
Assign::Bind($Report,function(array$orders)use(&$calls):object{
	$calls++;

	return (object)[
		'count'=>\count($orders),
		'total'=>\array_sum($orders)
	];
},[12,18,24]);

$steps=[$calls];
$open=($_GET['report'] ?? '')==='1';

if($open)
{
	$count=$Report->count;
	$steps[]=$calls;

	$total=$Report->total;
	$steps[]=$calls;
}

$ru=($_GET['lang'] ?? '')==='ru';

Output::SendHeaders(Output::HTML,200,0);
require __DIR__.'/page.php';
