<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$T=new Template([
	__DIR__.'/files/',
	['nl'=>\PHP_EOL.\PHP_EOL]
]);
$T['site']='Eleanor PHP Library';

$content=$T->head(['title'=>'Eleanor & PHP'])->nl();

# New sources take precedence for subsequent calls. The inline nl template stays available.
$T[]=__DIR__.'/templates/object.php';
$content->header('Template engine')->nl()->main('<p>Main content</p>')->nl();

$T[]=__DIR__.'/templates/array.php';
$content->footer('Footer content')->nl()->foot();

Output::SendHeaders(Output::HTML,200,0);
echo$content;
