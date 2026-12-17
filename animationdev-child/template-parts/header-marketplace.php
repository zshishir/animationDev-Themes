<header class="ad-header">

    <div class="ad-container">

        <div class="ad-left">

            <button class="ad-menu-toggle">

                ☰

            </button>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="ad-logo">

                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    bloginfo('name');
                }
                ?>

            </a>

        </div>

        <div class="ad-center">

            <form action="<?php echo esc_url(home_url('/')); ?>" method="get">

                <input
                    type="search"
                    name="s"
                    placeholder="Search digital assets...">

                <input
                    type="hidden"
                    name="post_type"
                    value="product">

            </form>

        </div>

        <div class="ad-right">

            <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">

                👤

            </a>

            <a href="<?php echo esc_url(wc_get_cart_url()); ?>">

                🛒

                <span>

                    <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>

                </span>

            </a>

        </div>

    </div>

</header>


<div class="ad-sidebar-overlay"></div>


<div class="ad-sidebar">

    <button class="ad-close">

        ×

    </button>

    <?php

    wp_nav_menu(array(

        'theme_location' => 'primary',

        'container' => false,

        'menu_class' => 'ad-sidebar-menu'

    ));

    ?>

</div>