<?php
/**
 * Per-page Static HTML/CSS Mode & Breadcrumb Override meta box.
 *
 * Allows pasting raw HTML and CSS so the main body area of any page or post
 * acts as a completely static website inside the theme's header and footer.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta box on pages and posts.
 */
function jbclaw_register_static_mode_meta_box() {
	$screens = apply_filters( 'jbclaw_static_mode_post_types', array( 'page', 'post' ) );
	foreach ( $screens as $screen ) {
		add_meta_box(
			'jbclaw_static_page_mode',
			__( 'Static HTML/CSS Body Mode & Page Options', 'jbclaw-theme' ),
			'jbclaw_render_static_mode_meta_box',
			$screen,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'jbclaw_register_static_mode_meta_box' );

/**
 * Retrieve static page mode data for a post ID.
 *
 * @param int $post_id Post ID.
 * @return array{enabled:bool,full_width:bool,hide_breadcrumbs:bool,html:string,css:string}
 */
function jbclaw_get_static_page_data( $post_id ) {
	$post_id = absint( $post_id );
	if ( ! $post_id ) {
		return array(
			'enabled'          => false,
			'full_width'       => false,
			'hide_breadcrumbs' => false,
			'html'             => '',
			'css'              => '',
		);
	}

	return array(
		'enabled'          => '1' === get_post_meta( $post_id, '_jbclaw_static_mode_enabled', true ),
		'full_width'       => '1' === get_post_meta( $post_id, '_jbclaw_static_full_width', true ),
		'hide_breadcrumbs' => '1' === get_post_meta( $post_id, '_jbclaw_hide_breadcrumbs', true ),
		'html'             => (string) get_post_meta( $post_id, '_jbclaw_static_html', true ),
		'css'              => (string) get_post_meta( $post_id, '_jbclaw_static_css', true ),
	);
}

/**
 * Render meta box UI.
 *
 * @param WP_Post $post Current post object.
 */
function jbclaw_render_static_mode_meta_box( $post ) {
	wp_nonce_field( 'jbclaw_static_mode_save', 'jbclaw_static_mode_nonce' );
	$data = jbclaw_get_static_page_data( $post->ID );
	$sidebar_mode = get_post_meta( $post->ID, '_jbclaw_sidebar_mode', true );
	if ( ! in_array( $sidebar_mode, array( 'default', 'show', 'hide' ), true ) ) {
		$sidebar_mode = 'default';
	}
	?>
	<div class="jbclaw-meta-box">
		<p>
			<label for="jbclaw_sidebar_mode"><strong><?php esc_html_e( 'Sidebar Visibility', 'jbclaw-theme' ); ?></strong></label><br />
			<select id="jbclaw_sidebar_mode" name="jbclaw_sidebar_mode">
				<option value="default" <?php selected( $sidebar_mode, 'default' ); ?>><?php esc_html_e( 'Use Theme Customizer Default', 'jbclaw-theme' ); ?></option>
				<option value="hide" <?php selected( $sidebar_mode, 'hide' ); ?>><?php esc_html_e( 'Hide Sidebar on This Page/Post', 'jbclaw-theme' ); ?></option>
				<option value="show" <?php selected( $sidebar_mode, 'show' ); ?>><?php esc_html_e( 'Show Sidebar on This Page/Post (requires widgets)', 'jbclaw-theme' ); ?></option>
			</select>
		</p>

		<hr />

		<p>
			<label for="jbclaw_static_mode_enabled">
				<input type="checkbox" id="jbclaw_static_mode_enabled" name="jbclaw_static_mode_enabled" value="1" <?php checked( $data['enabled'] ); ?> />
				<strong><?php esc_html_e( 'Enable Static HTML/CSS Mode for this page', 'jbclaw-theme' ); ?></strong>
			</label><br />
			<span class="description">
				<?php esc_html_e( 'When enabled, the pasted HTML and CSS below replace the normal main body area while keeping the theme header and footer intact. Breadcrumbs are automatically hidden in Static Mode.', 'jbclaw-theme' ); ?>
			</span>
		</p>

		<p>
			<label for="jbclaw_static_full_width">
				<input type="checkbox" id="jbclaw_static_full_width" name="jbclaw_static_full_width" value="1" <?php checked( $data['full_width'] ); ?> />
				<?php esc_html_e( 'Edge-to-edge full width (remove container padding in Static Mode)', 'jbclaw-theme' ); ?>
			</label>
		</p>

		<p>
			<label for="jbclaw_hide_breadcrumbs">
				<input type="checkbox" id="jbclaw_hide_breadcrumbs" name="jbclaw_hide_breadcrumbs" value="1" <?php checked( $data['hide_breadcrumbs'] ); ?> />
				<?php esc_html_e( 'Hide breadcrumbs on this page (when using standard WordPress editor mode)', 'jbclaw-theme' ); ?>
			</label>
		</p>

		<p>
			<label for="jbclaw_static_html"><strong><?php esc_html_e( 'Static Page HTML', 'jbclaw-theme' ); ?></strong></label><br />
			<textarea
				id="jbclaw_static_html"
				name="jbclaw_static_html"
				rows="12"
				style="width:100%;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:13px;"
				placeholder="<section class=&quot;hero&quot;><h1>Your Static Page</h1><p>Full custom HTML goes here.</p></section>"
			><?php echo esc_textarea( $data['html'] ); ?></textarea>
		</p>

		<p>
			<label for="jbclaw_static_css"><strong><?php esc_html_e( 'Static Page CSS', 'jbclaw-theme' ); ?></strong></label><br />
			<textarea
				id="jbclaw_static_css"
				name="jbclaw_static_css"
				rows="10"
				style="width:100%;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:13px;"
				placeholder=".hero { padding: 4rem 2rem; text-align: center; }"
			><?php echo esc_textarea( $data['css'] ); ?></textarea>
			<span class="description">
				<?php esc_html_e( 'Tip: CSS variables like var(--c-bg), var(--c-text), var(--c-primary), and var(--font-heading) work inside Static Mode so your custom HTML adapts to light/dark palettes automatically.', 'jbclaw-theme' ); ?>
			</span>
		</p>
	</div>
	<?php
}

/**
 * Save meta box values safely.
 *
 * @param int $post_id Post ID.
 */
function jbclaw_save_static_mode_meta_box( $post_id ) {
	if ( ! isset( $_POST['jbclaw_static_mode_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jbclaw_static_mode_nonce'] ) ), 'jbclaw_static_mode_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$enabled          = isset( $_POST['jbclaw_static_mode_enabled'] ) ? '1' : '0';
	$full_width       = isset( $_POST['jbclaw_static_full_width'] ) ? '1' : '0';
	$hide_breadcrumbs = isset( $_POST['jbclaw_hide_breadcrumbs'] ) ? '1' : '0';

	update_post_meta( $post_id, '_jbclaw_static_mode_enabled', $enabled );
	update_post_meta( $post_id, '_jbclaw_static_full_width', $full_width );
	update_post_meta( $post_id, '_jbclaw_hide_breadcrumbs', $hide_breadcrumbs );

	if ( isset( $_POST['jbclaw_sidebar_mode'] ) ) {
		$sidebar_mode = sanitize_key( wp_unslash( $_POST['jbclaw_sidebar_mode'] ) );
		if ( in_array( $sidebar_mode, array( 'default', 'show', 'hide' ), true ) ) {
			update_post_meta( $post_id, '_jbclaw_sidebar_mode', $sidebar_mode );
		}
	}

	if ( isset( $_POST['jbclaw_static_html'] ) ) {
		$raw_html = wp_unslash( $_POST['jbclaw_static_html'] );
		$html     = current_user_can( 'unfiltered_html' ) ? $raw_html : wp_kses_post( $raw_html );
		update_post_meta( $post_id, '_jbclaw_static_html', $html );
	}

	if ( isset( $_POST['jbclaw_static_css'] ) ) {
		$raw_css = wp_unslash( $_POST['jbclaw_static_css'] );
		$css     = wp_strip_all_tags( $raw_css );
		update_post_meta( $post_id, '_jbclaw_static_css', $css );
	}
}
add_action( 'save_post', 'jbclaw_save_static_mode_meta_box' );

/**
 * Render the static HTML container when Static Mode is enabled.
 *
 * @param int $post_id Post ID.
 * @return bool True if static HTML was rendered, false otherwise.
 */
function jbclaw_maybe_render_static_page( $post_id ) {
	$data = jbclaw_get_static_page_data( $post_id );
	if ( ! $data['enabled'] ) {
		return false;
	}

	$wrap_class = $data['full_width'] ? 'jbclaw-static-content jbclaw-static-content--full' : 'jbclaw-static-content container';
	echo '<div class="' . esc_attr( $wrap_class ) . '">';
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Intentionally outputs raw HTML pasted by authorized admin (checked with unfiltered_html on save).
	echo $data['html'];
	echo '</div>';
	return true;
}
