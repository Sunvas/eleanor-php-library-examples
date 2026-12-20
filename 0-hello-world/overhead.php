<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Output;

$memory=\memory_get_usage();
$start=\hrtime(true);

require \dirname(__DIR__).'/library/core.php';

$elapsed=\hrtime(true)-$start;
$memory=\memory_get_usage()-$memory;

Output::SendHeaders(Output::HTML,200,0);
echo<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Overhead · Eleanor PHP Library</title>
</head>
<body>
	<h1>Loading Eleanor PHP Library</h1>
	<p>Load time <b>$elapsed ns</b></p>
	<p>Change in PHP memory usage <b>$memory bytes</b></p>
</body>
</html>
HTML;
