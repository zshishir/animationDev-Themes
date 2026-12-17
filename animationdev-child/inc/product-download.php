<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function animationdev_download_button() {

	global $product;

	if ( ! $product ) {
		return;
	}

	echo '<div class="animationdev-product-buttons">';

	/*
	|--------------------------------------------------------------------------
	| FREE DOWNLOAD
	|--------------------------------------------------------------------------
	*/

	if ( $product->is_downloadable() && floatval( $product->get_price() ) <= 0 ) {

		$downloads = $product->get_downloads();

		if ( ! empty( $downloads ) ) {

			$file = reset( $downloads );

			echo '<a href="' . esc_url( $file->get_file() ) . '" class="animationdev-btn animationdev-download">';
			echo '⬇ Free Download';
			echo '</a>';

		}

		else {

			echo '<a href="#" class="animationdev-btn animationdev-disabled">';
			echo 'Download Not Available';
			echo '</a>';

		}

	}

	/*
	|--------------------------------------------------------------------------
	| PREMIUM PRODUCT
	|--------------------------------------------------------------------------
	*/

	else {

		woocommerce_template_single_add_to_cart();

	}

	echo '</div>';

}