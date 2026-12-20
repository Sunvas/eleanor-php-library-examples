<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Files;

if(\PHP_SAPI!=='cli')
	exit(1);

require \dirname(__DIR__).'/library/core.php';

# Use a disposable stream; no permanent files are touched.
$fh=\fopen('php://temp','w+b');

try{
	\fwrite($fh,'Hello, world!');
	$diff=Files::FReplace($fh,'Eleanor',7,5);
	\rewind($fh);
	echo \stream_get_contents($fh),\PHP_EOL;
	echo "Size change: $diff bytes",\PHP_EOL;

	$diff=Files::FReplace($fh,'PHP',7,7);
	\rewind($fh);
	echo \stream_get_contents($fh),\PHP_EOL;
	echo "Size change: $diff bytes",\PHP_EOL;
}finally{
	\fclose($fh);
}
