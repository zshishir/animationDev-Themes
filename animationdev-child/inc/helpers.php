<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function animationdev_product_info( $key ) {

	global $product;

	if ( ! $product ) {
		return '';
	}

	return get_post_meta(
		$product->get_id(),
		$key,
		true
	);

}