<?php
namespace WhatEverYouWant;

use Eleanor\Classes\Output;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$nonce=Output::Nonce();
Same('Nonce length',\strlen(\base64_decode($nonce,true)),16);
Same('Nonce reused in one request',Output::Nonce(),$nonce);
Same('Different nonce size',\strlen(\base64_decode(Output::Nonce(32),true)),32);
