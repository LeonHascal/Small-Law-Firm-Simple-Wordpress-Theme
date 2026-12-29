<?php
/**
 * JBCLaw Flexible Theme functions and definitions.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JBCLAW_THEME_VERSION', '2.0.0' );
define( 'JBCLAW_THEME_DIR', get_template_directory() );
define( 'JBCLAW_THEME_URI', get_template_directory_uri() );

/**
 * Include modular theme files.
 */
require_once JBCLAW_THEME_DIR . '/inc/palettes-and-fonts.php';
require_once JBCLAW_THEME_DIR . '/inc/customizer.php';
require_once JBCLAW_THEME_DIR . '/inc/static-page-mode.php';
require_once JBCLAW_THEME_DIR . '/inc/breadcrumbs.php';
require_once JBCLAW_THEME_DIR . '/inc/structured-data.php';
require_once JBCLAW_THEME_DIR . '/inc/live-search.php';
require_once JBCLAW_THEME_DIR . '/inc/seo-and-files.php';
require_once JBCLAW_THEME_DIR . '/inc/template-tags.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function jbclaw_theme_setup() {
	load_theme_textdomain( 'jbclaw-theme', JBCLAW_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'default-image'      => '',
			'width'              => 1920,
			'height'             => 420,
			'flex-height'        => true,
			'flex-width'         => true,
			'uploads'            => true,
			'header-text'        => false,
		)
	);

	register_nav_menus(
		array(
			'primary'     => esc_html__( 'Primary Header Menu', 'jbclaw-theme' ),
			'footer_col1' => esc_html__( 'Footer Links', 'jbclaw-theme' ),
			'legal'       => esc_html__( 'Footer Bottom Bar (Optional)', 'jbclaw-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'jbclaw_theme_setup' );

/**
 * Set the content width in pixels.
 */
function jbclaw_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'jbclaw_content_width', 1200 );
}
add_action( 'after_setup_theme', 'jbclaw_content_width', 0 );

/**
 * Register widget areas for sidebar and footer presets.
 */
function jbclaw_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Primary Sidebar', 'jbclaw-theme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here for the optional sidebar.', 'jbclaw-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number */
				'name'          => sprintf( esc_html__( 'Footer Column %d', 'jbclaw-theme' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => sprintf(
					/* translators: %d: footer column number */
					esc_html__( 'Widgets placed here appear in column %d of the Medium or 4-Column footer presets.', 'jbclaw-theme' ),
					$i
				),
				'before_widget' => '<section id="%1$s" class="widget footer-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title footer-widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'jbclaw_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function jbclaw_enqueue_assets() {
	// Google Fonts URL (if enabled and not system).
	$fonts_url = jbclaw_get_google_fonts_url();
	if ( ! empty( $fonts_url ) ) {
		wp_enqueue_style( 'jbclaw-google-fonts', $fonts_url, array(), null );
	}

	// Main theme stylesheet.
	wp_enqueue_style(
		'jbclaw-theme-style',
		JBCLAW_THEME_URI . '/assets/css/theme.css',
		array(),
		JBCLAW_THEME_VERSION
	);

	// Dynamic CSS variables (palette, custom colors, fonts, header/footer options, user custom CSS).
	$dynamic_css = jbclaw_generate_dynamic_css();
	if ( ! empty( $dynamic_css ) ) {
		wp_add_inline_style( 'jbclaw-theme-style', $dynamic_css );
	}

	// Static page custom CSS if enabled on the current page.
	if ( is_singular() ) {
		$static_data = jbclaw_get_static_page_data( get_queried_object_id() );
		if ( $static_data['enabled'] && ! empty( $static_data['css'] ) ) {
			wp_add_inline_style( 'jbclaw-theme-style', $static_data['css'] );
		}
	}

	// User custom CSS from Customizer (runs last so it can override everything).
	$user_custom_css = get_theme_mod( 'jbclaw_custom_css', '' );
	if ( ! empty( trim( $user_custom_css ) ) ) {
		wp_add_inline_style( 'jbclaw-theme-style', jbclaw_sanitize_css_output( $user_custom_css ) );
	}

	// Main theme JavaScript.
	wp_enqueue_script(
		'jbclaw-theme-script',
		JBCLAW_THEME_URI . '/assets/js/theme.js',
		array(),
		JBCLAW_THEME_VERSION,
		true
	);

	wp_localize_script(
		'jbclaw-theme-script',
		'jbclawConfig',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'restUrl'      => esc_url_raw( rest_url( 'wp/v2/search' ) ),
			'searchNonce'  => wp_create_nonce( 'jbclaw_live_search_nonce' ),
			'defaultTheme' => jbclaw_get_default_color_mode(),
			'strings'      => array(
				'darkModeOn'     => esc_html__( 'Dark theme enabled', 'jbclaw-theme' ),
				'lightModeOn'    => esc_html__( 'Light theme enabled', 'jbclaw-theme' ),
				'switchToDark'   => esc_html__( 'Switch to dark theme', 'jbclaw-theme' ),
				'switchToLight'  => esc_html__( 'Switch to light theme', 'jbclaw-theme' ),
				'searching'      => esc_html__( 'Searching…', 'jbclaw-theme' ),
				'noResults'      => esc_html__( 'No matching results found.', 'jbclaw-theme' ),
				'resultsFound'   => esc_html__( '%d result(s) found.', 'jbclaw-theme' ),
				'openMenu'       => esc_html__( 'Open navigation menu', 'jbclaw-theme' ),
				'closeMenu'      => esc_html__( 'Close navigation menu', 'jbclaw-theme' ),
				'viewAllResults' => esc_html__( 'View all search results', 'jbclaw-theme' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'jbclaw_enqueue_assets' );

/**
 * Add preconnect hints for Google Fonts when active.
 */
function jbclaw_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && jbclaw_get_google_fonts_url() ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'jbclaw_resource_hints', 10, 2 );

/**
 * Add helpful body classes.
 */
function jbclaw_body_classes( $classes ) {
	$header_size   = get_theme_mod( 'jbclaw_header_size', 'small' );
	$header_sticky = (bool) get_theme_mod( 'jbclaw_header_sticky', true );
	$footer_preset = get_theme_mod( 'jbclaw_footer_preset', 'four-column' );

	$classes[] = 'jbclaw-header-' . sanitize_html_class( $header_size );
	$classes[] = 'jbclaw-footer-' . sanitize_html_class( $footer_preset );

	if ( $header_sticky ) {
		$classes[] = 'jbclaw-header-sticky';
	}

	if ( is_singular() ) {
		$static_data = jbclaw_get_static_page_data( get_queried_object_id() );
		if ( $static_data['enabled'] ) {
			$classes[] = 'jbclaw-static-page-mode';
			if ( $static_data['full_width'] ) {
				$classes[] = 'jbclaw-static-full-width';
			}
		}
	}

	if ( ! jbclaw_show_sidebar() ) {
		$classes[] = 'jbclaw-no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'jbclaw_body_classes' );

/**
 * Output tiny inline script in <head> before paint to set initial data-theme and prevent FOUC.
 */
function jbclaw_theme_init_script() {
	$default_mode = jbclaw_get_default_color_mode();
	$show_toggle  = (bool) get_theme_mod( 'jbclaw_show_theme_toggle', true );
	?>
	<script>
	(function() {
		var defaultMode = <?php echo wp_json_encode( $default_mode ); ?>;
		var showToggle = <?php echo wp_json_encode( $show_toggle ); ?>;
		var theme = defaultMode;
		if (showToggle) {
			try {
				var saved = localStorage.getItem('jbclaw_theme_mode');
				if (saved === 'light' || saved === 'dark') {
					theme = saved;
				}
			} catch (e) {}
		}
		if (theme === 'system') {
			theme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
		}
		document.documentElement.setAttribute('data-theme', theme);
		document.documentElement.classList.remove('no-js');
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'jbclaw_theme_init_script', 1 );

/**
 * Flush rewrite rules on theme switch so /humans.txt works cleanly.
 */
function jbclaw_after_switch_theme() {
	jbclaw_register_virtual_routes();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jbclaw_after_switch_theme' );
