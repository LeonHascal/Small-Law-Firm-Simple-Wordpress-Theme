<?php
/**
 * Page template. Supports Static HTML/CSS Mode and standard WordPress content.
 *
 * @package JBCLaw_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();
	if ( jbclaw_maybe_render_static_page( get_the_ID() ) ) {
		continue;
	}
	?>
	<div class="container content-layout">
		<div class="content-primary">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-single' ); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'jbclaw-theme' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>

		<?php get_sidebar(); ?>
	</div>
	<?php
endwhile;

get_footer();
