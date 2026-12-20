<?php
use Eleanor\Classes\L10n\Ru;

return[
	'title'=>'Яблоки и апельсины',
	'apples'=>'Яблоки',
	'oranges'=>'Апельсины',
	'show'=>'Показать фразу',

	'stock'=>function(int$apples,int$oranges):string{
		if(!$apples and !$oranges)
			return 'Ничего нет.';

		$equal=$apples===$oranges;
		$a=Ru::Plural($apples,$equal ? 'яблоку' : 'яблоко','яблока','яблок');
		$o=Ru::Plural($oranges,$equal ? 'апельсину' : 'апельсин','апельсина','апельсинов');

		return match(true){
			$equal=>"Есть по $apples $a и $o.",
			!$apples=>"Есть только $oranges $o.",
			!$oranges=>"Есть только $apples $a.",
			default=>"Есть $apples $a и $oranges $o."
		};
	}
];
