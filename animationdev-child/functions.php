<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme Setup
 */

function animationdev_setup() {

	add_theme_support( 'woocommerce' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	

}
add_action( 'after_setup_theme', 'animationdev_setup' );


/**
 * Load CSS & JS
 */

function animationdev_assets() {
// Swiper CSS
wp_enqueue_style(
    'swiper-css',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    array(),
    '11'
);

// Swiper JS
wp_enqueue_script(
    'swiper-js',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    array(),
    '11',
    true
);
	// Parent Theme
	wp_enqueue_style(
		'blocksy-parent',
		get_template_directory_uri() . '/style.css'
	);

	// Child Theme
	wp_enqueue_style(
		'animationdev-style',
		get_stylesheet_uri(),
		array( 'blocksy-parent' ),
		wp_get_theme()->get( 'Version' )
	);

	// CSS Files
	wp_enqueue_style(
		'animationdev-single-product',
		get_stylesheet_directory_uri() . '/assets/css/single-product.css',
		array(),
		'1.0'
	);

	wp_enqueue_style(
		'animationdev-buttons',
		get_stylesheet_directory_uri() . '/assets/css/buttons.css',
		array(),
		'1.0'
	);

	wp_enqueue_style(
		'animationdev-shop',
		get_stylesheet_directory_uri() . '/assets/css/shop.css',
		array(),
		'1.0'
	);

	wp_enqueue_style(
		'animationdev-responsive',
		get_stylesheet_directory_uri() . '/assets/css/responsive.css',
		array(),
		'1.0'
	);

	// JS
	wp_enqueue_script(
		'animationdev-custom',
		get_stylesheet_directory_uri() . '/assets/js/custom.js',
		array('jquery'),
		'1.0',
		true
	);
	wp_enqueue_style(
    'animationdev-home',
    get_stylesheet_directory_uri() . '/assets/css/home.css',
    array(),
    '1.0'
);

wp_enqueue_style(
    'animationdev-header',
    get_stylesheet_directory_uri() . '/assets/css/header.css',
    array(),
    '1.0'
);
wp_enqueue_script(
    'animationdev-header',
    get_stylesheet_directory_uri() . '/assets/js/header.js',
    array(),
    '1.0',
    true
);

wp_enqueue_style(
    'animationdev-quote',
    get_stylesheet_directory_uri() . '/assets/css/quote.css',
    array(),
    '1.0'
);

if ( is_page( 'get-a-quote' ) ) {
    // Must load before quote.js so `grecaptcha` exists when quote.js runs.
    wp_enqueue_script(
        'google-recaptcha',
        'https://www.google.com/recaptcha/api.js?render=6LetdmgtAAAAAObGZ8nYrvrFQyVda4uB5Rr92p0L',
        array(),
        null,
        true
    );

    wp_enqueue_script(
        'animationdev-quote',
        get_stylesheet_directory_uri() . '/assets/js/quote.js',
        array( 'google-recaptcha' ),
        '1.2',
        true
    );
}
}
add_action( 'wp_enqueue_scripts', 'animationdev_assets' );


/**
 * Include Files
 */

require_once get_stylesheet_directory() . '/inc/helpers.php';

//require_once get_stylesheet_directory() . '/inc/product-fields.php';

require_once get_stylesheet_directory() . '/inc/product-preview.php';

require_once get_stylesheet_directory() . '/inc/product-preview-box.php';

require_once get_stylesheet_directory() . '/inc/product-download.php';
require_once get_stylesheet_directory() . '/inc/quote-handler.php';

/**
 * Remove Add to Cart button from Shop & Category pages
 */
function animationdev_remove_loop_add_to_cart() {
    remove_action(
        'woocommerce_after_shop_loop_item',
        'woocommerce_template_loop_add_to_cart',
        10
    );
}
add_action( 'init', 'animationdev_remove_loop_add_to_cart' );

/**
 * View Details button on Shop Page
 */

add_action(
    'woocommerce_after_shop_loop_item',
    'animationdev_view_details_button',
    20
);

function animationdev_view_details_button() {

    global $product;

    echo '<a class="animationdev-view-details" href="' .
        get_permalink( $product->get_id() ) .
        '">View Details</a>';

}

/**
 * Hide price on Shop & Category pages
 */
remove_action(
    'woocommerce_after_shop_loop_item_title',
    'woocommerce_template_loop_price',
    10
);

/**
 * Show Product Software
 */
add_action(
    'woocommerce_after_shop_loop_item_title',
    'animationdev_shop_product_info',
    12
);

function animationdev_shop_product_info() {

    global $product;

    $software = get_post_meta(
        $product->get_id(),
        '_software',
        true
    );

    if ( ! empty( $software ) ) {

        echo '<div class="animationdev-software">';
        echo esc_html( $software );
        echo '</div>';

    }

}

/**
 * Fancybox
 */
function animationdev_fancybox_assets() {

	wp_enqueue_style(
		'fancybox-css',
		'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css',
		array(),
		'5.0'
	);

	wp_enqueue_script(
		'fancybox-js',
		'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js',
		array(),
		'5.0',
		true
	);

}
add_action( 'wp_enqueue_scripts', 'animationdev_fancybox_assets' );

/**
 * Hide quantity field for all products
 * (Ideal for digital products)
 */
add_filter( 'woocommerce_is_sold_individually', '__return_true' );



/**
 * Redirect to Cart after Add to Cart
 */
add_filter( 'woocommerce_add_to_cart_redirect', function () {
    return wc_get_cart_url();
} );


/**
 * Cart Icon
 */
function animationdev_cart_icon() {

    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

    echo '<a class="animationdev-cart-icon" href="' . esc_url( wc_get_cart_url() ) . '">

        🛒

        <span>' . intval( $count ) . '</span>

    </a>';

}

