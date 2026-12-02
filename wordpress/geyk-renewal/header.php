<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'geyk-renewal' ); ?></a>
<header class="content-header">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img src="<?php echo esc_url( geyk_asset( 'assets/geyk-logo.png' ) ); ?>" width="104" height="32" alt="GEYK">
	</a>
	<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => 'nav', 'fallback_cb' => false ) ); ?>
</header>
