<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{L10n,Output};

$lang=($_GET['lang'] ?? '')==='ru' ? 'ru' : 'en';

if(!\is_file(__DIR__.'/library/core.php'))
{
	\header('Content-Type: text/plain; charset=UTF-8',true,503);
	die($lang==='ru'
		? "Не найден library/core.php. См. README.ru.md."
		: "Missing library/core.php. See README.md."
	);
}

require __DIR__.'/library/core.php';

L10n::$code=$lang;
$T=new L10n('index',__DIR__.'/l10n/');
$examples=[
	'0-hello-world/'=>[
		''=>'HTML',
		'?text'=>$T['text'],
		'?json'=>'JSON',
		'conditional-cache.php'=>'ETag',
		'unconditional-cache.php'=>'max-age',
		'overhead.php'=>$T['overhead']
	],
	'1-delayed-object-creation/'=>[
		'?lang='.$lang=>$T['report_init'],
		'?report=1&lang='.$lang=>$T['report'],
		'mysqli.php'=>'MySQL'
	],
	'2-templates-engine/'=>[
		'on-files.php'=>$T['files'],
		'on-object.php'=>$T['object'],
		'on-array.php'=>$T['array'],
		'mixed.php'=>$T['mixed'],
		'catalog.php'=>$T['catalog'],
		'content.php'=>$T['content'],
		'variables.php'=>$T['vars']
	],
	'3-localization/'=>['?lang='.$lang=>$T['fruit']],
	'4-cache/'=>[
		''=>$T['ttl'],
		'backup.php'=>$T['backup'],
		'backup.php?permanent'=>$T['permanent']
	],
	'5-mysql/'=>[
		'insert.php'=>$T['sql'],
		($lang==='ru' ? 'README.ru.md' : 'README.md')=>$T['console']
	],
	'6-error-handling/'=>[''=>$T['errors']],
	'7-cli/'=>['index.php'],
	'8-files/'=>['index.php'],
	'9-totp/'=>['enroll.php'=>$T['enroll'],'index.php']
];

Output::SendHeaders(Output::HTML,200,0);
?>
<!doctype html>
<html lang="<?=$lang?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?=$T['title']?> · Eleanor PHP Library</title>
	<link rel="stylesheet" href="shared/demo.css">
</head>
<body>
<main>
	<header class="topbar">
		<span>Eleanor PHP Library</span>
		<nav>
			<a href="?lang=en" lang="en"<?=$lang==='en' ? ' class="active"' : ''?>>EN</a>
			<a href="?lang=ru" lang="ru"<?=$lang==='ru' ? ' class="active"' : ''?>>RU</a>
		</nav>
	</header>
	<h1><?=$T['title']?></h1>
	<ol class="examples" start="0">
		<?php foreach($examples as $path=>$links): ?>
			<li>
				<h2><?=$T['names'][$path]?></h2>
				<?php foreach($links as $url=>$label): ?>
					<?php if(\is_int($url)): ?>
						<code>php <?=$path.$label?></code>
					<?php else: ?>
						<a href="<?=\htmlspecialchars($path.$url)?>"><?=$label?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</li>
		<?php endforeach; ?>
	</ol>
	<p><code>php tests/run.php</code> — <?=$T['tests']?></p>
</main>
</body>
</html>
