<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Template,E};

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

# Array source: string and closure templates. __invoke returns the fragment directly,
# without touching the accumulator (Append contract). Positional args are passed as-is;
# wrapping into an array is needed only for dir sources (see below).
$T=new Template([['header'=>fn($t)=>"<h>$t</h>",'page'=>'PAGE']]);
Check('Template closure tpl',$T('header','Title')==="<h>Title</h>");
Check('Template string tpl',$T('page')==='PAGE');

# A source added after the first render also takes precedence.
$T=new Template([['x'=>'LOW'],['x'=>'HIGH']]);
Check('Template priority (last source wins)',$T('x')==='HIGH');
$T[]=['x'=>'NEW'];
Check('Template priority after rendering',$T('x')==='NEW');

# Default variables (second ctor arg): passed to every render, string keys become named args
$T=new Template([['t'=>fn($v)=>"[$v]"]],['v'=>'D']);
Check('Template default var',$T('t')==='[D]');

# Computed variables (third ctor arg): closures evaluated on every render
$T=new Template([['t'=>fn($v)=>"[$v]"]],[],['v'=>fn()=>'C']);
Check('Template computed var',$T('t')==='[C]');

# ArrayAccess writes go to default vars; &offsetGet returns a reference,
# so writing into null auto-vivifies the nested array
$T=new Template();
$T['a']['b']='x';
Check('Template nested var autovivification',$T['a']['b']==='x');

# Content flow: only fluent calls accumulate into storage, $T('x') does NOT.
# body() accumulates, ->content passes the stored fragment as the content variable,
# and wrap() renders it. Cast the final secondary builder to a string.
$T=new Template([['body'=>'BODY','wrap'=>fn($content)=>"<w>$content</w>"]]);
Check('Template content flow',(string)$T->body()->content->wrap()==='<w>BODY</w>');

# Fluent chains share registered sources and variables with the primary builder.
$T=new Template([['t'=>fn($k)=>"[$k]",'u'=>fn($k,$j)=>"<$j>"]]);
$T['k']=static fn()=>'V';
$C=$T->t();
Same('Fluent chain reads computed',(string)$C,'[V]');
$C['j']=static fn()=>'W';
Same('Fluent chain writes shared computed',$T('u'),'<W>');

$T=new Template([['item'=>fn(int$n)=>"[$n]"]]);
$A=$T->item(1);
$B=$T->item(2);
$A->item(3);
Same('Independent first chain',(string)$A,'[1][3]');
Same('Independent second chain',(string)$B,'[2]');
Same('Drained chain',(string)$A,'');

$T=new Template([['t'=>fn($v)=>"$v"]]);
$n=0;
$T['v']=static function()use(&$n){return ++$n;};
Same('Computed first render',$T('t'),'1');
Same('Computed second render',$T('t'),'2');
$T['v']='fixed';
Same('Default replaces computed',$T('t'),'fixed');

$T[]=new class {
	function t(string$v):string
	{
		return "object:$v";
	}
};
Same('Object overrides array',$T('t'),'object:fixed');

# Extra default variables are collected as named variadic arguments.
$T=new Template();
$T[]=new class {
	function head(string$title,...$d):string
	{
		return $title.' · '.$d['site'];
	}
};
$T['site']='Eleanor PHP Library';
Same('Object variadic default',$T('head','Title'),'Title · Eleanor PHP Library');
Same('Named argument overrides default',$T('head',title:'Title',site:'Custom'),'Title · Custom');
Same('Override lasts one call',$T('head','Title'),'Title · Eleanor PHP Library');

try{
	$T('Head','Title');
	Check('Template names are case-sensitive',false);
}catch(E){
	Check('Template names are case-sensitive',true);
}

# A directory template receives the array entries as local variables.
\file_put_contents($dir.'/card.php','<card><?= $title ?></card>');
$T=new Template([$dir]);
Check('Template dir tpl',$T('card',['title'=>'X'])==='<card>X</card>');
\unlink($dir.'/card.php');
