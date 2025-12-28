<?php
/**
 * The header for WooCommerce shop pages
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package restorAlentijo
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	<title>Furni Free Bootstrap 5 Template for Furniture and Interior Design Websites by Untree.co </title>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- Start Header/Navigation -->
		<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

			<div class="container">
				<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Furni<span>.</span></a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarsFurni">

					<?php
						wp_nav_menu(array(
							'menu' => 'Menu',
							'container'      => false,
							'menu_class'     => 'custom-navbar-nav navbar-nav ms-auto mb-5 mb-md-0 text-decoration-none', // Apply Bootstrap nav styling
							'fallback_cb'    => false,
							'depth'          => 2, // Allow submenus (for dropdowns)
						)); 
					?>

					<ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
						<li><a class="nav-link" href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/user.svg"></a></li>
						<li><a class="nav-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/cart.svg"></a></li>
					</ul>
				</div>
			</div>
				
		</nav>

