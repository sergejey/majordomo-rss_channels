<?php

$dictionary = array(
	'RSS_NEXT_UPDATE' => 'next update',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
