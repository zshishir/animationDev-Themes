<?php
defined( 'ABSPATH' ) || exit;

global $product;

if ( post_password_required() ) {
	echo get_the_password_form();
	return;
}
?>

<div class="animationdev-product">

	<?php get_template_part( 'template-parts/product', 'left' ); ?>

	<?php get_template_part( 'template-parts/product', 'right' ); ?>

</div>