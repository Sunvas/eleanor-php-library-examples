<?php
namespace WhatEverYouWant;

use Eleanor\Classes\{Output,TOTP};

require \dirname(__DIR__).'/library/core.php';

# A separate session for this local demonstration.
\session_name('EPLTOTP');
if(!\session_start([
	'use_strict_mode'=>1,
	'cookie_httponly'=>true,
	'cookie_samesite'=>'Strict',
	'cache_limiter'=>''
]))
{
	Output::SendHeaders(Output::TEXT,503,0);
	exit('Session unavailable.');
}

if(($_SERVER['REQUEST_METHOD'] ?? '')==='POST')
{
	$action=$_POST['action'] ?? '';
	if($action==='reset')
		$_SESSION=[];
	elseif($action==='verify')
	{
		$code=$_POST['code'] ?? '';
		$counter=isset($_SESSION['secret']) && \is_string($code)
			? TOTP::Verify($_SESSION['secret'],$code)
			: null;

		# Compare and update while the session is locked.
		if($counter===null)
			$_SESSION['result']='Invalid code.';
		elseif(isset($_SESSION['counter']) && $counter<=$_SESSION['counter'])
			$_SESSION['result']='Code already used or superseded.';
		else
		{
			$_SESSION['counter']=$counter;
			$_SESSION['result']='Code accepted.';
		}
	}

	# Reloading the page must not resubmit a code or change the secret.
	Output::SendHeaders(Output::HTML,303,0);
	\header('Location: enroll.php');
	return;
}

$_SESSION['secret']??=\random_bytes(32);
$uri=TOTP::URI('Eleanor PHP Library','example',$_SESSION['secret']);
$result=$_SESSION['result'] ?? '';
unset($_SESSION['result']);
\session_write_close();

$nonce=Output::Nonce();
Output::SendHeaders(Output::HTML,200,0);
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>TOTP · Eleanor PHP Library</title>
	<link rel="stylesheet" href="../shared/demo.css">
</head>
<body>
<main>
	<header class="topbar"><a href="../">Eleanor PHP Library</a></header>
	<h1>TOTP enrollment</h1>
	<section class="enroll">
		<div>
			<canvas id="qr" hidden></canvas>
			<details>
				<summary>Enrollment URI</summary>
				<code id="uri"><?=\htmlspecialchars($uri)?></code>
			</details>
		</div>
		<form method="post">
			<h2>Connect your authenticator</h2>
			<p>Scan the QR code or import the enrollment URI. Use SHA-256, six digits and a 30-second period.</p>
			<label for="code">Authenticator code</label>
			<div>
				<input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
				<button class="button" name="action" value="verify">Verify</button>
			</div>
			<?php if($result!==''): ?>
				<p id="result"><?=\htmlspecialchars($result)?></p>
			<?php endif; ?>
			<button name="action" value="reset" formnovalidate>Generate a new secret</button>
		</form>
	</section>
	<p>Remove the test entry from your authenticator when finished.</p>
</main>

	<script type="module" nonce="<?=$nonce?>">
		import qrcodegen from './vendor/qrcodegen.js';

		const qr=qrcodegen.QrCode.encodeText(document.getElementById('uri').textContent,qrcodegen.QrCode.Ecc.MEDIUM),
			canvas=document.getElementById('qr'),
			ctx=canvas.getContext('2d'),
			scale=5,
			border=4;

		canvas.width=canvas.height=(qr.size+border*2)*scale;

		ctx.fillStyle='#fff';
		ctx.fillRect(0,0,canvas.width,canvas.height);
		ctx.fillStyle='#000';

		for(let y=0;y<qr.size;y++)
			for(let x=0;x<qr.size;x++)
				if(qr.getModule(x,y))
					ctx.fillRect((x+border)*scale,(y+border)*scale,scale,scale);

		canvas.hidden=false;
	</script>
</body>
</html>
