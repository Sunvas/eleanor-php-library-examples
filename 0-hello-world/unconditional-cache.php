<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Output;

require \dirname(__DIR__).'/library/core.php';

# Allow the browser to reuse this response for one hour.
Output::SendHeaders(Output::HTML,200,3600);
$date=\gmdate('Y-m-d H:i:s');
echo<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Unconditional cache · Eleanor PHP Library</title>
</head>
<body>
	<h1>Unconditional cache</h1>
	<p>PHP generated this page at $date UTC. Your browser can reuse it for one hour.</p>
</body>
</html>
HTML;
