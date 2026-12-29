<?php
/**
 * Single post template.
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
					<?php jbclaw_entry_meta(); ?>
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
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Post pages', 'jbclaw-theme' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php $tags = get_the_tag_list( '', ' ' ); ?>
				<?php if ( $tags ) : ?>
					<footer class="entry-footer">
						<div class="tag-links">
							<span class="sr-only"><?php esc_html_e( 'Tags:', 'jbclaw-theme' ); ?></span>
							<?php echo $tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</footer>
				<?php endif; ?>
			</article>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'jbclaw-theme' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'jbclaw-theme' ) . '</span> <span class="nav-title">%title</span>',
				)
			);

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
