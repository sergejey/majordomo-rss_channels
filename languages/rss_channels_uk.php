<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'наступне оновлення',
	'RSS_LOG_CYCLE_START' => 'запущено',
	'RSS_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
