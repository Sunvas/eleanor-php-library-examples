<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{EM,MySQL};

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

if(!isset($opts['mysql']))
{
	Skip('MySQL integration requires --mysql');
	return;
}

if(!\extension_loaded('mysqli') || !\getenv('EPL_MYSQL_USER') || !\getenv('EPL_MYSQL_DATABASE'))
	throw new \RuntimeException('--mysql requires mysqli, EPL_MYSQL_USER and EPL_MYSQL_DATABASE');

$Db=new MySQL(
	\getenv('EPL_MYSQL_HOST') ?: 'localhost',
	\getenv('EPL_MYSQL_USER'),
	(string)\getenv('EPL_MYSQL_PASSWORD'),
	\getenv('EPL_MYSQL_DATABASE'),
	sync:false,
	port:(int)(\getenv('EPL_MYSQL_PORT') ?: 3306)
);

try{
	$Db->Query('CREATE TEMPORARY TABLE `epl_test` (`id` INT PRIMARY KEY, `name` VARCHAR(50) NULL, `stock` INT)',null);
	$Db->Insert('epl_test',[
		'id'=>[1,2],
		'name'=>["O'Reilly",null],
		'stock'=>[5,10]
	]);
	$Db->Insert('epl_test',[['id'=>3,'name'=>'item','stock'=>fn()=>'1+2']]);
	Same('Update one row',$Db->Update('epl_test',['stock'=>fn()=>'`stock`+1','name'=>'updated'],'`id`=?',[2]),1);
	Same('Replace an existing row',$Db->Replace('epl_test',['id'=>3,'name'=>null,'stock'=>7]),2);

	$R=$Db->Execute('SELECT `id`,`name`,`stock` FROM `epl_test` WHERE `stock`>=? ORDER BY `id`',[5]);
	try{
		$rows=$R->fetch_all(\MYSQLI_ASSOC);
	}finally{
		$R->free();
	}

	Same('Prepared SQL round trip',$rows,[
		['id'=>1,'name'=>"O'Reilly",'stock'=>5],
		['id'=>2,'name'=>'updated','stock'=>11],
		['id'=>3,'name'=>null,'stock'=>7]
	]);
	Same('Delete the replaced row',$Db->Delete('epl_test','`id`=?',[3]),1);

	# Read back an actual SQL NULL and exercise a resultless prepared statement.
	$Db->Insert('epl_test',['id'=>4,'name'=>null,'stock'=>0]);
	$R=$Db->Execute('SELECT `name` FROM `epl_test` WHERE `id`=?',[4]);
	try{
		Same('SQL NULL round trip',$R->fetch_assoc(),['name'=>null]);
	}finally{
		$R->free();
	}

	$stmt=$Db->Execute('UPDATE `epl_test` SET `stock`=? WHERE `id`=?',[2,4],false);
	try{
		Same('Resultless prepared statement',$stmt->affected_rows,1);
	}finally{
		$stmt->close();
	}

	$Db->Delete('epl_test','0');
	$R=$Db->Query('SELECT COUNT(*) AS `n` FROM `epl_test`');
	try{
		Same('WHERE 0 deletes no rows',(int)$R->fetch_assoc()['n'],3);
	}finally{
		$R->free();
	}
	try{
		$Db->Query('SELECT `nonexistent_column` FROM `epl_test`');
		Check('MySQL exception raised',false);
	}catch(EM$E){
		Same('MySQL query error category',$E->getCode(),EM::QUERY);
		Check('MySQL error number retained',$E->errno!==0);
	}

	$Db->Query('DROP TEMPORARY TABLE `epl_test`',null);
}finally{
	$Db->close();
}
