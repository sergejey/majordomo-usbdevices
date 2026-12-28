<?php

$dictionary = array(
	'USBDEVICES_NA' => 'не задано',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
