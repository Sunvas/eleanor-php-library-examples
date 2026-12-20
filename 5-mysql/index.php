<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{EM,MySQL};

if(\PHP_SAPI!=='cli')
	exit(1);

require \dirname(__DIR__).'/library/core.php';

if(!\extension_loaded('mysqli') or !\getenv('EPL_MYSQL_USER') or !\getenv('EPL_MYSQL_DATABASE'))
{
	\fwrite(\STDERR,"Enable mysqli and set EPL_MYSQL_USER and EPL_MYSQL_DATABASE. See README.md.\n");
	exit(1);
}

$Db=new MySQL(
	\getenv('EPL_MYSQL_HOST') ?: 'localhost',
	\getenv('EPL_MYSQL_USER'),
	(string)\getenv('EPL_MYSQL_PASSWORD'),
	\getenv('EPL_MYSQL_DATABASE'),
	sync:false,
	port:(int)(\getenv('EPL_MYSQL_PORT') ?: 3306)
);

# This table exists only in this connection.
$Db->Query('CREATE TEMPORARY TABLE `epl_stock`(`sku` VARCHAR(20) PRIMARY KEY, `stock` INT, `note` VARCHAR(100) NULL)',null);

# Column-oriented insert.
$Db->Insert('epl_stock',[
	'sku'=>['A3','A4'],
	'stock'=>[2,4],
	'note'=>['Paper','Office paper']
]);

# Row-oriented insert with a trusted SQL expression and NULL.
$Db->Insert('epl_stock',[
	['sku'=>'A5','stock'=>fn()=>'2+5','note'=>null],
	['sku'=>'A6','stock'=>1]
]);

$Db->Update('epl_stock',['stock'=>fn()=>'`stock`+5'],'`sku`=?',['A4']);
$Db->Replace('epl_stock',['sku'=>'A3','stock'=>3,'note'=>'New stock']);
$Db->Delete('epl_stock','`sku`=?',['A6']);

$R=$Db->Execute('SELECT `sku`,`stock`,`note` FROM `epl_stock` WHERE `stock`>=? ORDER BY `sku`',[3]);

echo \json_encode($R->fetch_all(\MYSQLI_ASSOC),\JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR),\PHP_EOL;
$R->free();
# Ask the server to report an error and inspect the specialized exception.
if(\in_array('--error',$argv,true))
	try{
		$Db->Query('SELECT `nonexistent_column` FROM `epl_stock`');
	}catch(EM$E){
		echo 'MySQL error category: ',$E->getCode(),\PHP_EOL;
		echo 'MySQL error number: ',$E->errno,\PHP_EOL;
	}

$Db->close();
