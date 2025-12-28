<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="untree_co-section before-footer-section">
	<div class="container px-lg-5" style="padding-left: 75px; padding-right: 75px; max-width: 100%;">
		<div class="row">
			<div class="col-md-12 mb-4">
				<h1 class="mb-4"><?php esc_html_e( 'My Account', 'woocommerce' ); ?></h1>
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-3 mb-4 mb-md-0">
				<?php
				/**
				 * My Account navigation.
				 *
				 * @since 2.6.0
				 */
				do_action( 'woocommerce_account_navigation' );
				?>
			</div>
			
			<div class="col-md-9">
				<div class="woocommerce-MyAccount-content">
					<?php
						/**
						 * My Account content.
						 *
						 * @since 2.6.0
						 */
						do_action( 'woocommerce_account_content' );
					?>
				</div>
			</div>
		</div>
	</div>
</div>
