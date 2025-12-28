<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<!-- Start Hero Section -->
<div class="hero">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-lg-5">
				<div class="intro-excerpt">
					<h1>Cart</h1>
				</div>
			</div>
			<div class="col-lg-7">
				
			</div>
		</div>
	</div>
</div>
<!-- End Hero Section -->


<div class="untree_co-section before-footer-section">
	<div class="container px-lg-5" style="padding-left: 75px; padding-right: 75px; max-width: 100%;">
		<div class="row mb-5">
			<form class="col-md-12 woocommerce-cart-form" id="woocommerce-cart-form" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
				<?php do_action( 'woocommerce_before_cart_table' ); ?>
				
				<div class="site-blocks-table">
					<table class="table table-hover">
						<thead>
							<tr>
								<th class="product-thumbnail py-3 text-center">Image</th>
								<th class="product-name py-3">Product</th>
								<th class="product-price py-3 text-right">Price</th>
								<th class="product-quantity py-3 text-center">Quantity</th>
								<th class="product-total py-3 text-right">Total</th>
								<th class="product-remove py-3 text-center">Remove</th>
							</tr>
						</thead>
						<tbody>
							<?php do_action( 'woocommerce_before_cart_contents' ); ?>

							<?php
							foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
								$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
								$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
								$product_name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );

								if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
									$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
									?>
									<tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
										
										<td class="product-thumbnail py-3 text-center align-middle">
											<?php
											$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
											if ( ! $product_permalink ) {
												echo $thumbnail; // PHPCS: XSS ok.
											} else {
												printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
											}
											?>
										</td>

										<td class="product-name py-3 align-middle">
											<h2 class="h5 text-black mb-0">
												<?php
												if ( ! $product_permalink ) {
													echo wp_kses_post( $product_name );
												} else {
													echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
												}
												?>
											</h2>
											<?php
											do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
											echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.
											if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
											}
											?>
										</td>

										<td class="product-price py-3 text-right align-middle">
											<?php
												echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
											?>
										</td>

										<td class="product-quantity py-3 text-center align-middle">
											<?php
											if ( $_product->is_sold_individually() ) {
												$min_quantity = 1;
												$max_quantity = 1;
											} else {
												$min_quantity = 0;
												$max_quantity = $_product->get_max_purchase_quantity();
											}

											$product_quantity = woocommerce_quantity_input(
												array(
													'input_name'   => "cart[{$cart_item_key}][qty]",
													'input_value'  => $cart_item['quantity'],
													'max_value'    => $max_quantity,
													'min_value'    => $min_quantity,
													'product_name' => $product_name,
												),
												$_product,
												false
											);

											echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
											?>
										</td>

										<td class="product-total py-3 text-right align-middle">
											<?php
												echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
											?>
										</td>

										<td class="product-remove py-3 text-center align-middle">
											<?php
												echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
													'woocommerce_cart_item_remove_link',
													sprintf(
														'<a href="%s" class="btn btn-black btn-sm" aria-label="%s" data-product_id="%s" data-product_sku="%s">X</a>',
														esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
														esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
														esc_attr( $product_id ),
														esc_attr( $_product->get_sku() )
													),
													$cart_item_key
												);
											?>
										</td>
									</tr>
									<?php
								}
							}
							?>

							<?php do_action( 'woocommerce_after_cart_contents' ); ?>
						</tbody>
					</table>
				</div>
				
				<?php do_action( 'woocommerce_after_cart_table' ); ?>
				
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
			</form>
		</div>

		<div class="row pt-4 align-items-start">
			<div class="col-md-6">
				<div class="row mb-5">
					<div class="col-md-6 mb-3 mb-md-0">
						<button type="submit" form="woocommerce-cart-form" class="btn btn-black btn-sm btn-block" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>">Update Cart</button>
					</div>
					<div class="col-md-6">
						<a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" class="btn btn-outline-black btn-sm btn-block">Continue Shopping</a>
					</div>
				</div>
				<?php if ( wc_coupons_enabled() ) { ?>
					<div class="row pt-3">
						<div class="col-md-12 mb-3">
							<label class="text-black h4 d-block" for="coupon">Coupon</label>
							<p class="mb-2">Enter your coupon code if you have one.</p>
						</div>
						<div class="col-md-8 mb-3 mb-md-0">
							<input type="text" name="coupon_code" class="form-control py-3" id="coupon" placeholder="Coupon Code" value="">
						</div>
						<div class="col-md-4">
							<button type="submit" form="woocommerce-cart-form" class="btn btn-black btn-block" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>">Apply Coupon</button>
						</div>
					</div>
				<?php } ?>
			</div>
			<div class="col-md-6 pl-md-5 pt-4 pt-md-0">
				<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
				<?php do_action( 'woocommerce_cart_collaterals' ); ?>
			</div>
		</div>
	</div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
