<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$items=['Notebook'=>8,'Desk lamp'=>24,'Pencil set'=>6];
$T=new Template([
	[
		'item'=>fn(string$name,int$price)=>'<li>'.\htmlspecialchars($name).' — $'.$price.'</li>',
		'listing'=>fn(string$content)=>"<ul>$content</ul>",
		'layout'=>fn(string$content)=>"<h1>Catalog</h1>$content"
	]
]);

# Override only the fragments that differ between views.
if(isset($_GET['table']))
	$T[]=[
		'item'=>fn(string$name,int$price)=>'<tr><td>'.\htmlspecialchars($name)."</td><td>\$$price</td></tr>",
		'listing'=>fn(string$content)=>"<table><thead><tr><th>Product</th><th>Price</th></tr></thead><tbody>$content</tbody></table>"
	];

# Start a secondary builder even when there are no items.
$List=clone$T;

foreach($items as $name=>$price)
	$List->item($name,$price);

Output::SendHeaders(Output::HTML,200,0);
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Template overrides · Eleanor PHP Library</title>
</head>
<body>
	<nav><a href="catalog.php">List</a> · <a href="?table">Table</a></nav>
	<?=$List->content->listing()->content->layout()?>
</body>
</html>
