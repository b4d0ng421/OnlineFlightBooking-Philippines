<?php
function subview($file){
	$file = __DIR__.'/../sub-views/'.$file;
	include $file;
}

// Single source of truth for fares. Used by book_flight.php (to display the
// price) AND includes/pass_detail.inc.php (to re-calculate it on the server),
// so the two can never disagree and the browser can't change the price.
function calc_fare($base_price, $passengers, $type, $class){
	$price = (int)$base_price * (int)$passengers;
	if ($type === 'round') {
		$price = $price * 2;
	}
	if ($class === 'B') {
		$price = (int) round($price * 1.5);
	}
	return (int)$price;
}
