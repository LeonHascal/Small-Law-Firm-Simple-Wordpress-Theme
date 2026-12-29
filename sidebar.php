<?php
/**
 * Optional sidebar template.
 *
 * @package JBCLaw_Theme
 */

if ( ! jbclaw_show_sidebar() ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'jbclaw-theme' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
