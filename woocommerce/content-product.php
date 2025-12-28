<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>
<div class="col-12 col-md-4 col-lg-3 mb-5">
	<a class="product-item" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
		<?php
		// Product Image - Using WooCommerce function for proper image handling
		$image_id = $product->get_image_id();
		if ( $image_id ) {
			$image = wp_get_attachment_image( $image_id, 'full', false, array( 'class' => 'img-fluid product-thumbnail', 'alt' => esc_attr( $product->get_name() ) ) );
			echo $image;
		} else {
			echo '<img src="' . esc_url( wc_placeholder_img_src() ) . '" class="img-fluid product-thumbnail" alt="' . esc_attr( $product->get_name() ) . '">';
		}
		?>
		
		<h3 class="product-title"><?php echo esc_html( $product->get_name() ); ?></h3>
		<strong class="product-price"><?php echo $product->get_price_html(); ?></strong>

		<span class="icon-cross">
			<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/cross.svg" class="img-fluid" alt="">
		</span>
	</a>
</div>
