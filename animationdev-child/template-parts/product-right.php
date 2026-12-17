<div class="animationdev-right">

    <?php woocommerce_template_single_title(); ?>

    <?php woocommerce_template_single_price(); ?>

    <?php woocommerce_template_single_excerpt(); ?>

  <?php animationdev_live_preview_button(); ?>



<?php animationdev_download_button(); ?>

    <div class="animationdev-specs">

        <h3>Product Details</h3>

        <table>

            <tr>
                <th>Software</th>
                <td><?php echo esc_html( animationdev_product_info('_software') ); ?></td>
            </tr>

            <tr>
                <th>Resolution</th>
                <td><?php echo esc_html( animationdev_product_info('_resolution') ); ?></td>
            </tr>

            <tr>
                <th>Duration</th>
                <td><?php echo esc_html( animationdev_product_info('_duration') ); ?></td>
            </tr>

            <tr>
                <th>File Size</th>
                <td><?php echo esc_html( animationdev_product_info('_file_size') ); ?></td>
            </tr>

            <tr>
                <th>File Format</th>
                <td><?php echo esc_html( animationdev_product_info('_file_format') ); ?></td>
            </tr>

            <tr>
                <th>Compatible</th>
                <td><?php echo esc_html( animationdev_product_info('_compatible') ); ?></td>
            </tr>

        </table>

    </div>

</div>