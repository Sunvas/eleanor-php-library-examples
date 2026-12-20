<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Output;

require \dirname(__DIR__).'/library/core.php';

# Uncomment the next line to see how EPL reports an error.
# CallMissedFunction();

if(isset($_GET['text']))
{
	Output::SendHeaders(Output::TEXT,200,0);
	echo'Hello, world!';
}
elseif(isset($_GET['json']))
{
	Output::SendHeaders(Output::JSON,200,0);
	echo \json_encode([
		'ok'=>true,
		'text'=>'Hello, world!'
	]);
}
else
{
	Output::SendHeaders(Output::HTML,200,0);
	echo<<<'HTML'
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hello, world! · Eleanor PHP Library</title>
</head>
<body>
	<h1>Hello, world!</h1>
</body>
</html>
HTML;
}
