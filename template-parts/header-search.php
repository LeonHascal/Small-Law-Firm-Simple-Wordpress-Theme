<?php
/**
 * Header live search drawer partial.
 *
 * @package JBCLaw_Theme
 */
?>
<div id="header-live-search" class="header-search-panel js-search-panel" hidden>
	<div class="container">
		<form role="search" method="get" class="live-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="header-search-input" class="sr-only">
				<?php esc_html_e( 'Search this site', 'jbclaw-theme' ); ?>
			</label>
			<div class="live-search-form__row">
				<input
					type="search"
					id="header-search-input"
					class="live-search-input js-live-search-input"
					name="s"
					placeholder="<?php esc_attr_e( 'Search pages, articles, and topics…', 'jbclaw-theme' ); ?>"
					value="<?php echo get_search_query(); ?>"
					autocomplete="off"
					aria-autocomplete="list"
					aria-controls="header-search-results"
				/>
				<button type="submit" class="btn btn--primary">
					<?php esc_html_e( 'Search', 'jbclaw-theme' ); ?>
				</button>
				<button type="button" class="btn btn--ghost js-search-close" aria-label="<?php esc_attr_e( 'Close search', 'jbclaw-theme' ); ?>">
					<?php esc_html_e( 'Close', 'jbclaw-theme' ); ?>
				</button>
			</div>
			<div id="header-search-results" class="live-search-results js-live-search-results" role="region" aria-live="polite" hidden></div>
		</form>
	</div>
</div>
