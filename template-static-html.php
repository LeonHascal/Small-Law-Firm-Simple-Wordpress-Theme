<?php
/**
 * Template Name: Static HTML/CSS Page
 * Template Post Type: page, post
 *
 * Renders pasted HTML & CSS inside the theme's header and footer.
 *
 * @package JBCLaw_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! jbclaw_maybe_render_static_page( get_the_ID() ) ) {
		echo '<div class="container jbclaw-static-content">';
		the_content();
		echo '</div>';
	}
endwhile;

get_footer();
