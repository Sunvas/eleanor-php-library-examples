<?php
namespace WhatEverYouWant;

use Eleanor\{Assign,Library};
use Eleanor\Classes\Output;

require \dirname(__DIR__).'/library/core.php';

class Core extends Library
{
	static null|Assign|\mysqli $Db=null;
}

Assign::Bind(Core::$Db,fn()=>new \mysqli(
	\getenv('EPL_MYSQL_HOST') ?: 'localhost',
	\getenv('EPL_MYSQL_USER'),
	(string)\getenv('EPL_MYSQL_PASSWORD'),
	port:(int)(\getenv('EPL_MYSQL_PORT') ?: 3306)
));

Output::SendHeaders(Output::TEXT,200,0);

# Reading the class name leaves the connection unopened.
$before=Core::$Db::class;

if(($_GET['connect'] ?? '')!=='1')
{
	echo $before,\PHP_EOL,'No connection opened. Add ?connect=1 to request the server version.';
	return;
}

if(!\extension_loaded('mysqli') or (string)\getenv('EPL_MYSQL_USER')==='')
{
	echo $before,\PHP_EOL,'Enable mysqli and set EPL_MYSQL_USER before starting the server. See README.md.';
	return;
}

# The first property read opens the connection and replaces Core::$Db.
try{
	$version=Core::$Db->server_version;
}
catch(\mysqli_sql_exception){
	Output::SendHeaders(Output::TEXT,503,0);
	echo $before,\PHP_EOL,'Could not connect to MySQL. Check the server and your environment variables.';
	return;
}

echo $before,\PHP_EOL,$version,\PHP_EOL,Core::$Db::class,\PHP_EOL;
