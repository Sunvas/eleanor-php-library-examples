<?php
namespace WhatEverYouWant;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

if(!isset($opts['cli']))
{
	Skip('CLI examples require --cli');
	return;
}

if(!\function_exists('proc_open'))
	throw new \RuntimeException('--cli requires proc_open');

foreach(['7-cli','8-files','9-totp'] as $name)
{
	$p=\proc_open([\PHP_BINARY,ROOT."/$name/index.php"],[
		0=>['pipe','r'],1=>['pipe','w'],2=>['file',$dir.'/stderr','w']
	],$pipes,ROOT);

	if(!\is_resource($p))
	{
		Check("$name started",false);
		continue;
	}

	\fclose($pipes[0]);
	$out=\stream_get_contents($pipes[1]);
	\fclose($pipes[1]);
	Same("$name exit status",\proc_close($p),0);
	Same("$name standard error",\file_get_contents($dir.'/stderr'),'');

	Check("$name output",match($name){
		'7-cli'=>\str_contains($out,'Checking example files') && !\str_contains($out,'MISSING') &&
			\substr_count($out,'OK')===3 && \str_contains($out,'Done'),
		'8-files'=>\str_contains($out,'Hello, Eleanor!') && \str_contains($out,'Hello, PHP!') &&
			\str_contains($out,'Size change: 2 bytes') && \str_contains($out,'Size change: -4 bytes'),
		'9-totp'=>\str_starts_with($out,'otpauth://totp/') && \preg_match('/Code: [0-9]{6}/',$out)===1 &&
			\str_contains($out,'Accepted counter:')
	});
}
