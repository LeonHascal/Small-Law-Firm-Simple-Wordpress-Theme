<?php
/**
 * Accessible Breadcrumbs generator (HTML + JSON-LD data provider).
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether breadcrumbs should display on the current view.
 *
 * @return bool
 */
function jbclaw_should_show_breadcrumbs() {
	if ( ! get_theme_mod( 'jbclaw_show_breadcrumbs', true ) ) {
		return false;
	}

	if ( is_front_page() || is_home() ) {
		return false;
	}

	if ( is_singular() ) {
		$data = jbclaw_get_static_page_data( get_queried_object_id() );
		if ( $data['enabled'] || $data['hide_breadcrumbs'] ) {
			return false;
		}
	}

	return true;
}

/**
 * Build breadcrumb items array.
 *
 * @return array<int,array{name:string,url:string}>
 */
function jbclaw_get_breadcrumb_items() {
	$items   = array();
	$items[] = array(
		'name' => __( 'Home', 'jbclaw-theme' ),
		'url'  => home_url( '/' ),
	);

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$primary_cat = $categories[0];
			$ancestors   = array_reverse( get_ancestors( $primary_cat->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'name' => $ancestor->name,
						'url'  => get_term_link( $ancestor ),
					);
				}
			}
			$items[] = array(
				'name' => $primary_cat->name,
				'url'  => get_term_link( $primary_cat ),
			);
		}
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_page() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'name' => get_the_title( $ancestor_id ),
				'url'  => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'name' => get_the_title( $post_id ),
			'url'  => get_permalink( $post_id ),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			if ( is_taxonomy_hierarchical( $term->taxonomy ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$items[] = array(
							'name' => $ancestor->name,
							'url'  => get_term_link( $ancestor ),
						);
					}
				}
			}
			$items[] = array(
				'name' => single_term_title( '', false ),
				'url'  => get_term_link( $term ),
			);
		}
	} elseif ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query */
			'name' => sprintf( __( 'Search results for "%s"', 'jbclaw-theme' ), get_search_query() ),
			'url'  => get_search_link(),
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'name' => __( 'Page Not Found', 'jbclaw-theme' ),
			'url'  => '',
		);
	} elseif ( is_author() ) {
		$items[] = array(
			'name' => get_the_author(),
			'url'  => get_author_posts_url( get_queried_object_id() ),
		);
	} elseif ( is_date() ) {
		$items[] = array(
			'name' => get_the_archive_title(),
			'url'  => '',
		);
	} elseif ( is_post_type_archive() ) {
		$items[] = array(
			'name' => post_type_archive_title( '', false ),
			'url'  => get_post_type_archive_link( get_post_type() ),
		);
	} elseif ( is_singular() ) {
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	}

	return $items;
}

/**
 * Render accessible HTML breadcrumb navigation.
 */
function jbclaw_render_breadcrumbs() {
	if ( ! jbclaw_should_show_breadcrumbs() ) {
		return;
	}

	$items = jbclaw_get_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}

	$total = count( $items );
	?>
	<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'jbclaw-theme' ); ?>">
		<div class="container">
			<ol class="breadcrumbs__list">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php $is_last = ( $index === $total - 1 ); ?>
					<li class="breadcrumbs__item<?php echo $is_last ? ' breadcrumbs__item--current' : ''; ?>">
						<?php if ( $is_last || empty( $item['url'] ) ) : ?>
							<span aria-current="page"><?php echo esc_html( $item['name'] ); ?></span>
						<?php else : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['name'] ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</nav>
	<?php
}
