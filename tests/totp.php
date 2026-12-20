<?php
namespace WhatEverYouWant;

use Eleanor\Classes\TOTP;
use const Eleanor\BASE_TIME;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

# RFC 6238, Appendix B, SHA-256 test vectors (8 digits).
$key='12345678901234567890123456789012';
foreach([
	59=>'46119246',
	1111111109=>'68084774',
	1111111111=>'67062674',
	1234567890=>'91819424',
	2000000000=>'90698825',
	20000000000=>'77737706'
] as $time=>$code)
	Same("SHA-256 vector at $time",TOTP::Code($key,$time,8),$code);

Same('Six-digit code',TOTP::Code($key,59),'119246');
Same('Enrollment URI',TOTP::URI('EPL demo','test@example.com','foo'),
	'otpauth://totp/EPL%20demo%3Atest%40example.com?secret=MZXW6&issuer=EPL%20demo&algorithm=SHA256&digits=6&period=30');

$time=\time();
$code=TOTP::Code($key,$time,8);
$match=TOTP::Verify($key,$code,8);
Check('Verification returns a matching relative counter',$match!==null &&
	TOTP::Code($key,($match+\intdiv(BASE_TIME,30))*30,8)===$code &&
	\abs($match-(\intdiv($time,30)-\intdiv(BASE_TIME,30)))<=1);

Same('Malformed code rejected',TOTP::Verify($key,'not-a-code'),null);
