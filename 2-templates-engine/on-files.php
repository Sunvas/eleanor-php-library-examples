<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$T=new Template(__DIR__.'/files/');
$T['site']='Eleanor PHP Library';

$content=$T->head(['title'=>'Eleanor & PHP'])
	->header(['title'=>'Template engine'])
	->main(['content'=>'<p>Main content</p>'])
	->footer(['content'=>'Footer content'])
	->foot();

Output::SendHeaders(Output::HTML,200,0);
echo$content;
