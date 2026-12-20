<?php
namespace WhatEverYouWant;

use Eleanor\Classes\E;
use Eleanor\Library;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$log=Library::$logs.'php';

# Corrupt index recovery.
\file_put_contents("$log.log","old entry\n\n");
\file_put_contents("$log.json",'{broken');

(new E('First entry',E::PHP,file:'t.php',line:1))->Log();
Check('Corrupt index backed up',\count(\glob($log.'.*.corrupt'))===1);
Check('Existing log preserved',\str_contains(\file_get_contents("$log.log"),'old entry'));

# The first entry grows when the counter changes from 9 to 10.
(new E('Second entry',E::PHP,file:'t.php',line:2))->Log();
for($i=1;$i<10;$i++)
	(new E('First entry',E::PHP,file:'t.php',line:1))->Log();

$content=\file_get_contents("$log.log");
$index=\json_decode(\file_get_contents("$log.json"),true,flags:\JSON_THROW_ON_ERROR);
Same('Exactly two groups',\count($index),2);

foreach(['First entry'=>10,'Second entry'=>1] as $msg=>$n)
{
	$entry=\array_find($index,fn($item)=>$item[2]['m']===$msg);
	Check("Index contains $msg",$entry!==null);

	if($entry!==null)
	{
		[$offset,$length,$data]=$entry;
		Same("Group counter for $msg",$data['n'],$n);
		$part=\substr($content,$offset,$length);
		Check("Index points to $msg",\str_starts_with($part,$msg) &&
			\str_contains($part,"total: $n"));
	}
}
