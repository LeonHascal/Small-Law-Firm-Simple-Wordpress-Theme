<?php
/**
 * Live search AJAX endpoint (works alongside REST API regardless of permalink settings).
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle live search requests.
 */
function jbclaw_ajax_live_search() {
	check_ajax_referer( 'jbclaw_live_search_nonce', 'nonce' );

	$query_text = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	if ( strlen( $query_text ) < 2 ) {
		wp_send_json_success(
			array(
				'results' => array(),
				'total'   => 0,
				'moreUrl' => '',
			)
		);
	}

	$search = new WP_Query(
		array(
			's'                   => $query_text,
			'post_status'         => 'publish',
			'posts_per_page'      => 8,
			'ignore_sticky_posts' => true,
		)
	);

	$results = array();
	if ( $search->have_posts() ) {
		while ( $search->have_posts() ) {
			$search->the_post();
			$type_obj  = get_post_type_object( get_post_type() );
			$results[] = array(
				'id'      => get_the_ID(),
				'title'   => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
				'url'     => get_permalink(),
				'type'    => $type_obj ? $type_obj->labels->singular_name : get_post_type(),
				'excerpt' => wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 18, '…' ),
				'date'    => get_the_date(),
			);
		}
		wp_reset_postdata();
	}

	wp_send_json_success(
		array(
			'results' => $results,
			'total'   => (int) $search->found_posts,
			'moreUrl' => esc_url_raw( add_query_arg( 's', rawurlencode( $query_text ), home_url( '/' ) ) ),
		)
	);
}
add_action( 'wp_ajax_jbclaw_live_search', 'jbclaw_ajax_live_search' );
add_action( 'wp_ajax_nopriv_jbclaw_live_search', 'jbclaw_ajax_live_search' );
