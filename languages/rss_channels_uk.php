<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'наступне оновлення',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
