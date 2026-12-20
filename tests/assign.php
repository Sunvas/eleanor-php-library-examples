<?php
namespace WhatEverYouWant;

use Eleanor\Assign;
use function Eleanor\AwareInclude;

if(\PHP_SAPI!=='cli' || !isset($dir))
	exit(1);

$calls=0;
$A=null;

Assign::Bind($A,function(int$n)use(&$calls){
	$calls++;
	return new \ArrayObject(['n'=>$n]);
},21);

$alias=$A;
Check('Deferred creation',$calls===0 && $A instanceof Assign);
Same('ArrayAccess read',$alias['n'],21);
$alias['n']=42;
Check('Alias uses the same object',$calls===1 && $A instanceof \ArrayObject && $A['n']===42);
Check('ArrayAccess isset',isset($alias['n']));
unset($alias['n']);
Check('ArrayAccess unset',!isset($A['n']));

Assign::Bind($A,fn()=>new class {
	public array $values=['first'];

	function __invoke(int$n):int
	{
		return $n*2;
	}
});

Same('Invoke',$A(21),42);
Check('Invoke replaces the proxy',!($A instanceof Assign));

Assign::Bind($A,fn()=>new class {
	public array $values=['first'];
});

$A->values[]='second';
Same('Property reference',$A->values,['first','second']);

Assign::Bind($A,fn(int$n)=>(object)['n'=>$n]);
$A->args=fn()=>[123];
Same('Deferred arguments',$A->n,123);

$file=$dir.'/aware.php';
\file_put_contents($file,'<?php echo $x; return $x*2;');

\ob_start();
try{
	$r=AwareInclude($file,['x'=>21]);
	$out=\ob_get_contents();
}finally{
	\ob_end_clean();
}
Same('AwareInclude return',$r,42);
Same('AwareInclude output',$out,'21');

\file_put_contents($file,'<?php echo "discard"; throw new \\RuntimeException("failure");');
$level=\ob_get_level();
\ob_start();
try{
	try{
		AwareInclude($file);
		Check('Exception propagated',false);
	}catch(\RuntimeException$E){
		Same('Exception propagated',$E->getMessage(),'failure');
	}
	Same('Output discarded',\ob_get_contents(),'');
	Same('Buffer level restored',\ob_get_level(),$level+1);
}finally{
	\ob_end_clean();
}
