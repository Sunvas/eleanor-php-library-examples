<?php
namespace WhatEverYouWant;

use Eleanor\Classes\MySQL;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

Check('Bypass int',MySQL::Bypass(5)===5);
Check('Bypass float',MySQL::Bypass(1.5)===1.5);
Check('Bypass bool true',MySQL::Bypass(true)===1);
Check('Bypass bool false',MySQL::Bypass(false)===0);
Check('Bypass null',MySQL::Bypass(null)==='NULL');
Check('Bypass string',MySQL::Bypass('raw')===null);
Check('Bypass closure',MySQL::Bypass(fn()=>'NOW()')==='NOW()');
Check('Bypass closure null',MySQL::Bypass(fn()=>null)==='NULL');

# Single field, single value
Same('Insert4 1f/1v',MySQL::Insert4(['f1'=>'v1']),["(`f1`) VALUES (?)",['v1']]);

# Single field, multiple values
Same('Insert4 1f/many',MySQL::Insert4(['f1'=>['v1','v2']]),["(`f1`) VALUES (?),(?)",['v1','v2']]);

# Multiple fields, single values
Same('Insert4 many/1',MySQL::Insert4(['f1'=>'v1','f2'=>'w1']),["(`f1`,`f2`) VALUES (?,?)",['v1','w1']]);

# Multiple fields, multiple values
Same('Insert4 many/many',MySQL::Insert4(['f1'=>['v1','v2'],'f2'=>['w1','w2']]),["(`f1`,`f2`) VALUES (?,?),(?,?)",['v1','w1','v2','w2']]);

# List format
Same('Insert4 list',MySQL::Insert4([['f1'=>'v1','f2'=>'w1'],['f1'=>'v2','f2'=>'w2']]),["(`f1`,`f2`) VALUES (?,?),(?,?)",['v1','w1','v2','w2']]);

# Mixed literals / closure as raw SQL / null / bool
Same('Insert4 mixed',MySQL::Insert4(['a'=>'s','b'=>5,'c'=>null,'d'=>true,'e'=>fn()=>'NOW()']),["(`a`,`b`,`c`,`d`,`e`) VALUES (?,5,NULL,1,NOW())",['s']]);

# Single field with null value
Same('Insert4 1f/null',MySQL::Insert4(['c'=>null]),["(`c`) VALUES (NULL)",[]]);

# Closure inside value array
Same('Insert4 1f/closure',MySQL::Insert4(['f'=>[fn()=>'NOW()','v2']]),["(`f`) VALUES (NOW()),(?)",['v2']]);

# Closure in list branch
Same('Insert4 list/closure',MySQL::Insert4([['a'=>'v','b'=>fn()=>'NOW()']]),["(`a`,`b`) VALUES (?,NOW())",['v']]);

# Ragged columns: documented padding with NULL
Same('Insert4 ragged',MySQL::Insert4(['f1'=>['v1','v2','v3'],'f2'=>['w1','w2']]),["(`f1`,`f2`) VALUES (?,?),(?,?),(?,NULL)",['v1','w1','v2','w2','v3']]);

# The first row fixes the field order. An explicit null takes precedence over a positional value.
Same('Insert4 mixed rows',MySQL::Insert4([
	['name'=>'Alex','age'=>25],
	['Ivan',43],
	['age'=>32,'name'=>'Anna'],
	['name'=>null,0=>'ignored','age'=>27],
	['name'=>'Jane']
]),['(`name`,`age`) VALUES (?,25),(?,43),(?,32),(NULL,27),(?,NULL)',['Alex','Ivan','Anna','Jane']]);

[$q,$p]=MySQL::Insert4(['f1'=>[],'f2'=>['a','b']]);
Check('Insert4 empty column padding',$q==='(`f1`,`f2`) VALUES (NULL,?),(NULL,?)' && $p===['a','b']);

# Intercept both execution paths before a connection is needed.
class CapturedQuery extends \Exception
{
	function __construct(string$sql,public readonly array$params=[])
	{
		parent::__construct($sql);
	}
}

$Db=new class extends MySQL {
	function __construct(){}

	function Query(string$q,?int$mode=null):never
	{
		throw new CapturedQuery($q);
	}

	function Execute(string$q,array$params,bool$result=true):never
	{
		throw new CapturedQuery($q,$params);
	}
};

function QueryMatches(\Closure$run,string$sql,array$params=[]):bool
{
	try{
		$run();
	}catch(CapturedQuery$e){
		return $e->getMessage()===$sql && $e->params===$params;
	}

	return false;
}

Check('Delete keeps WHERE 0',QueryMatches(fn()=>$Db->Delete('t','0'),'DELETE IGNORE FROM `t` WHERE 0'));
Check('Delete empty conditions',QueryMatches(fn()=>$Db->Delete('t',[]),'TRUNCATE TABLE `t`'));
Check('Update keeps WHERE 0',QueryMatches(fn()=>$Db->Update('t',['active'=>false],'0'),
	'UPDATE IGNORE `t` SET `active`=0 WHERE 0'));
Check('Update SET params precede WHERE params',QueryMatches(
	fn()=>$Db->Update('t',['name'=>'Alex','updated'=>fn()=>'NOW()','city'=>'Omsk'],'`id`=?',[7]),
	'UPDATE IGNORE `t` SET `name`=?,`updated`=NOW(),`city`=? WHERE `id`=?',['Alex','Omsk',7]
));

Check('Delete prepared parameters keep order',QueryMatches(
	fn()=>$Db->Delete('t','`id`=?',[7]),
	'DELETE IGNORE FROM `t` WHERE `id`=?',[7]
));
Check('Update array WHERE preserves NULL',QueryMatches(
	fn()=>$Db->Update('t',['active'=>true],['deleted'=>null,'id'=>7]),
	'UPDATE IGNORE `t` SET `active`=1 WHERE `deleted` IS NULL AND `id`=7'
));
