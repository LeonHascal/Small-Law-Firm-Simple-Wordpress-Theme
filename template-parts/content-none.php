<?php
/**
 * Empty state template part.
 *
 * @package JBCLaw_Theme
 */
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'jbclaw-theme' ); ?></h1>
	</header>

	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, no results matched your search terms. Please try again with different keywords.', 'jbclaw-theme' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'It seems we cannot find what you are looking for. Try searching below.', 'jbclaw-theme' ); ?></p>
		<?php endif; ?>

		<?php get_search_form(); ?>
	</div>
</section>
