<?php
namespace WhatEverYouWant;

/** Get a private directory outside the web root, including the trailing separator. */
function TemporaryDirectory(string$name):string|false
{
	$tmp=\realpath(\sys_get_temp_dir());
	$root=\realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: \dirname(__DIR__));
	if($tmp===false or $root===false)
		return false;

	$dir=$tmp.\DIRECTORY_SEPARATOR.'eleanor-'.$name.'-'.\md5(\dirname(__DIR__));
	$root=\rtrim($root,\DIRECTORY_SEPARATOR).\DIRECTORY_SEPARATOR;

	if(\strncasecmp($dir.\DIRECTORY_SEPARATOR,$root,\strlen($root))===0 or \is_link($dir))
		return false;

	if(!\is_dir($dir) and !@\mkdir($dir,0700) and !\is_dir($dir))
		return false;

	if(!\is_writable($dir))
		return false;

	if(\DIRECTORY_SEPARATOR!=='\\')
	{
		$mode=\fileperms($dir);
		if($mode===false or ($mode & 0077) or \function_exists('posix_geteuid') and \fileowner($dir)!==\posix_geteuid())
			return false;
	}

	return $dir.\DIRECTORY_SEPARATOR;
}
