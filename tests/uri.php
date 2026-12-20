<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Uri;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$old=$_SERVER['REQUEST_URI'];
$raw=Uri::$raw;

try{
	# nginx supplies a decoded path. REQUEST_URI still contains the encoded path and query.
	$_SERVER['CLEAN_URI']='/hello world';
	Check('Uri::Clean CLEAN_URI',Uri::Clean()==='hello world');
	unset($_SERVER['CLEAN_URI']);

	Check('Uri::Clean fallback',Uri::$raw==='hello%20world?x=1' && Uri::Clean()==='hello world');

	Uri::$raw='';
	$_SERVER['REQUEST_URI']='/';
	Check('Uri::Clean root',Uri::Clean()==='');

	Uri::$raw='index.php?page=2';
	$_SERVER['REQUEST_URI']='/index.php?page=2';
	Check('Uri::Clean classic',Uri::Clean()==='');

	Check('Uri::Make',Uri::Make(['news','hello world'])==='news/hello%20world');
	Check('Uri::Make q',Uri::Make(['a'],'/',['x'=>1])==='a/?x=1');

	Check('Uri::Query raw fragments',Uri::Query(['page=2','sort'=>'name'])==='?page=2&amp;sort=name');
	Check('Uri::Query nested',Uri::Query(['f'=>['a'=>'x','b'=>[1,2]]])==='?f%5Ba%5D=x&amp;f%5Bb%5D%5B%5D=1&amp;f%5Bb%5D%5B%5D=2');
	Check('Uri::Query list nested',Uri::Query(['l'=>['x','y']])==='?l%5B%5D=x&amp;l%5B%5D=y');
	Check('Uri::Query flags',Uri::Query(['a'=>false,'b'=>true])==='?b');

	Same('Raw query separator',Uri::Query(['a'=>'x y','b'=>2],d:'&'),'?a=x+y&b=2');
	Same('Only query parameters',Uri::Make([],q:['page'=>2]),'?page=2');
}finally{
	$_SERVER['REQUEST_URI']=$old;
	Uri::$raw=$raw;
	unset($_SERVER['CLEAN_URI']);
}
