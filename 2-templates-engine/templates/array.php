<?php
return[
	'head'=>function(string$title,...$d):string{
		$title=\htmlspecialchars($title);
		$site=\htmlspecialchars($d['site'] ?? 'Eleanor PHP Library');

		return<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>$title · Array template · $site</title>
</head>
HTML;
	},

	'header'=>function(string$title,...$d):string{
		$title=\htmlspecialchars($title);

		return<<<HTML
<body>
	<header>
		<h1>$title — Array template</h1>
	</header>
HTML;
	},

	'main'=>fn(string$content,...$d)=>"<main>$content</main>",

	'footer'=>fn(string$content,...$d)=>'<footer>'.\htmlspecialchars($content).' — Array template</footer>',

	'foot'=><<<'HTML'
</body>
</html>
HTML
];
