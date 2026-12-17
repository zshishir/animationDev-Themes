<section class="animationdev-home-products">

    <div class="animationdev-container">

        <h2>Featured Creative Assets</h2>
        <p>Explore professionally crafted motion graphics, video banners, HTML5 banners, and digital creative assets.</p>

        <div class="animationdev-product-grid">

        <?php

        $query = new WP_Query(array(

            'post_type' => 'product',

            'posts_per_page' => 12,

            'post_status' => 'publish'

        ));

        while($query->have_posts()) :

            $query->the_post();

            wc_get_template_part('content','product');

        endwhile;

        wp_reset_postdata();

        ?>

        </div>

    </div>

</section>