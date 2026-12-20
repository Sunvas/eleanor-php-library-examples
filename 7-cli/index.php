<?php
namespace WhatEverYouWant;

use Eleanor\Classes\CLI;

if(\PHP_SAPI!=='cli')
	exit(1);

require \dirname(__DIR__).'/library/core.php';

$C=new CLI();

# Multiple styles can share a single ANSI sequence.
$C->bold->CYAN('Checking example files')->reset(\PHP_EOL)->Write();

foreach(['index.php','README.md','README.ru.md'] as $file)
{
	$R=\is_file(__DIR__.'/'.$file) ? $C->green('OK') : $C->red('MISSING');
	$R->reset('  ')->Concat($file.\PHP_EOL)->Write();
}

# Reuse a secondary builder to replace the previous line.
$P=clone$C;
foreach([100,50,0] as $left)
{
	$P->yellow("Remaining: $left")->reset()->Write(cr:true);
	\usleep(250000);
}
$P->GREEN('Done')->reset()->Write();
echo \PHP_EOL;
