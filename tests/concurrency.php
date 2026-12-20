<?php
namespace WhatEverYouWant;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

if(!isset($opts['concurrency']))
{
	Skip('Concurrent logging requires --concurrency');
	return;
}

if(!\function_exists('proc_open'))
	throw new \RuntimeException('--concurrency requires proc_open');

$cmd=[\PHP_BINARY,__DIR__.'/worker.php',$dir];
$workers=[];

try{
	# Start both before waiting for either.
	for($i=0;$i<2;$i++)
	{
		$p=\proc_open($cmd,[
			0=>['pipe','r'],
			1=>['file',$dir.'/worker.out','a'],
			2=>['file',$dir.'/worker.err','a']
		],$pipes,ROOT);

		Check('Worker started',\is_resource($p));
		if(!\is_resource($p))
			return;

		\fclose($pipes[0]);
		$workers[]=$p;
	}

	$deadline=\microtime(true)+15;
	foreach($workers as $i=>$p)
	{
		do{
			$status=\proc_get_status($p);
			if(!$status['running'])
				break;

			\usleep(20000);
		}while(\microtime(true)<$deadline);

		if($status['running'])
		{
			\proc_terminate($p,9);
			Check("Worker $i timed out",false);
		}
		else
			Same("Worker $i exit status",$status['exitcode'],0);

		\proc_close($p);
		unset($workers[$i]);
	}
}finally{
	foreach($workers as $p)
	{
		\proc_terminate($p,9);
		\proc_close($p);
	}
}

Same('Workers standard error',\file_get_contents($dir.'/worker.err'),'');
$content=\file_get_contents($dir.'/php.log');
$index=\json_decode(\file_get_contents($dir.'/php.json'),true,flags:\JSON_THROW_ON_ERROR);
Same('Concurrent group count',\count($index),1);
$entry=\array_first($index);
Same('Concurrent total',$entry[2]['n'] ?? null,20);
Check('Concurrent index points to group',$entry!==null &&
	\str_contains(\substr($content,$entry[0],$entry[1]),'Worker entry') &&
	\str_contains(\substr($content,$entry[0],$entry[1]),'total: 20'));
