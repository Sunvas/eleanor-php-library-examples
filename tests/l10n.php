<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{E,L10n};
use Eleanor\Classes\L10n\{En,Ru};

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$path=ROOT.'/3-localization/l10n/';
$old=L10n::$code;

try{
	L10n::$code='en';
	$L=new L10n('fruit',$path);
	Same('English label',$L['apples'],'Apples');
	Same('English sentence',($L['stock'])(1,0),'We have only 1 apple.');
	Same('English equal quantities',($L['stock'])(5,5),'We have 5 of each fruit.');
	Same('English irregular plural',En::Plural(2,'child','children'),'children');

	L10n::$code='ru';
	$L=new L10n('fruit',$path);
	Same('Russian label',$L['apples'],'Яблоки');
	Same('Russian zero quantities',($L['stock'])(0,0),'Ничего нет.');
	Same('Russian different forms',($L['stock'])(11,21),'Есть 11 яблок и 21 апельсин.');

	foreach([0=>'яблок',1=>'яблоко',2=>'яблока',5=>'яблок',11=>'яблок',21=>'яблоко',24=>'яблока',114=>'яблок'] as $n=>$form)
		Same("Russian plural $n",Ru::Plural($n,'яблоко','яблока','яблок'),$form);

	Same('Localized data',L10n::Item(['en'=>'Hello','ru'=>'Привет']),'Привет');
	Same('Fallback language',L10n::Item(['en'=>'Hello'],'default','en'),'Hello');
	Same('Missing language default',L10n::Item([],'default'),'default');

	try{
		$L['missing'];
		Check('Missing translation key throws',false);
	}catch(E){
		Check('Missing translation key throws',true);
	}
}finally{
	L10n::$code=$old;
}
