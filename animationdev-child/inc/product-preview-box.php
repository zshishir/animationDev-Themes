<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function animationdev_product_preview_box() {

	global $product;

	if ( ! $product ) {
		return;
	}

	$type      = get_post_meta( $product->get_id(), '_preview_type', true );
	$url       = get_post_meta( $product->get_id(), '_preview_url', true );
	$thumbnail = get_post_meta( $product->get_id(), '_preview_thumbnail', true );

	// Use product featured image if no custom thumbnail exists
	if ( empty( $thumbnail ) ) {
		$thumbnail = get_the_post_thumbnail_url( $product->get_id(), 'large' );
	}

	echo '<div class="animationdev-preview-box">';

	/* ------------------------------------------
	   No Preview
	------------------------------------------ */

	if ( empty( $url ) ) {

		if ( ! empty( $thumbnail ) ) {

			echo '<img src="' . esc_url( $thumbnail ) . '" class="animationdev-preview-image" alt="">';

		} else {

			echo '<div class="animationdev-no-preview">';
			echo '<h3>No Preview Available</h3>';
			echo '</div>';

		}

	}

	/* ------------------------------------------
	   YouTube
	------------------------------------------ */

elseif ( $type == 'youtube' ) {

    if ( preg_match( '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $url, $matches ) ) {
        $video_id = $matches[1];
    } else {
        $video_id = '';
    }

    if ( $video_id ) {
        echo '<div class="video-wrapper">';
        echo '<iframe
            src="https://www.youtube.com/embed/' . esc_attr( $video_id ) . '?rel=0"
            title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
        </iframe>';
        echo '</div>';
    }

}

	/* ------------------------------------------
	   MP4
	------------------------------------------ */

	elseif ( $type == 'video' ) {

		echo '<video controls width="100%" preload="metadata" poster="' . esc_url( $thumbnail ) . '">
			<source src="' . esc_url( $url ) . '" type="video/mp4">
		</video>';

	}

	/* ------------------------------------------
	   HTML5 Banner
	------------------------------------------ */

	elseif ( $type == 'html5' ) {

		echo '<iframe
			src="' . esc_url( $url ) . '"
			width="100%"
			height="550"
			frameborder="0">
		</iframe>';

	}

	/* ------------------------------------------
	   Image
	------------------------------------------ */

	elseif ( $type == 'image' ) {

		echo '<img src="' . esc_url( $url ) . '" class="animationdev-preview-image" alt="">';

	}

	echo '</div>';

}