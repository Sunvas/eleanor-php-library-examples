<?php
namespace WhatEverYouWant;

$lang=$ru ? 'ru' : 'en';
$title=$ru ? 'Отчёт по заказам' : 'Order report';
$query=$open ? '&amp;report=1' : '';
?>
<!doctype html>
<html lang="<?=$lang?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?=$title?> · Eleanor PHP Library</title>
	<link rel="stylesheet" href="../shared/demo.css">
</head>
<body>
<main>
	<header class="topbar">
		<a href="../?lang=<?=$lang?>">Eleanor PHP Library · 01</a>
		<nav>
			<a href="?lang=en<?=$query?>" lang="en"<?=$ru ? '' : ' class="active"'?>>EN</a>
			<a href="?lang=ru<?=$query?>" lang="ru"<?=$ru ? ' class="active"' : ''?>>RU</a>
		</nav>
	</header>
	<h1><?=$title?></h1>
	<p><?=$ru
		? 'Когда Assign::Bind() создаст объект отчёта? Сравните счётчик до и после чтения каждого свойства.'
		: 'When does Assign::Bind() create the report? Compare the counter before and after each property read.'
	?></p>
	<section>
		<h2><?=$ru ? 'Сколько раз вызвано замыкание?' : 'How many times did the closure run?'?></h2>
		<dl>
			<dt><code>Assign::Bind()</code></dt>
			<dd><?=$steps[0]?></dd>
			<?php if($open): ?>
				<dt><code>$Report-&gt;count</code></dt>
				<dd><?=$steps[1]?></dd>
				<dt><code>$Report-&gt;total</code></dt>
				<dd><?=$steps[2]?></dd>
			<?php endif; ?>
		</dl>
		<?php if($open): ?>
			<p><?=$ru ? "Заказов в отчёте — $count. Общая сумма — $total $." : "The report covers $count orders worth \$$total."?></p>
			<a class="button" href="?lang=<?=$lang?>"><?=$ru ? 'Начать заново' : 'Start over'?></a>
		<?php else: ?>
			<a class="button" href="?lang=<?=$lang?>&amp;report=1"><?=$ru ? 'Открыть отчёт' : 'Open report'?></a>
		<?php endif; ?>
	</section>
	<p><a href="mysqli.php"><?=$ru ? 'Посмотреть пример с MySQL' : 'Try the MySQL example'?></a></p>
</main>
</body>
</html>
