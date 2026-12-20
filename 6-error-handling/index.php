<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{E,Output};
use Eleanor\Library;

require \dirname(__DIR__).'/library/core.php';
require \dirname(__DIR__).'/shared/directory.php';

$path=TemporaryDirectory('errors');
if($path===false)
{
	Output::SendHeaders(Output::TEXT,503,0);
	exit('Log directory unavailable.');
}

Library::$logs=$path;
$mode=$_GET['mode'] ?? '';

if($mode==='caught')
{
	try{
		throw new E('Invalid catalog price',E::DATA,hint:'Correct the catalog data.',input:['price'=>-5]);
	}catch(E$E){
		$E->Log();
		Output::SendHeaders(Output::TEXT,500,0);
		echo 'Price temporarily unavailable.';
	}
	return;
}

if(\in_array($mode,['html','text','json'],true))
{
	Library::$bsodtype=match($mode){
		'html'=>Output::HTML,
		'json'=>Output::JSON,
		'text'=>Output::TEXT
	};

	# EPL's global handler logs this exception and renders its diagnostic response.
	throw new E('Invalid catalog price',E::DATA,hint:'Correct the catalog data.',input:['price'=>-5]);
}

Output::SendHeaders(Output::HTML,200,0);
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Errors · Eleanor PHP Library</title>
</head>
<body>
	<h1>Error handling</h1>
	<p>EPL classifies errors by who can resolve their cause:</p>
	<ul>
		<li><code>E::PHP</code> — developer (programming error).</li>
		<li><code>E::SYSTEM</code> — system administrator (system or permissions error).</li>
		<li><code>E::DATA</code> — data maintainer (invalid source data).</li>
		<li><code>E::USER</code> — incorrect user input, not a software defect.</li>
		<li><code>E::EXTERNAL</code> — external resource provider.</li>
	</ul>
	<p>The examples below use <code>E::DATA</code> for an invalid catalog price.</p>
	<ul>
		<li><a href="?mode=caught">Handled exception (500)</a></li>
		<li><a href="?mode=html">EPL diagnostic HTML (503)</a></li>
		<li><a href="?mode=text">EPL diagnostic text (503)</a></li>
		<li><a href="?mode=json">EPL diagnostic JSON (503)</a></li>
	</ul>
	<p>Try locally with fictional data only. Inspect data.log and data.json in the private temporary directory.</p>
</body>
</html>
