<?php
namespace WhatEverYouWant;

use Eleanor\Classes\E;
use Eleanor\Library;

if(\PHP_SAPI!=='cli' || !isset($argv[1]) || !\is_dir($argv[1]))
	exit(1);

require \dirname(__DIR__).'/library/core.php';

Library::$logs=\rtrim($argv[1],'\\/').'/';

for($i=0;$i<10;$i++)
	(new E('Worker entry',E::PHP,file:'worker.php',line:1))->Log();
