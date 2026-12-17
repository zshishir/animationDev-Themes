<?php

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}


/*
|--------------------------------------------------------------------------
| Product Information
|--------------------------------------------------------------------------
*/

$product_id = $product->get_id();

$product_url = get_permalink( $product_id );

$thumbnail = get_post_meta(
    $product_id,
    '_preview_thumbnail',
    true
);

if ( empty( $thumbnail ) ) {

    $thumbnail = get_the_post_thumbnail_url(
        $product_id,
        'large'
    );

}

$price = $product->get_price();


/*
|--------------------------------------------------------------------------
| Free / Premium
|--------------------------------------------------------------------------
*/

$is_free_download = (
    $product->is_downloadable()
    &&
    floatval( $price ) <= 0
);

?>

<div class="animationdev-card">


    <!-- =====================================================
         PRODUCT IMAGE
         ===================================================== -->

    <div class="animationdev-thumb">


        <?php if ( $is_free_download ) : ?>

            <span class="animationdev-badge free">
                FREE
            </span>

        <?php else : ?>

            <span class="animationdev-badge premium">
                PREMIUM
            </span>

        <?php endif; ?>


        <!-- Product image -->

        <a
            href="<?php echo esc_url( $product_url ); ?>"
            class="animationdev-image-link"
        >

            <?php if ( $thumbnail ) : ?>

                <img
                    src="<?php echo esc_url( $thumbnail ); ?>"
                    alt="<?php echo esc_attr( $product->get_name() ); ?>"
                >

            <?php endif; ?>

        </a>


        <!-- =================================================
             OVERLAY
             ================================================= -->

        <div class="animationdev-overlay">

            <div class="animationdev-buttons">


                <!-- ==============================
                     LIVE PREVIEW
                     ============================== -->

                <?php

                /*
                 * DO NOT replace this with a normal link.
                 *
                 * Your existing function creates
                 * the Fancybox preview link.
                 */

                animationdev_live_preview_button();

                ?>


                <!-- ==============================
                     FREE / PREMIUM ACTION
                     ============================== -->

                <?php if ( $is_free_download ) : ?>


                    <?php

                    $downloads = $product->get_downloads();

                    if ( ! empty( $downloads ) ) :

                        $download = reset( $downloads );

                        $download_url = $download->get_file();

                    ?>

                        <a
                            href="<?php echo esc_url( $download_url ); ?>"
                            class="animationdev-view-btn animationdev-free-download"
                            download
                        >
                            ↓ Free Download
                        </a>


                    <?php else : ?>


                        <a
                            href="<?php echo esc_url( $product_url ); ?>"
                            class="animationdev-view-btn"
                        >
                            View Details
                        </a>


                    <?php endif; ?>


                <?php else : ?>


                    <a
                        href="<?php echo esc_url( $product_url ); ?>"
                        class="animationdev-view-btn"
                    >
                        View Details
                    </a>


                <?php endif; ?>


            </div>

        </div>

    </div>


    <!-- =====================================================
         PRODUCT INFORMATION
         ===================================================== -->

    <div class="animationdev-content">


        <h3>

            <a
                href="<?php echo esc_url( $product_url ); ?>"
            >

                <?php echo esc_html( $product->get_name() ); ?>

            </a>

        </h3>


        <?php if ( ! $is_free_download ) : ?>

            <div class="animationdev-price">

                <?php echo wp_kses_post( $product->get_price_html() ); ?>

            </div>

        <?php endif; ?>


    </div>


</div>