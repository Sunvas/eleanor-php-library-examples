<?php
namespace WhatEverYouWant;

use Eleanor\Classes\TOTP;

if(\PHP_SAPI!=='cli')
	exit(1);

require \dirname(__DIR__).'/library/core.php';

# Ephemeral demonstration secret, never use it for a real account.
$key=\random_bytes(32);
$code=TOTP::Code($key);
$time=TOTP::Verify($key,$code);

echo TOTP::URI('EPL demo','example',$key),\PHP_EOL;
echo "Code: $code\n";
echo $time===null ? "Invalid code\n" : "Accepted counter: $time\n";
