<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#656733">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'lamouissone' ); ?></a>

<header class="site-header">
	<a class="site-header__name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>

	<?php if ( has_nav_menu( 'main-nav' ) ) : ?>
		<button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav"><?php esc_html_e( 'Menu', 'lamouissone' ); ?></button>
		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'lamouissone' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main-nav',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'depth'          => 2,
			) );
			?>
		</nav>
	<?php endif; ?>
</header>

<main class="site-main" id="main">
