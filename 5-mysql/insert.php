<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{MySQL,Output};

require \dirname(__DIR__).'/library/core.php';

$data=[
	['name'=>'Notebook','price'=>8,'note'=>'Plain'],
	['name'=>'Desk lamp','price'=>24,'note'=>null]
];

# The first row determines the column order.
[$sql,$args]=MySQL::Insert4($data);

Output::SendHeaders(Output::TEXT,200,0);
echo "INSERT INTO `products`$sql\n",\json_encode($args),\PHP_EOL;
