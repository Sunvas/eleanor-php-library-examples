<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Files;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$file=$dir.'/busy.txt';
\file_put_contents($file,'keep');
$fh=Files::LockFile($file);

Check('Lock acquired',\is_resource($fh));
if(\is_resource($fh))
{
	try{
		try{
			$second=Files::LockFile($file,lock:\LOCK_EX | \LOCK_NB);
			Check('Competing lock refused',$second===false);
			if(\is_resource($second))
				\fclose($second);
		}catch(\StreamException){
			Check('Competing lock refused',true);
		}
	}finally{
		\fclose($fh);
	}
}
Same('Lock preserves existing data',\file_get_contents($file),'keep');

# Stream exception mode may report failures as false or throw.
try{
	$missing=Files::LockFile($dir.'/missing.txt','rb',\LOCK_SH);
	Check('Missing file refused',$missing===false);
	if(\is_resource($missing))
		\fclose($missing);
}catch(\StreamException){
	Check('Missing file refused',true);
}

$mtime=\time()-60;
Check('AtomicWrite replaces file',Files::AtomicWrite($file,'replacement',$mtime));
\clearstatcache(true,$file);
Same('Atomic content',\file_get_contents($file),'replacement');
Same('Atomic timestamp',\filemtime($file),$mtime);
Same('No temporary remnants',\glob($dir.'/.*.tmp'),[]);

# Compare valid edits with substr_replace(), including data spanning several reads.
foreach([['longer',1,1],['x',1,3],['AB',2,2],['',2,20],['end',10,1],['insert',0,0],["A\0B",2,1]] as [$text,$offset,$length])
{
	$source='01234567';
	$expected=\substr_replace($source,$text,$offset,$length);
	$fh=\fopen('php://temp','w+b');

	try{
		\fwrite($fh,$source);
		$diff=Files::FReplace($fh,$text,$offset,$length,2);
		\rewind($fh);
		Same("FReplace content ($offset,$length)",\stream_get_contents($fh),$expected);
		Same("FReplace size change ($offset,$length)",$diff,\strlen($expected)-\strlen($source));
	}finally{
		\fclose($fh);
	}
}

$fh=\fopen('php://temp','w+b');
try{
	\fwrite($fh,'keep');
	Same('FReplace rejects zero buffer',Files::FReplace($fh,'x',0,1,0),null);
	Same('FReplace rejects negative offset',Files::FReplace($fh,'x',-1,1),null);
	Same('FReplace rejects negative length',Files::FReplace($fh,'x',0,-1),null);
	Same('FReplace ignores empty insertion',Files::FReplace($fh,'',1,0),null);
	\rewind($fh);
	Same('Rejected edits preserve data',\stream_get_contents($fh),'keep');
}finally{
	\fclose($fh);
}

\mkdir($dir.'/source');
\file_put_contents($dir.'/source/file.txt','copy');
Check('Files::Copy directory',Files::Copy($dir.'/source',$dir.'/target'));
Same('Copied file contents',\file_get_contents($dir.'/target/file.txt'),'copy');
$target=\realpath($dir.'/target');
Check('Files::Delete directory',$target!==false && Files::Delete($target));
Check('Target deleted',!\file_exists($dir.'/target'));
