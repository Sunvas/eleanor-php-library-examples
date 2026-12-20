<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,Template};

require \dirname(__DIR__).'/library/core.php';

$T=new Template([[
	'table'=>function(array$rows,...$d):string{
		$content='';

		foreach($rows as $name=>$type)
		{
			$name=\htmlspecialchars($name);
			$type=\htmlspecialchars($type);
			$content.="<tr><th scope=\"row\">$name</th><td>$type</td></tr>";
		}

		return "<table><tbody>$content</tbody></table>";
	},

	'index'=>function(string$title,string$content,...$d):string{
		$title=\htmlspecialchars($title);

		return<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>$title · Eleanor PHP Library</title>
</head>
<body>
	<h1>$title</h1>
	$content
</body>
</html>
HTML;
	}
]]);

$rows=[
	'HTML'=>'text/html',
	'JSON'=>'application/json',
	'Text'=>'text/plain'
];

Output::SendHeaders(Output::HTML,200,0);

# The rendered table becomes the content argument of index().
echo $T->table($rows)->content->index('Content flow');
