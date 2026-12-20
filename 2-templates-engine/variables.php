<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$T=new Template([[
	'item'=>fn(int$n,string$title,string$time)=>"$title $n ($time UTC)\n"
]]);

$T['title']='Item';
$T['time']=static fn()=>\gmdate('H:i:s');

Output::SendHeaders(Output::TEXT,200,0);

# Direct invocation returns a fragment, fluent calls build independent strings.
echo $T('item',0);

$A=$T->item(1);
$B=$T->item(2);
$A->item(3);

echo $A,$B;
