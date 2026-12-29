<?php
/**
 * Separate bottom bar below the footer with copyright notice, privacy policy, and terms of service.
 *
 * @package JBCLaw_Theme
 */

$copyright_raw = get_theme_mod( 'jbclaw_copyright_text', '© {year} {site}. All rights reserved.' );
$copyright     = str_replace(
	array( '{year}', '{site}' ),
	array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
	$copyright_raw
);

$privacy_label = get_theme_mod( 'jbclaw_privacy_label', __( 'Privacy Policy', 'jbclaw-theme' ) );
$privacy_url   = get_theme_mod( 'jbclaw_privacy_url', '' );
if ( empty( $privacy_url ) ) {
	$privacy_url = get_privacy_policy_url();
}
if ( empty( $privacy_url ) ) {
	$privacy_url = home_url( '/privacy-policy/' );
}

$terms_label = get_theme_mod( 'jbclaw_terms_label', __( 'Terms of Service', 'jbclaw-theme' ) );
$terms_url   = get_theme_mod( 'jbclaw_terms_url', '' );
if ( empty( $terms_url ) ) {
	$terms_url = home_url( '/terms-of-service/' );
}
?>
<div class="site-bottom-bar" role="contentinfo" aria-label="<?php esc_attr_e( 'Legal and Copyright', 'jbclaw-theme' ); ?>">
	<div class="container site-bottom-bar__inner">
		<p class="site-bottom-bar__copyright"><?php echo wp_kses_post( $copyright ); ?></p>

		<nav class="site-bottom-bar__links" aria-label="<?php esc_attr_e( 'Legal links', 'jbclaw-theme' ); ?>">
			<ul class="bottom-bar-menu">
				<?php if ( ! empty( $privacy_label ) && ! empty( $privacy_url ) ) : ?>
					<li>
						<a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $privacy_label ); ?></a>
					</li>
				<?php endif; ?>

				<?php if ( ! empty( $terms_label ) && ! empty( $terms_url ) ) : ?>
					<li>
						<a href="<?php echo esc_url( $terms_url ); ?>"><?php echo esc_html( $terms_label ); ?></a>
					</li>
				<?php endif; ?>

				<?php
				if ( has_nav_menu( 'legal' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'legal',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'depth'          => 1,
						)
					);
				}
				?>
			</ul>
		</nav>
	</div>
</div>
