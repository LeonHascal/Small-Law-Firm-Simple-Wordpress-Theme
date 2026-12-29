<?php
/**
 * Archive / index post card template part.
 *
 * @package JBCLaw_Theme
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card__body">
		<header class="entry-header">
			<?php
			the_title(
				'<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">',
				'</a></h2>'
			);
			if ( 'post' === get_post_type() ) {
				jbclaw_entry_meta();
			}
			?>
		</header>

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>

		<a class="post-card__readmore" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read more', 'jbclaw-theme' ); ?>
			<span class="sr-only"> <?php the_title(); ?></span>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
