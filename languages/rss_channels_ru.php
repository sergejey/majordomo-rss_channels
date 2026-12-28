<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'следующее обновление',
	'RSS_LOG_CYCLE_START' => 'запущен',
	'RSS_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
