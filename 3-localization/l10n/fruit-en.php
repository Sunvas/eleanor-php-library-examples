<?php
use Eleanor\Classes\L10n\En;

return[
	'title'=>'Apples and oranges',
	'apples'=>'Apples',
	'oranges'=>'Oranges',
	'show'=>'Show sentence',

	'stock'=>function(int$apples,int$oranges):string{
		if($apples===$oranges)
			return $apples ? "We have $apples of each fruit." : 'We have no fruit.';

		$a=$apples.' '.En::Plural($apples,'apple');
		$o=$oranges.' '.En::Plural($oranges,'orange');

		return match(true){
			!$apples=>"We have only $o.",
			!$oranges=>"We have only $a.",
			default=>"We have $a and $o."
		};
	}
];
