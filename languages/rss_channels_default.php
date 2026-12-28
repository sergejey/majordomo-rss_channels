<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'next update',
	'RSS_LOG_CYCLE_START' => 'running',
	'RSS_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
