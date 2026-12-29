<?php
/**
 * JSON-LD Structured Data for Google Search.
 *
 * Outputs WebSite (with SearchAction), Organization/LegalService,
 * BreadcrumbList, Article/BlogPosting, and WebPage schemas.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output structured data JSON-LD graph in <head>.
 */
function jbclaw_output_structured_data() {
	$site_url    = home_url( '/' );
	$site_name   = get_bloginfo( 'name' );
	$description = get_bloginfo( 'description' );
	$schema_type = get_theme_mod( 'jbclaw_schema_type', 'Organization' );
	$graph       = array();

	// 1. Organization / LegalService / LocalBusiness.
	$org = array(
		'@type' => $schema_type,
		'@id'   => trailingslashit( $site_url ) . '#organization',
		'name'  => $site_name,
		'url'   => $site_url,
	);

	if ( ! empty( $description ) ) {
		$org['description'] = $description;
	}

	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$logo_src = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( ! empty( $logo_src[0] ) ) {
			$org['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo_src[0],
				'width'  => (int) $logo_src[1],
				'height' => (int) $logo_src[2],
			);
		}
	}

	$phone = trim( (string) get_theme_mod( 'jbclaw_schema_phone', '' ) );
	if ( '' !== $phone ) {
		$org['telephone'] = $phone;
	}

	$email = trim( (string) get_theme_mod( 'jbclaw_schema_email', '' ) );
	if ( '' !== $email ) {
		$org['email'] = $email;
	}

	$graph[] = $org;

	// 2. WebSite with SearchAction.
	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => trailingslashit( $site_url ) . '#website',
		'url'             => $site_url,
		'name'            => $site_name,
		'description'     => $description,
		'publisher'       => array( '@id' => $org['@id'] ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => add_query_arg( 's', '{search_term_string}', $site_url ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	// 3. WebPage / Article on singular views.
	if ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$permalink = get_permalink( $post_id );
		$title     = get_the_title( $post_id );
		$excerpt   = wp_strip_all_tags( get_the_excerpt( $post_id ) );
		$thumb_url = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';

		$webpage = array(
			'@type'         => 'WebPage',
			'@id'           => $permalink . '#webpage',
			'url'           => $permalink,
			'name'          => $title,
			'isPartOf'      => array( '@id' => trailingslashit( $site_url ) . '#website' ),
			'datePublished' => get_the_date( DATE_W3C, $post_id ),
			'dateModified'  => get_the_modified_date( DATE_W3C, $post_id ),
			'inLanguage'    => get_bloginfo( 'language' ),
		);
		if ( ! empty( $excerpt ) ) {
			$webpage['description'] = $excerpt;
		}
		if ( ! empty( $thumb_url ) ) {
			$webpage['primaryImageOfPage'] = array(
				'@type' => 'ImageObject',
				'url'   => $thumb_url,
			);
		}
		$graph[] = $webpage;

		if ( is_singular( 'post' ) ) {
			$author_id = (int) get_post_field( 'post_author', $post_id );
			$article   = array(
				'@type'            => 'BlogPosting',
				'@id'              => $permalink . '#article',
				'headline'         => $title,
				'mainEntityOfPage' => array( '@id' => $webpage['@id'] ),
				'datePublished'    => get_the_date( DATE_W3C, $post_id ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $author_id ),
				),
				'publisher'        => array( '@id' => $org['@id'] ),
				'inLanguage'       => get_bloginfo( 'language' ),
			);
			if ( ! empty( $excerpt ) ) {
				$article['description'] = $excerpt;
			}
			if ( ! empty( $thumb_url ) ) {
				$article['image'] = $thumb_url;
			}
			$graph[] = $article;
		}
	}

	// 4. BreadcrumbList when breadcrumbs are active.
	if ( jbclaw_should_show_breadcrumbs() ) {
		$items = jbclaw_get_breadcrumb_items();
		if ( count( $items ) >= 2 ) {
			$list_items = array();
			foreach ( $items as $idx => $item ) {
				$entry = array(
					'@type'    => 'ListItem',
					'position' => $idx + 1,
					'name'     => $item['name'],
				);
				if ( ! empty( $item['url'] ) ) {
					$entry['item'] = $item['url'];
				}
				$list_items[] = $entry;
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => home_url( add_query_arg( null, null ) ) . '#breadcrumb',
				'itemListElement' => $list_items,
			);
		}
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'jbclaw_output_structured_data', 20 );
