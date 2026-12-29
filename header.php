<?php
/**
 * Theme header template.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$header_size   = get_theme_mod( 'jbclaw_header_size', 'small' );
$header_sticky = (bool) get_theme_mod( 'jbclaw_header_sticky', true );
$show_toggle   = (bool) get_theme_mod( 'jbclaw_show_theme_toggle', true );
$show_search   = (bool) get_theme_mod( 'jbclaw_show_header_search', true );
$cta_enable    = (bool) get_theme_mod( 'jbclaw_header_cta_enable', false );
$cta_label     = trim( (string) get_theme_mod( 'jbclaw_header_cta_label', __( 'Contact Us', 'jbclaw-theme' ) ) );
$cta_url       = trim( (string) get_theme_mod( 'jbclaw_header_cta_url', '' ) );
$cta_style     = get_theme_mod( 'jbclaw_header_cta_style', 'accent' );
$cta_new_tab   = (bool) get_theme_mod( 'jbclaw_header_cta_new_tab', false );
$header_image  = get_header_image();

$header_classes = array( 'site-header', 'site-header--' . $header_size );
if ( $header_sticky ) {
	$header_classes[] = 'is-sticky';
}
if ( $header_image && 'large' === $header_size ) {
	$header_classes[] = 'has-header-image';
}
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link sr-only sr-only-focusable" href="#primary">
	<?php esc_html_e( 'Skip to main content', 'jbclaw-theme' ); ?>
</a>

<div id="page" class="site">
	<header
		id="masthead"
		class="<?php echo esc_attr( implode( ' ', $header_classes ) ); ?>"
		<?php if ( $header_image && 'large' === $header_size ) : ?>
			style="background-image: url('<?php echo esc_url( $header_image ); ?>');"
		<?php endif; ?>
	>
		<?php if ( $header_image && 'large' === $header_size ) : ?>
			<div class="site-header__overlay" aria-hidden="true"></div>
		<?php endif; ?>

		<div class="site-header__inner container">
			<div class="site-branding">
				<?php jbclaw_site_branding(); ?>
			</div>

			<div class="site-header__controls">
				<?php if ( $cta_enable && '' !== $cta_label && '' !== $cta_url ) : ?>
					<a
						href="<?php echo esc_url( $cta_url ); ?>"
						class="btn header-cta header-cta--<?php echo esc_attr( $cta_style ); ?>"
						<?php if ( $cta_new_tab ) : ?>
							target="_blank" rel="noopener noreferrer"
						<?php endif; ?>
					>
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $show_search ) : ?>
					<button
						type="button"
						class="header-icon-btn js-search-toggle"
						aria-expanded="false"
						aria-controls="header-live-search"
						aria-label="<?php esc_attr_e( 'Open search', 'jbclaw-theme' ); ?>"
					>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					</button>
				<?php endif; ?>

				<?php if ( $show_toggle ) : ?>
					<button
						type="button"
						class="header-icon-btn theme-toggle js-theme-toggle"
						aria-label="<?php esc_attr_e( 'Toggle color theme', 'jbclaw-theme' ); ?>"
						aria-pressed="false"
					>
						<svg class="theme-toggle__icon theme-toggle__icon--sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="12" r="5"></circle>
							<line x1="12" y1="1" x2="12" y2="3"></line>
							<line x1="12" y1="21" x2="12" y2="23"></line>
							<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
							<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
							<line x1="1" y1="12" x2="3" y2="12"></line>
							<line x1="21" y1="12" x2="23" y2="12"></line>
							<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
							<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
						</svg>
						<svg class="theme-toggle__icon theme-toggle__icon--moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
						</svg>
					</button>
				<?php endif; ?>

				<button
					type="button"
					class="menu-toggle js-menu-toggle"
					aria-controls="site-navigation"
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Open navigation menu', 'jbclaw-theme' ); ?>"
				>
					<span class="menu-toggle__bars" aria-hidden="true">
						<span></span>
						<span></span>
						<span></span>
					</span>
					<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'jbclaw-theme' ); ?></span>
				</button>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'jbclaw-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'jbclaw_primary_menu_fallback',
					)
				);
				?>
			</nav>
		</div>

		<?php if ( $header_image && 'small' === $header_size ) : ?>
			<div class="site-header-banner">
				<img src="<?php echo esc_url( $header_image ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="site-header-banner__img" />
			</div>
		<?php endif; ?>

		<?php if ( $show_search ) : ?>
			<?php get_template_part( 'template-parts/header-search' ); ?>
		<?php endif; ?>
	</header>

	<div class="sr-only" role="status" aria-live="polite" aria-atomic="true" id="jbclaw-announcer"></div>

	<?php jbclaw_render_breadcrumbs(); ?>

	<main id="primary" class="site-main" tabindex="-1">
