<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{CLI,E};

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$C=new CLI();
$s=(string)$C->RED('Error')->reset(\PHP_EOL);
Check('CLI colored',$s==="\e[91mError\e[0m".\PHP_EOL);

# Flow interface: primary stays untouched by the chain
Check('CLI original clean',(string)$C==='');

# Textless call opens the sequence, next call with text closes it
$s=(string)$C->RED->GREEN('x')->reset(\PHP_EOL);
Check('CLI chained styles',$s==="\e[91;92mx\e[0m".\PHP_EOL);

# Concat closes an opened style with 'm'
$s=(string)$C->RED->Concat('x')->reset(\PHP_EOL);
Check('CLI Concat closes open style',$s==="\e[91mx\e[0m".\PHP_EOL);

# Byte length: strlen, not mb — 'мир' is 6 bytes. length is readable (protected(set) restricts writes)
$c=$C->GREEN('мир');
Check('CLI byte length (UTF-8)',$c->length===6);
Check('CLI length primary untouched',$C->length===0);

# __invoke returns a fragment without touching the accumulator
$s=$C('red','x');
Check('CLI invoke fragment',$s==="\e[31mx");
Check('CLI invoke no accumulate',(string)$C==='');

# Regular (non-bright) color
$s=(string)$C->red('x');
Check('CLI regular color',$s==="\e[31mx");

# Multiple opened styles closed by Concat
$s=(string)$C->RED->bold->Concat('x')->reset(\PHP_EOL);
Check('CLI multi-open Concat',$s==="\e[91;1mx\e[0m".\PHP_EOL);

# CLI unknown style
Check('CLI unknown style throws',(function(){
	try{ (string)(new CLI())->BOLD('x'); }
	catch(E$e){ return true; }
	return false;
})());

$fh=\fopen('php://temp','w+b');
try{
	$C=clone (new CLI());
	$C->Concat('abcdef')->Write($fh,cr:true);
	$C->Concat('xy')->Write($fh,cr:true);
	\rewind($fh);
	Same('CLI overwrites previous line',\stream_get_contents($fh),"abcdef\rxy    \r");
}finally{
	\fclose($fh);
}
