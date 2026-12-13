<?php
namespace WhatEverYouWant;
use Eleanor\Classes\Output;

require __DIR__.'/library/core.php';

//Use the file modification time as the validator for this example.
$modified=filemtime(__FILE__);
$etag=(string)$modified;

//Send the ETag on both the 200 and 304 responses.
Output::SendHeaders(Output::HTML,200,$etag);
if(Output::Return304($etag))
	return;

$date=gmdate('Y-m-d H:i:s',$modified);
echo<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Conditional cache :: Eleanor PHP Library demo</title>
</head>
<body>
	<h1>Conditional cache</h1>
	<p>The browser can revalidate its cached copy with the ETag. Last modified: {$date} UTC.</p>
</body>
</html>
HTML;