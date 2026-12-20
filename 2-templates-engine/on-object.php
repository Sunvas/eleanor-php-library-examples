<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$T=new Template(__DIR__.'/templates/object.php');
$T['site']='Eleanor PHP Library';

$content=$T->head('Eleanor & PHP')
	->header('Template engine')
	->main('<p>Main content</p>')
	->footer('Footer content')
	->foot();

Output::SendHeaders(Output::HTML,200,0);
echo$content;
