<?php
/**
 * Front page template. Supports Static HTML/CSS mode if enabled on the front page.
 *
 * @package JBCLaw_Theme
 */

get_header();

if ( have_posts() && ! is_home() ) :
	while ( have_posts() ) :
		the_post();
		if ( ! jbclaw_maybe_render_static_page( get_the_ID() ) ) :
			?>
			<div class="container content-layout content-layout--single">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-single' ); ?>>
					<div class="entry-content">
						<?php the_content(); ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'jbclaw-theme' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article>
			</div>
			<?php
		endif;
	endwhile;
else :
	?>
	<div class="container content-layout">
		<div class="content-primary">
			<?php if ( have_posts() ) : ?>
				<div class="post-list">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
					?>
				</div>
				<?php jbclaw_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content-none' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
	<?php
endif;

get_footer();
