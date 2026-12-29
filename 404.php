<?php
/**
 * Custom 404 Error Page Template.
 *
 * @package JBCLaw_Theme
 */

get_header();
?>
<div class="container error-404">
	<div class="error-404__card">
		<p class="error-404__code" aria-hidden="true">404</p>
		<h1 class="error-404__title"><?php esc_html_e( 'Page Not Found', 'jbclaw-theme' ); ?></h1>
		<p class="error-404__message">
			<?php esc_html_e( 'Sorry, the page you are looking for could not be found. It may have been moved, renamed, or no longer exists. Try searching below or return to the homepage.', 'jbclaw-theme' ); ?>
		</p>

		<div class="error-404__search">
			<form role="search" method="get" class="live-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="error-404-search-input" class="sr-only">
					<?php esc_html_e( 'Search this website', 'jbclaw-theme' ); ?>
				</label>
				<div class="live-search-form__row">
					<input
						type="search"
						id="error-404-search-input"
						class="live-search-input js-live-search-input"
						placeholder="<?php esc_attr_e( 'Search pages and articles…', 'jbclaw-theme' ); ?>"
						value="<?php echo get_search_query(); ?>"
						name="s"
						autocomplete="off"
						aria-autocomplete="list"
						aria-controls="error-404-search-results"
					/>
					<button type="submit" class="btn btn--primary">
						<?php esc_html_e( 'Search', 'jbclaw-theme' ); ?>
					</button>
				</div>
				<div id="error-404-search-results" class="live-search-results js-live-search-results" role="region" aria-live="polite" hidden></div>
			</form>
		</div>

		<div class="error-404__actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
				<?php esc_html_e( 'Back to Home', 'jbclaw-theme' ); ?>
			</a>
		</div>

		<?php
		$recent_posts = wp_get_recent_posts(
			array(
				'numberposts' => 4,
				'post_status' => 'publish',
			)
		);
		if ( ! empty( $recent_posts ) ) :
			?>
			<div class="error-404__links">
				<h2><?php esc_html_e( 'Recent Posts', 'jbclaw-theme' ); ?></h2>
				<ul>
					<?php foreach ( $recent_posts as $recent ) : ?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $recent['ID'] ) ); ?>">
								<?php echo esc_html( $recent['post_title'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
