<?php
namespace WhatEverYouWant;

use Eleanor\Library;

if(\PHP_SAPI!=='cli')
	exit(1);

if(\PHP_VERSION_ID<80600)
{
	\fwrite(\STDERR,"PHP 8.6 or later is required.\n");
	exit(1);
}

const ROOT=__DIR__.'/..';
const USAGE="php tests/run.php [--http[=URL]] [--cli] [--concurrency] [--mysql] [--memcached]\n";

# getopt() silently drops unknown options, which can hide a skipped integration.
$opts=[];
for($i=1;$i<$argc;$i++)
{
	$arg=$argv[$i];
	if($arg==='--help')
		exit(USAGE);

	if($arg==='--http' && isset($argv[$i+1]) && !\str_starts_with($argv[$i+1],'-'))
		$arg.='='.$argv[++$i];

	if($arg==='--http' || \str_starts_with($arg,'--http='))
	{
		$url=$arg==='--http' ? 'http://[::1]:7727' : \substr($arg,7);
		$parts=\parse_url($url);
		if(!\filter_var($url,\FILTER_VALIDATE_URL) || ($parts['scheme'] ?? '')!=='http' ||
			!\in_array($parts['host'] ?? '',['127.0.0.1','localhost','[::1]'],true) ||
			isset($parts['user']) || isset($parts['query']) || isset($parts['fragment']) || isset($opts['http']))
		{
			\fwrite(\STDERR,"Specify one local HTTP base URL.\n".USAGE);
			exit(2);
		}
		$opts['http']=\rtrim($url,'/');
	}
	elseif(\in_array($arg,['--mysql','--memcached','--concurrency','--cli'],true))
		$opts[\substr($arg,2)]=true;
	else
	{
		\fwrite(\STDERR,"Unknown argument $arg\n".USAGE);
		exit(2);
	}
}

if(!\is_file(ROOT.'/library/core.php'))
{
	\fwrite(\STDERR,"Missing library/core.php. See README.md.\n");
	exit(1);
}

\error_reporting(\E_ALL);

# Emulate a web request before EPL initializes SITEDIR.
$_SERVER['SCRIPT_NAME']='/index.php';
$_SERVER['REQUEST_URI']='/hello%20world?x=1';
unset($_SERVER['CLEAN_URI']);
require ROOT.'/library/core.php';

# Unexpected warnings should fail a test rather than merely appear in EPL's log.
\set_error_handler(function(int$code,string$msg,string$file,int$line):bool{
	if(\error_reporting() & $code)
		throw new \ErrorException($msg,0,$code,$file,$line);

	return true;
});

$root=\sys_get_temp_dir().\DIRECTORY_SEPARATOR.'epl-test-'.\bin2hex(\random_bytes(8));
if(!\mkdir($root,0700))
	throw new \RuntimeException('Unable to create test directory');

$passed=$failed=$skipped=0;

function Check(string$name,bool$ok):void
{
	global $passed,$failed;

	if($ok)
		$passed++;
	else
	{
		$failed++;
		echo "  FAIL: $name\n";
	}
}

function Same(string$name,mixed$actual,mixed$expected):void
{
	Check($name,$actual===$expected);

	if($actual!==$expected)
	{
		echo '    expected: ',\var_export($expected,true),\PHP_EOL;
		echo '    actual:   ',\var_export($actual,true),\PHP_EOL;
	}
}

function Skip(string$name):void
{
	global $skipped;
	$skipped++;
	echo "  SKIP: $name\n";
}

# Use native cleanup rather than relying on a method under test.
function Cleanup(string$root):void
{
	$it=new \RecursiveIteratorIterator(
		new \RecursiveDirectoryIterator($root,\FilesystemIterator::SKIP_DOTS),
		\RecursiveIteratorIterator::CHILD_FIRST
	);

	foreach($it as $file)
		if($file->isDir() && !$file->isLink())
			\rmdir($file->getPathname());
		else
			\unlink($file->getPathname());

	\rmdir($root);
}

$run=function(string$name,string$dir,array$opts):void{
	require __DIR__."/$name.php";
};

try{
	foreach(['assign','uri','cli','template','l10n','files','cache','mysql','totp','output','logwriter','mysql-live','http','cli-examples','concurrency'] as $name)
	{
		$dir=$root.'/'.$name;
		\mkdir($dir,0700);
		Library::$logs=$dir.'/';
		$p=$passed;
		$f=$failed;
		$s=$skipped;
		echo "[$name]\n";

		try{
			$run($name,$dir,$opts);
		}catch(\Throwable$E){
			Check($E::class.': '.$E->getMessage().' at '.$E->getFile().':'.$E->getLine(),false);
		}

		echo '  ',($passed-$p),' passed, ',($failed-$f),' failed, ',($skipped-$s)," skipped\n";
	}
}finally{
	Cleanup($root);
}

echo "\n$passed passed, $failed failed, $skipped skipped\n";
exit($failed ? 1 : 0);
