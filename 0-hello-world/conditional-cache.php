<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Output;

require \dirname(__DIR__).'/library/core.php';

# SendHeaders treats a string as an ETag and an integer as a lifetime in seconds.
$modified=\filemtime(__FILE__);
$etag=(string)$modified;

# Include the ETag in both the 200 and 304 responses.
Output::SendHeaders(Output::HTML,200,$etag);
if(Output::Return304($etag))
	return;

$date=\gmdate('Y-m-d H:i:s',$modified);
echo<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Conditional cache · Eleanor PHP Library</title>
</head>
<body>
	<h1>Conditional cache</h1>
	<p>This file was last modified on $date UTC.</p>
	<p>Reload the page and check the response status in the Network tab of your browser.</p>
</body>
</html>
HTML;
