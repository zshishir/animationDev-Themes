<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ------------------------------------------------------------------------
 * AnimationDev Product Custom Fields
 * ------------------------------------------------------------------------
 */

add_action( 'woocommerce_product_options_general_product_data', 'animationdev_product_custom_fields' );

function animationdev_product_custom_fields() {

	echo '<div class="options_group">';

	/**
	 * Preview Type
	 */
	woocommerce_wp_select( array(
		'id'      => '_preview_type',
		'label'   => __( 'Preview Type', 'animationdev' ),
		'options' => array(
			''         => 'Select',
			'youtube'  => 'YouTube',
			'video'    => 'MP4 Video',
			'html5'    => 'HTML5 Banner',
			'image'    => 'Image',
		),
	) );

	/**
	 * Preview URL
	 */
	woocommerce_wp_text_input( array(
		'id'          => '_preview_url',
		'label'       => __( 'Preview URL', 'animationdev' ),
		'placeholder' => 'https://...',
	) );

	/**


	/**
	 * Software Used
	 */
	woocommerce_wp_text_input( array(
		'id'    => '_software',
		'label' => __( 'Software', 'animationdev' ),
	) );

	/**
	 * Resolution
	 */
	woocommerce_wp_text_input( array(
		'id'    => '_resolution',
		'label' => __( 'Resolution', 'animationdev' ),
	) );

	/**
	 * Duration
	 */
	woocommerce_wp_text_input( array(
		'id'    => '_duration',
		'label' => __( 'Duration', 'animationdev' ),
	) );
/**
 * File Size
 */
woocommerce_wp_text_input( array(
    'id'    => '_file_size',
    'label' => __( 'File Size', 'animationdev' ),
) );

/**
 * File Format
 */
woocommerce_wp_text_input( array(
    'id'    => '_file_format',
    'label' => __( 'File Format', 'animationdev' ),
) );

/**
 * Compatible Software
 */
woocommerce_wp_text_input( array(
    'id'    => '_compatible',
    'label' => __( 'Compatible With', 'animationdev' ),
) );
	echo '</div>';
}

/**
 * ------------------------------------------------------------------------
 * Save Product Custom Fields
 * ------------------------------------------------------------------------
 */

add_action( 'woocommerce_process_product_meta', 'animationdev_save_product_custom_fields' );

function animationdev_save_product_custom_fields( $product_id ) {

	$fields = array(
  '_preview_type',
    '_preview_url',
    '_software',
    '_resolution',
    '_duration',
    '_file_size',
    '_file_format',
    '_compatible',
	);

	foreach ( $fields as $field ) {

		if ( isset( $_POST[ $field ] ) ) {

			update_post_meta(
				$product_id,
				$field,
				sanitize_text_field( wp_unslash( $_POST[ $field ] ) )
			);

		}

	}
}