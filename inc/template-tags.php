<?php
/**
 * Reusable template helper tags.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize inline CSS output.
 *
 * @param string $css Raw CSS.
 * @return string
 */
function jbclaw_sanitize_css_output( $css ) {
	return wp_strip_all_tags( (string) $css );
}

/**
 * Determine whether the primary sidebar should render on the current view.
 * By default, the sidebar only displays on single blog posts (when widgets exist).
 *
 * @return bool
 */
function jbclaw_show_sidebar() {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		return false;
	}

	// Check per-page/per-post override first.
	if ( is_singular() ) {
		$override = get_post_meta( get_queried_object_id(), '_jbclaw_sidebar_mode', true );
		if ( 'hide' === $override ) {
			return false;
		}
		if ( 'show' === $override ) {
			return true;
		}
	}

	if ( is_singular( 'post' ) ) {
		return (bool) get_theme_mod( 'jbclaw_sidebar_on_posts', true );
	}

	if ( is_page() ) {
		return (bool) get_theme_mod( 'jbclaw_sidebar_on_pages', false );
	}

	if ( is_home() || is_archive() || is_search() ) {
		return (bool) get_theme_mod( 'jbclaw_sidebar_on_archives', false );
	}

	return false;
}

/**
 * Display site logo or accessible site title/tagline.
 */
function jbclaw_site_branding() {
	if ( has_custom_logo() ) {
		echo '<div class="site-logo">';
		the_custom_logo();
		echo '</div>';
	} else {
		$tag = ( is_front_page() && is_home() ) ? 'h1' : 'p';
		printf(
			'<%1$s class="site-title"><a href="%2$s" rel="home">%3$s</a></%1$s>',
			esc_attr( $tag ),
			esc_url( home_url( '/' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
	}

	$description = get_bloginfo( 'description', 'display' );
	if ( $description && 'large' === get_theme_mod( 'jbclaw_header_size', 'small' ) ) {
		echo '<p class="site-description">' . esc_html( $description ) . '</p>';
	}
}

/**
 * Fallback menu when no WordPress menu is assigned to 'primary'.
 */
function jbclaw_primary_menu_fallback() {
	echo '<ul id="primary-menu" class="primary-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'jbclaw-theme' ) . '</a></li>';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 2,
			'number'   => 6,
		)
	);
	echo '</ul>';
}

/**
 * Accessible pagination helper.
 */
function jbclaw_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 2,
			'prev_text'          => '<span aria-hidden="true">&larr;</span> ' . esc_html__( 'Previous', 'jbclaw-theme' ),
			'next_text'          => esc_html__( 'Next', 'jbclaw-theme' ) . ' <span aria-hidden="true">&rarr;</span>',
			'screen_reader_text' => esc_html__( 'Posts navigation', 'jbclaw-theme' ),
			'aria_label'         => esc_html__( 'Posts', 'jbclaw-theme' ),
		)
	);
}

/**
 * Print accessible post meta (date, author, category).
 */
function jbclaw_entry_meta() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated sr-only" datetime="%3$s">%4$s</time>';
	}

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_attr( get_the_modified_date( DATE_W3C ) ),
		esc_html( get_the_modified_date() )
	);

	echo '<div class="entry-meta">';
	echo '<span class="posted-on">' . $time_string . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<span class="byline">' . esc_html__( 'by', 'jbclaw-theme' ) . ' <a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';

	$categories = get_the_category_list( ', ' );
	if ( $categories ) {
		echo '<span class="cat-links">' . $categories . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}
