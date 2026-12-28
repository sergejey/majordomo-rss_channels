<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'следующее обновление',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
