<?php
/**
 * Theme footer template with 3 presets (simple, medium, four-column)
 * and a separate bottom bar (copyright, privacy policy, terms of service).
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_preset     = get_theme_mod( 'jbclaw_footer_preset', 'four-column' );
$brand_heading     = trim( (string) get_theme_mod( 'jbclaw_footer_brand_heading', '' ) );
$brand_heading     = '' !== $brand_heading ? $brand_heading : get_bloginfo( 'name' );
$brand_logo        = trim( (string) get_theme_mod( 'jbclaw_footer_brand_logo', '' ) );
$footer_tagline    = get_theme_mod( 'jbclaw_footer_tagline', '' );
$brand_extra       = get_theme_mod( 'jbclaw_footer_brand_extra', '' );
$brand_link_label  = trim( (string) get_theme_mod( 'jbclaw_footer_brand_link_label', '' ) );
$brand_link_url    = trim( (string) get_theme_mod( 'jbclaw_footer_brand_link_url', '' ) );
?>
	</main><!-- #primary -->

	<footer id="colophon" class="site-footer site-footer--<?php echo esc_attr( $footer_preset ); ?>" aria-label="<?php esc_attr_e( 'Site Footer', 'jbclaw-theme' ); ?>">
		<div class="container site-footer__inner">
			<?php if ( 'simple' === $footer_preset ) : ?>
				<div class="footer-simple">
					<?php if ( '' !== $brand_logo ) : ?>
						<img src="<?php echo esc_url( $brand_logo ); ?>" alt="<?php echo esc_attr( $brand_heading ); ?>" class="footer-brand__logo footer-brand__logo--center" />
					<?php endif; ?>
					<p class="footer-simple__title"><?php echo esc_html( $brand_heading ); ?></p>
					<?php if ( ! empty( $footer_tagline ) ) : ?>
						<div class="footer-simple__tagline"><?php echo wp_kses_post( wpautop( $footer_tagline ) ); ?></div>
					<?php elseif ( get_bloginfo( 'description' ) ) : ?>
						<p class="footer-simple__tagline"><?php bloginfo( 'description' ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $brand_extra ) ) : ?>
						<div class="footer-brand__extra"><?php echo wp_kses_post( wpautop( $brand_extra ) ); ?></div>
					<?php endif; ?>

					<?php if ( '' !== $brand_link_label && '' !== $brand_link_url ) : ?>
						<p class="footer-brand__link-wrap">
							<a class="footer-brand__link" href="<?php echo esc_url( $brand_link_url ); ?>"><?php echo esc_html( $brand_link_label ); ?></a>
						</p>
					<?php endif; ?>

					<?php if ( has_nav_menu( 'footer_col1' ) ) : ?>
						<nav class="footer-simple__nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'jbclaw-theme' ); ?>">
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer_col1',
									'menu_class'     => 'footer-inline-menu',
									'container'      => false,
									'depth'          => 1,
								)
							);
							?>
						</nav>
					<?php endif; ?>
				</div>

			<?php elseif ( 'medium' === $footer_preset ) : ?>
				<div class="footer-grid footer-grid--medium">
					<div class="footer-col footer-col--brand">
						<?php if ( '' !== $brand_logo ) : ?>
							<img src="<?php echo esc_url( $brand_logo ); ?>" alt="<?php echo esc_attr( $brand_heading ); ?>" class="footer-brand__logo" />
						<?php endif; ?>
						<h2 class="footer-widget-title"><?php echo esc_html( $brand_heading ); ?></h2>
						<?php if ( ! empty( $footer_tagline ) ) : ?>
							<div class="footer-brand__desc"><?php echo wp_kses_post( wpautop( $footer_tagline ) ); ?></div>
						<?php elseif ( get_bloginfo( 'description' ) ) : ?>
							<p><?php bloginfo( 'description' ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $brand_extra ) ) : ?>
							<div class="footer-brand__extra"><?php echo wp_kses_post( wpautop( $brand_extra ) ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $brand_link_label && '' !== $brand_link_url ) : ?>
							<p class="footer-brand__link-wrap">
								<a class="footer-brand__link" href="<?php echo esc_url( $brand_link_url ); ?>"><?php echo esc_html( $brand_link_label ); ?></a>
							</p>
						<?php endif; ?>
					</div>

					<div class="footer-col">
						<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
							<?php dynamic_sidebar( 'footer-1' ); ?>
						<?php elseif ( has_nav_menu( 'footer_col1' ) ) : ?>
							<h2 class="footer-widget-title"><?php esc_html_e( 'Quick Links', 'jbclaw-theme' ); ?></h2>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer_col1',
									'menu_class'     => 'footer-link-list',
									'container'      => false,
									'depth'          => 1,
								)
							);
							?>
						<?php endif; ?>
					</div>

					<div class="footer-col">
						<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
							<?php dynamic_sidebar( 'footer-2' ); ?>
						<?php else : ?>
							<h2 class="footer-widget-title"><?php esc_html_e( 'Connect', 'jbclaw-theme' ); ?></h2>
							<p>
								<?php
								$email = get_theme_mod( 'jbclaw_schema_email', '' );
								$phone = get_theme_mod( 'jbclaw_schema_phone', '' );
								if ( $email ) {
									echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a><br>';
								}
								if ( $phone ) {
									echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
								}
								if ( ! $email && ! $phone ) {
									esc_html_e( 'Add contact info in Customize → Footer & Bottom Bar or widgets in Footer Column 2.', 'jbclaw-theme' );
								}
								?>
							</p>
						<?php endif; ?>
					</div>
				</div>

			<?php else : ?>
				<div class="footer-grid footer-grid--four">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<div class="footer-col<?php echo 1 === $i ? ' footer-col--brand' : ''; ?>">
							<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
								<?php dynamic_sidebar( 'footer-' . $i ); ?>
							<?php elseif ( 1 === $i ) : ?>
								<?php if ( '' !== $brand_logo ) : ?>
									<img src="<?php echo esc_url( $brand_logo ); ?>" alt="<?php echo esc_attr( $brand_heading ); ?>" class="footer-brand__logo" />
								<?php endif; ?>
								<h2 class="footer-widget-title"><?php echo esc_html( $brand_heading ); ?></h2>
								<?php if ( ! empty( $footer_tagline ) ) : ?>
									<div class="footer-brand__desc"><?php echo wp_kses_post( wpautop( $footer_tagline ) ); ?></div>
								<?php elseif ( get_bloginfo( 'description' ) ) : ?>
									<p><?php bloginfo( 'description' ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $brand_extra ) ) : ?>
									<div class="footer-brand__extra"><?php echo wp_kses_post( wpautop( $brand_extra ) ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $brand_link_label && '' !== $brand_link_url ) : ?>
									<p class="footer-brand__link-wrap">
										<a class="footer-brand__link" href="<?php echo esc_url( $brand_link_url ); ?>"><?php echo esc_html( $brand_link_label ); ?></a>
									</p>
								<?php endif; ?>
							<?php elseif ( 2 === $i && has_nav_menu( 'footer_col1' ) ) : ?>
								<h2 class="footer-widget-title"><?php esc_html_e( 'Navigation', 'jbclaw-theme' ); ?></h2>
								<?php
								wp_nav_menu(
									array(
										'theme_location' => 'footer_col1',
										'menu_class'     => 'footer-link-list',
										'container'      => false,
										'depth'          => 1,
									)
								);
								?>
							<?php else : ?>
								<h2 class="footer-widget-title">
									<?php
									/* translators: %d: column number */
									printf( esc_html__( 'Column %d', 'jbclaw-theme' ), (int) $i );
									?>
								</h2>
								<p class="footer-placeholder">
									<?php
									/* translators: %d: column number */
									printf( esc_html__( 'Add widgets in Appearance → Widgets → Footer Column %d.', 'jbclaw-theme' ), (int) $i );
									?>
								</p>
							<?php endif; ?>
						</div>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/footer-bottom-bar' ); ?>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
