<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{L10n,Output,Uri};

require \dirname(__DIR__).'/library/core.php';

L10n::$code=($_GET['lang'] ?? '')==='ru' ? 'ru' : 'en';
$L=new L10n('fruit',__DIR__.'/l10n/');

$opts=['options'=>['min_range'=>0,'max_range'=>1000000,'default'=>0]];
$a=\filter_var($_GET['apples'] ?? 2,\FILTER_VALIDATE_INT,$opts) ?: 0;
$o=\filter_var($_GET['oranges'] ?? 5,\FILTER_VALIDATE_INT,$opts) ?: 0;

# Translate data stored as an array indexed by language code.
$fruit=L10n::Item(['en'=>'Fruit','ru'=>'Фрукты']);

Output::SendHeaders(Output::HTML,200,0);
?>
<!doctype html>
<html lang="<?=L10n::$code?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?=$fruit?> · Eleanor PHP Library</title>
</head>
<body>
	<nav>
		<a href="<?=Uri::Query(['lang'=>'en','apples'=>$a,'oranges'=>$o])?>">EN</a> ·
		<a href="<?=Uri::Query(['lang'=>'ru','apples'=>$a,'oranges'=>$o])?>">RU</a>
	</nav>
	<h1><?=$L['title']?></h1>
	<p><?=($L['stock'])($a,$o)?></p>
	<form method="get">
		<input type="hidden" name="lang" value="<?=L10n::$code?>">
		<label><?=$L['apples']?> <input type="number" name="apples" value="<?=$a?>" min="0" max="1000000" required></label>
		<label><?=$L['oranges']?> <input type="number" name="oranges" value="<?=$o?>" min="0" max="1000000" required></label>
		<button><?=$L['show']?></button>
	</form>
</body>
</html>
