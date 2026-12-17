<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function animationdev_live_preview_button() {

	global $product;

	if ( ! $product ) {
		return;
	}

	$type = get_post_meta( $product->get_id(), '_preview_type', true );
	$url  = get_post_meta( $product->get_id(), '_preview_url', true );

	if ( empty( $url ) ) {
		return;
	}

	$link      = $url;
	$data_type = 'iframe';

	switch ( $type ) {

		case 'youtube':

			if ( preg_match( '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $url, $matches ) ) {
				$link = 'https://www.youtube.com/embed/' . $matches[1];
			}

			$data_type = 'iframe';
			break;

		case 'video':

			$data_type = 'video';
			break;

		case 'image':

			$data_type = 'image';
			break;

		case 'html5':

			$data_type = 'iframe';
			break;

		default:

			$data_type = 'iframe';
			break;
	}

	echo '<a
		class="animationdev-preview-btn"
		data-fancybox
		data-type="' . esc_attr( $data_type ) . '"
		href="' . esc_url( $link ) . '">
		▶ Live Preview
	</a>';

}