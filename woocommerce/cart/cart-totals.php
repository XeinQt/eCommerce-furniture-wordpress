<?php
/**
 * Cart totals
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-totals.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="row justify-content-end">
	<div class="col-md-7">
		<div class="row pb-3">
			<div class="col-md-12 text-right border-bottom mb-4 pb-3">
				<h3 class="text-black h4 text-uppercase mb-0">Cart Totals</h3>
			</div>
		</div>

		<?php do_action( 'woocommerce_before_cart_totals' ); ?>

		<div class="row mb-3 py-2 align-items-center">
			<div class="col-md-6">
				<span class="text-black">Subtotal</span>
			</div>
			<div class="col-md-6 text-right">
				<strong class="text-black"><?php wc_cart_totals_subtotal_html(); ?></strong>
			</div>
		</div>

		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<div class="row mb-3 py-2 align-items-center">
				<div class="col-md-6">
					<span class="text-black"><?php wc_cart_totals_coupon_label( $coupon ); ?></span>
				</div>
				<div class="col-md-6 text-right">
					<strong class="text-black"><?php wc_cart_totals_coupon_html( $coupon ); ?></strong>
				</div>
			</div>
		<?php endforeach; ?>

		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
			<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>
			<?php wc_cart_totals_shipping_html(); ?>
			<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>
		<?php elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>
			<div class="row mb-3 py-2 align-items-center">
				<div class="col-md-6">
					<span class="text-black"><?php esc_html_e( 'Shipping', 'woocommerce' ); ?></span>
				</div>
				<div class="col-md-6 text-right">
					<?php woocommerce_shipping_calculator(); ?>
				</div>
			</div>
		<?php endif; ?>

		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<div class="row mb-3 py-2 align-items-center">
				<div class="col-md-6">
					<span class="text-black"><?php echo esc_html( $fee->name ); ?></span>
				</div>
				<div class="col-md-6 text-right">
					<strong class="text-black"><?php wc_cart_totals_fee_html( $fee ); ?></strong>
				</div>
			</div>
		<?php endforeach; ?>

		<?php
		if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) {
			$taxable_address = WC()->customer->get_taxable_address();
			$estimated_text  = '';

			if ( WC()->customer->is_customer_outside_base() && ! WC()->customer->has_calculated_shipping() ) {
				$estimated_text = sprintf( ' <small>' . esc_html__( '(estimated for %s)', 'woocommerce' ) . '</small>', WC()->countries->estimated_for_prefix( $taxable_address[0] ) . WC()->countries->countries[ $taxable_address[0] ] );
			}

			if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) {
				foreach ( WC()->cart->get_tax_totals() as $code => $tax ) {
					?>
					<div class="row mb-3 py-2 align-items-center">
						<div class="col-md-6">
							<span class="text-black"><?php echo esc_html( $tax->label ) . $estimated_text; ?></span>
						</div>
						<div class="col-md-6 text-right">
							<strong class="text-black"><?php echo wp_kses_post( $tax->formatted_amount ); ?></strong>
						</div>
					</div>
					<?php
				}
			} else {
				?>
				<div class="row mb-3 py-2 align-items-center">
					<div class="col-md-6">
						<span class="text-black"><?php echo esc_html( WC()->countries->tax_or_vat() ) . $estimated_text; ?></span>
					</div>
					<div class="col-md-6 text-right">
						<strong class="text-black"><?php wc_cart_totals_taxes_total_html(); ?></strong>
					</div>
				</div>
				<?php
			}
		}
		?>

		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>

		<div class="row mb-4 py-2 align-items-center">
			<div class="col-md-6">
				<span class="text-black">Total</span>
			</div>
			<div class="col-md-6 text-right">
				<strong class="text-black"><?php wc_cart_totals_order_total_html(); ?></strong>
			</div>
		</div>

		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>

		<div class="row pt-2">
			<div class="col-md-12">
				<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
			</div>
		</div>

		<?php do_action( 'woocommerce_after_cart_totals' ); ?>
	</div>
</div>
