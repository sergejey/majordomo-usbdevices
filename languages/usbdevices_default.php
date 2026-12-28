<?php

$dictionary = array(
	'USBDEVICES_NA' => 'n/a',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
