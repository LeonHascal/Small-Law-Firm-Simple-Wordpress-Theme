<?php
/**
 * SEO files integration: AI-crawler-blocking robots.txt filter, virtual /humans.txt, and favicons.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Append AI-crawler blocking rules to WordPress's virtual /robots.txt.
 *
 * @param string $output Existing robots.txt content.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function jbclaw_filter_robots_txt( $output, $public ) {
	if ( ! $public || ! get_theme_mod( 'jbclaw_block_ai_crawlers', true ) ) {
		return $output;
	}

	$ai_bots = array(
		'GPTBot',
		'ChatGPT-User',
		'OAI-SearchBot',
		'ClaudeBot',
		'Claude-Web',
		'anthropic-ai',
		'Google-Extended',
		'CCBot',
		'PerplexityBot',
		'Perplexity-User',
		'Bytespider',
		'Amazonbot',
		'Applebot-Extended',
		'FacebookBot',
		'meta-externalagent',
		'meta-externalfetcher',
		'cohere-ai',
		'cohere-training-data-crawler',
		'Diffbot',
		'ImagesiftBot',
		'omgili',
		'omgilibot',
		'YouBot',
		'AI2Bot',
		'Ai2Bot-Dolma',
		'DuckAssistBot',
		'Kangaroo Bot',
		'MistralAI-User',
		'Scrapy',
		'Timpibot',
		'VelenPublicWebCrawler',
		'Webzio-Extended',
	);

	$rules = "\n# Block AI crawlers and training scrapers\n";
	foreach ( $ai_bots as $bot ) {
		$rules .= 'User-agent: ' . $bot . "\n";
		$rules .= "Disallow: /\n\n";
	}

	return rtrim( $output ) . "\n" . $rules;
}
add_filter( 'robots_txt', 'jbclaw_filter_robots_txt', 20, 2 );

/**
 * Register virtual rewrite rule for /humans.txt.
 */
function jbclaw_register_virtual_routes() {
	add_rewrite_rule( '^humans\.txt$', 'index.php?jbclaw_humans_txt=1', 'top' );
}
add_action( 'init', 'jbclaw_register_virtual_routes' );

/**
 * Add query var for /humans.txt.
 *
 * @param array $vars Query vars.
 * @return array
 */
function jbclaw_add_query_vars( $vars ) {
	$vars[] = 'jbclaw_humans_txt';
	return $vars;
}
add_filter( 'query_vars', 'jbclaw_add_query_vars' );

/**
 * Serve theme's humans.txt at /humans.txt when requested.
 */
function jbclaw_serve_humans_txt() {
	if ( '1' !== get_query_var( 'jbclaw_humans_txt' ) ) {
		return;
	}

	$file = JBCLAW_THEME_DIR . '/humans.txt';
	header( 'Content-Type: text/plain; charset=utf-8' );
	if ( file_exists( $file ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		echo file_get_contents( $file );
	} else {
		echo "/* TEAM */\nSite: " . esc_html( get_bloginfo( 'name' ) ) . "\n";
	}
	exit;
}
add_action( 'template_redirect', 'jbclaw_serve_humans_txt' );

/**
 * Output default theme favicon tags on every page (respects WP Site Icon if set).
 */
function jbclaw_output_favicon_tags() {
	$icon_svg = JBCLAW_THEME_URI . '/assets/images/favicon.svg';
	$icon_32  = JBCLAW_THEME_URI . '/assets/images/favicon-32x32.svg';
	$manifest = JBCLAW_THEME_URI . '/assets/images/site.webmanifest';

	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon_svg ) . '">' . "\n";
		echo '<link rel="alternate icon" type="image/svg+xml" sizes="32x32" href="' . esc_url( $icon_32 ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $icon_svg ) . '">' . "\n";
	}

	echo '<link rel="manifest" href="' . esc_url( $manifest ) . '">' . "\n";
	echo '<meta name="theme-color" content="' . esc_attr( jbclaw_get_effective_colors( 'light' )['primary'] ) . '">' . "\n";
	echo '<link rel="author" href="' . esc_url( home_url( '/humans.txt' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'jbclaw_output_favicon_tags', 5 );
