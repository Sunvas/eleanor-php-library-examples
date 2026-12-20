<?php
return new class {
	function head(string$title,...$d):string
	{
		$title=\htmlspecialchars($title);
		$site=\htmlspecialchars($d['site'] ?? 'Eleanor PHP Library');

		return<<<HTML
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>$title · Object template · $site</title>
</head>
HTML;
	}

	function header(string$title,...$d):string
	{
		$title=\htmlspecialchars($title);

		return<<<HTML
<body>
	<header>
		<h1>$title — Object template</h1>
	</header>
HTML;
	}

	function main(string$content,...$d):string
	{
		return "<main>$content</main>";
	}

	function footer(string$content,...$d):string
	{
		return '<footer>'.\htmlspecialchars($content).' — Object template</footer>';
	}

	function foot(...$d):string
	{
		return<<<'HTML'
</body>
</html>
HTML;
	}
};
