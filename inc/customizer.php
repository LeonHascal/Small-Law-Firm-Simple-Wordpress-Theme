<?php
/**
 * WordPress Customizer registration.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Input value.
 * @return bool
 */
function jbclaw_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}

/**
 * Sanitize select option against allowed choices.
 *
 * @param string               $input   Input value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function jbclaw_sanitize_select( $input, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	if ( $control && isset( $control->choices[ $input ] ) ) {
		return $input;
	}
	return $setting->default;
}

/**
 * Sanitize CSS text gently while preventing script tags.
 *
 * @param string $css Raw CSS.
 * @return string
 */
function jbclaw_sanitize_css_input( $css ) {
	return wp_strip_all_tags( (string) $css );
}

/**
 * Register theme Customizer panels, sections, and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function jbclaw_customize_register( $wp_customize ) {
	// Main Theme Options panel.
	$wp_customize->add_panel(
		'jbclaw_theme_panel',
		array(
			'title'       => __( 'JBCLaw Theme Options', 'jbclaw-theme' ),
			'description' => __( 'Configure color palettes, dark/light toggle, Google Fonts, header, footer, breadcrumbs, SEO structured data, and custom CSS.', 'jbclaw-theme' ),
			'priority'    => 25,
		)
	);

	/* -------------------------------------------------------------------------
	 * 1. Colors & Dark/Light Mode
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_colors_section',
		array(
			'title'    => __( 'Color Palettes & Dark Mode', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 10,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_default_color_mode',
		array(
			'default'           => 'light',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_default_color_mode',
		array(
			'label'   => __( 'Default Theme Mode', 'jbclaw-theme' ),
			'section' => 'jbclaw_colors_section',
			'type'    => 'select',
			'choices' => array(
				'light'  => __( 'Light', 'jbclaw-theme' ),
				'dark'   => __( 'Dark', 'jbclaw-theme' ),
				'system' => __( 'Match Visitor System Preference', 'jbclaw-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_show_theme_toggle',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_show_theme_toggle',
		array(
			'label'   => __( 'Show Light/Dark Toggle Button in Header', 'jbclaw-theme' ),
			'section' => 'jbclaw_colors_section',
			'type'    => 'checkbox',
		)
	);

	// Light palette choices.
	$light_choices = array();
	foreach ( jbclaw_get_light_palettes() as $key => $palette ) {
		$light_choices[ $key ] = $palette['label'];
	}
	$wp_customize->add_setting(
		'jbclaw_light_palette',
		array(
			'default'           => 'navy-gold',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_light_palette',
		array(
			'label'   => __( 'Light Color Palette Preset', 'jbclaw-theme' ),
			'section' => 'jbclaw_colors_section',
			'type'    => 'select',
			'choices' => $light_choices,
		)
	);

	// Dark palette choices.
	$dark_choices = array();
	foreach ( jbclaw_get_dark_palettes() as $key => $palette ) {
		$dark_choices[ $key ] = $palette['label'];
	}
	$wp_customize->add_setting(
		'jbclaw_dark_palette',
		array(
			'default'           => 'midnight-charcoal',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_dark_palette',
		array(
			'label'   => __( 'Dark Color Palette Preset', 'jbclaw-theme' ),
			'section' => 'jbclaw_colors_section',
			'type'    => 'select',
			'choices' => $dark_choices,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_enable_custom_overrides',
		array(
			'default'           => false,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_enable_custom_overrides',
		array(
			'label'       => __( 'Apply Custom Color Overrides to Active Presets', 'jbclaw-theme' ),
			'description' => __( 'Check this (or select "Custom" palette above) to override individual colors below.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_colors_section',
			'type'        => 'checkbox',
		)
	);

	$color_labels = array(
		'bg'         => __( 'Background', 'jbclaw-theme' ),
		'surface'    => __( 'Card / Surface', 'jbclaw-theme' ),
		'text'       => __( 'Body Text', 'jbclaw-theme' ),
		'muted'      => __( 'Muted Text', 'jbclaw-theme' ),
		'primary'    => __( 'Primary / Links', 'jbclaw-theme' ),
		'primary_fg' => __( 'Primary Button Text', 'jbclaw-theme' ),
		'accent'     => __( 'Accent', 'jbclaw-theme' ),
		'border'     => __( 'Border', 'jbclaw-theme' ),
		'header_bg'  => __( 'Header Background', 'jbclaw-theme' ),
		'header_fg'  => __( 'Header Text', 'jbclaw-theme' ),
		'footer_bg'  => __( 'Footer Background', 'jbclaw-theme' ),
		'footer_fg'  => __( 'Footer Text', 'jbclaw-theme' ),
		'bar_bg'     => __( 'Bottom Bar Background', 'jbclaw-theme' ),
		'bar_fg'     => __( 'Bottom Bar Text', 'jbclaw-theme' ),
	);

	foreach ( $color_labels as $token => $label ) {
		$light_id = 'jbclaw_light_color_' . $token;
		$wp_customize->add_setting(
			$light_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$light_id,
				array(
					/* translators: %s: color token label */
					'label'   => sprintf( __( 'Light: %s', 'jbclaw-theme' ), $label ),
					'section' => 'jbclaw_colors_section',
				)
			)
		);
	}

	foreach ( $color_labels as $token => $label ) {
		$dark_id = 'jbclaw_dark_color_' . $token;
		$wp_customize->add_setting(
			$dark_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$dark_id,
				array(
					/* translators: %s: color token label */
					'label'   => sprintf( __( 'Dark: %s', 'jbclaw-theme' ), $label ),
					'section' => 'jbclaw_colors_section',
				)
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * 2. Typography & Google Fonts
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_typography_section',
		array(
			'title'    => __( 'Typography & Google Fonts', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 20,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_enable_google_fonts',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_enable_google_fonts',
		array(
			'label'   => __( 'Enable Google Fonts', 'jbclaw-theme' ),
			'section' => 'jbclaw_typography_section',
			'type'    => 'checkbox',
		)
	);

	$font_choices = array();
	foreach ( jbclaw_get_font_pairings() as $key => $pairing ) {
		$font_choices[ $key ] = $pairing['label'];
	}
	$wp_customize->add_setting(
		'jbclaw_font_pairing',
		array(
			'default'           => 'classic-legal',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_font_pairing',
		array(
			'label'   => __( 'Font Pairing Preset', 'jbclaw-theme' ),
			'section' => 'jbclaw_typography_section',
			'type'    => 'select',
			'choices' => $font_choices,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_custom_heading_font',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_custom_heading_font',
		array(
			'label'       => __( 'Custom Heading Google Font', 'jbclaw-theme' ),
			'description' => __( 'Used when "Custom Google Fonts" is selected (e.g., Libre Baskerville).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_typography_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_custom_body_font',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_custom_body_font',
		array(
			'label'       => __( 'Custom Body Google Font', 'jbclaw-theme' ),
			'description' => __( 'Used when "Custom Google Fonts" is selected (e.g., Work Sans).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_typography_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_base_font_size',
		array(
			'default'           => 16,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'jbclaw_base_font_size',
		array(
			'label'       => __( 'Base Font Size (px)', 'jbclaw-theme' ),
			'section'     => 'jbclaw_typography_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 14,
				'max'  => 22,
				'step' => 1,
			),
		)
	);

	/* -------------------------------------------------------------------------
	 * 3. Header & Navigation
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_header_section',
		array(
			'title'    => __( 'Header & Navigation', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_size',
		array(
			'default'           => 'small',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_size',
		array(
			'label'   => __( 'Header Style', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'select',
			'choices' => array(
				'small' => __( 'Compact / Small Header', 'jbclaw-theme' ),
				'large' => __( 'Full Large Header (with optional background image)', 'jbclaw-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_sticky',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_sticky',
		array(
			'label'       => __( 'Sticky Header', 'jbclaw-theme' ),
			'description' => __( 'Keeps the compact header bar pinned to the top while scrolling.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_header_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_show_header_search',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_show_header_search',
		array(
			'label'   => __( 'Show Live Search in Header', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_container_width',
		array(
			'default'           => 1200,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'jbclaw_container_width',
		array(
			'label'       => __( 'Max Content Width (px)', 'jbclaw-theme' ),
			'section'     => 'jbclaw_header_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 960,
				'max'  => 1680,
				'step' => 20,
			),
		)
	);

	// Header Call to Action Button.
	$wp_customize->add_setting(
		'jbclaw_header_cta_enable',
		array(
			'default'           => false,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_cta_enable',
		array(
			'label'   => __( 'Show Call to Action Button in Header', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_cta_label',
		array(
			'default'           => __( 'Contact Us', 'jbclaw-theme' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_cta_label',
		array(
			'label'   => __( 'CTA Button Text', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_cta_url',
		array(
			'label'   => __( 'CTA Button URL', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_cta_style',
		array(
			'default'           => 'accent',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_cta_style',
		array(
			'label'   => __( 'CTA Button Style', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'select',
			'choices' => array(
				'primary' => __( 'Primary Color', 'jbclaw-theme' ),
				'accent'  => __( 'Accent Color', 'jbclaw-theme' ),
				'outline' => __( 'Outline', 'jbclaw-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_header_cta_new_tab',
		array(
			'default'           => false,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_header_cta_new_tab',
		array(
			'label'   => __( 'Open CTA Link in New Tab', 'jbclaw-theme' ),
			'section' => 'jbclaw_header_section',
			'type'    => 'checkbox',
		)
	);

	/* -------------------------------------------------------------------------
	 * 4. Footer & Bottom Bar
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_footer_section',
		array(
			'title'    => __( 'Footer & Bottom Bar', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 40,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_preset',
		array(
			'default'           => 'four-column',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_preset',
		array(
			'label'   => __( 'Footer Layout Preset', 'jbclaw-theme' ),
			'section' => 'jbclaw_footer_section',
			'type'    => 'select',
			'choices' => array(
				'simple'      => __( 'Simple Centered Footer', 'jbclaw-theme' ),
				'medium'      => __( 'Medium Footer (Brand + 2 Columns)', 'jbclaw-theme' ),
				'four-column' => __( 'Large Four-Column Footer', 'jbclaw-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_brand_heading',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_brand_heading',
		array(
			'label'       => __( 'Brand Column Heading', 'jbclaw-theme' ),
			'description' => __( 'Leave blank to use your Site Title.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_brand_logo',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'jbclaw_footer_brand_logo',
			array(
				'label'       => __( 'Brand Column Logo (optional)', 'jbclaw-theme' ),
				'description' => __( 'Displayed above the Brand column heading/description.', 'jbclaw-theme' ),
				'section'     => 'jbclaw_footer_section',
			)
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_tagline',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_tagline',
		array(
			'label'       => __( 'Brand Column Description / Content', 'jbclaw-theme' ),
			'description' => __( 'Editable Brand column text (supports basic HTML like links and line breaks). Shown in Simple, Medium, and Column 1 of the Four-Column footer.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_brand_extra',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_brand_extra',
		array(
			'label'       => __( 'Brand Column Extra Info (Address / Hours / HTML)', 'jbclaw-theme' ),
			'description' => __( 'Optional secondary block displayed beneath the brand description.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_brand_link_label',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_brand_link_label',
		array(
			'label'   => __( 'Brand Column Link Label (optional)', 'jbclaw-theme' ),
			'section' => 'jbclaw_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_footer_brand_link_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'jbclaw_footer_brand_link_url',
		array(
			'label'   => __( 'Brand Column Link URL (optional)', 'jbclaw-theme' ),
			'section' => 'jbclaw_footer_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_copyright_text',
		array(
			'default'           => '© {year} {site}. All rights reserved.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'jbclaw_copyright_text',
		array(
			'label'       => __( 'Copyright Notice', 'jbclaw-theme' ),
			'description' => __( 'Supports {year} and {site} placeholders.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_privacy_label',
		array(
			'default'           => __( 'Privacy Policy', 'jbclaw-theme' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_privacy_label',
		array(
			'label'   => __( 'Privacy Policy Link Label', 'jbclaw-theme' ),
			'section' => 'jbclaw_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_privacy_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'jbclaw_privacy_url',
		array(
			'label'       => __( 'Privacy Policy URL (optional)', 'jbclaw-theme' ),
			'description' => __( 'Leave blank to automatically use your WordPress Privacy Policy page.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_terms_label',
		array(
			'default'           => __( 'Terms of Service', 'jbclaw-theme' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_terms_label',
		array(
			'label'   => __( 'Terms of Service Link Label', 'jbclaw-theme' ),
			'section' => 'jbclaw_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_terms_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'jbclaw_terms_url',
		array(
			'label'       => __( 'Terms of Service URL', 'jbclaw-theme' ),
			'description' => __( 'Enter your Terms of Service page URL (defaults to /terms-of-service/ if blank).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_footer_section',
			'type'        => 'url',
		)
	);

	/* -------------------------------------------------------------------------
	 * 5. Breadcrumbs & Main Body
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_body_section',
		array(
			'title'    => __( 'Breadcrumbs & Body Options', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 50,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_show_breadcrumbs',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_show_breadcrumbs',
		array(
			'label'       => __( 'Show Breadcrumbs on All Pages Except Home', 'jbclaw-theme' ),
			'description' => __( 'Automatically hidden on the homepage and on pages using Static HTML/CSS Mode.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'checkbox',
		)
	);

	// Sidebar visibility controls (default: only on blog post pages).
	$wp_customize->add_setting(
		'jbclaw_sidebar_on_posts',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_sidebar_on_posts',
		array(
			'label'       => __( 'Show Sidebar on Single Blog Posts', 'jbclaw-theme' ),
			'description' => __( 'Enabled by default when Primary Sidebar has widgets.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_sidebar_on_pages',
		array(
			'default'           => false,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_sidebar_on_pages',
		array(
			'label'       => __( 'Show Sidebar on Standard Pages', 'jbclaw-theme' ),
			'description' => __( 'Off by default. Individual pages can also override this in the editor.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_sidebar_on_archives',
		array(
			'default'           => false,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_sidebar_on_archives',
		array(
			'label'       => __( 'Show Sidebar on Blog Index / Archives / Search', 'jbclaw-theme' ),
			'description' => __( 'Off by default.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'checkbox',
		)
	);

	// Main Body Card Size & Padding.
	$wp_customize->add_setting(
		'jbclaw_card_max_width',
		array(
			'default'           => 1200,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'jbclaw_card_max_width',
		array(
			'label'       => __( 'Main Body Card Max Width (px)', 'jbclaw-theme' ),
			'description' => __( 'Controls the maximum width of the main content card on pages and posts (480–1680 px).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 480,
				'max'  => 1680,
				'step' => 20,
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_card_padding_y',
		array(
			'default'           => 40,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'jbclaw_card_padding_y',
		array(
			'label'       => __( 'Main Body Card Vertical Padding (px)', 'jbclaw-theme' ),
			'description' => __( 'Top and bottom inner spacing of the main content card on desktop (automatically scales down on small screens).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 140,
				'step' => 4,
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_card_padding_x',
		array(
			'default'           => 44,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'jbclaw_card_padding_x',
		array(
			'label'       => __( 'Main Body Card Horizontal Padding (px)', 'jbclaw-theme' ),
			'description' => __( 'Left and right inner spacing of the main content card on desktop (automatically scales down on small screens).', 'jbclaw-theme' ),
			'section'     => 'jbclaw_body_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 140,
				'step' => 4,
			),
		)
	);

	/* -------------------------------------------------------------------------
	 * 6. Structured Data (SEO) & AI Crawler Blocking
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_seo_section',
		array(
			'title'    => __( 'SEO, Structured Data & Robots', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 60,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_schema_type',
		array(
			'default'           => 'Organization',
			'sanitize_callback' => 'jbclaw_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'jbclaw_schema_type',
		array(
			'label'   => __( 'Organization Schema @type', 'jbclaw-theme' ),
			'section' => 'jbclaw_seo_section',
			'type'    => 'select',
			'choices' => array(
				'Organization'  => __( 'Organization', 'jbclaw-theme' ),
				'LegalService'  => __( 'LegalService', 'jbclaw-theme' ),
				'LocalBusiness' => __( 'LocalBusiness', 'jbclaw-theme' ),
				'Corporation'   => __( 'Corporation', 'jbclaw-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'jbclaw_schema_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'jbclaw_schema_phone',
		array(
			'label'   => __( 'Organization Telephone (optional)', 'jbclaw-theme' ),
			'section' => 'jbclaw_seo_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_schema_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'jbclaw_schema_email',
		array(
			'label'   => __( 'Organization Email (optional)', 'jbclaw-theme' ),
			'section' => 'jbclaw_seo_section',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'jbclaw_block_ai_crawlers',
		array(
			'default'           => true,
			'sanitize_callback' => 'jbclaw_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'jbclaw_block_ai_crawlers',
		array(
			'label'       => __( 'Block AI Crawlers in virtual /robots.txt', 'jbclaw-theme' ),
			'description' => __( 'Adds Disallow rules for GPTBot, ClaudeBot, Google-Extended, CCBot, PerplexityBot, Bytespider, and other AI scrapers.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_seo_section',
			'type'        => 'checkbox',
		)
	);

	/* -------------------------------------------------------------------------
	 * 7. Custom CSS
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'jbclaw_custom_css_section',
		array(
			'title'    => __( 'Theme Custom CSS', 'jbclaw-theme' ),
			'panel'    => 'jbclaw_theme_panel',
			'priority' => 70,
		)
	);

	$wp_customize->add_setting(
		'jbclaw_custom_css',
		array(
			'default'           => '',
			'sanitize_callback' => 'jbclaw_sanitize_css_input',
		)
	);
	$wp_customize->add_control(
		'jbclaw_custom_css',
		array(
			'label'       => __( 'Custom CSS', 'jbclaw-theme' ),
			'description' => __( 'Add custom CSS rules applied site-wide after theme styles and palettes.', 'jbclaw-theme' ),
			'section'     => 'jbclaw_custom_css_section',
			'type'        => 'textarea',
			'input_attrs' => array(
				'rows'        => 12,
				'placeholder' => "/* Example:\n.site-header { box-shadow: 0 2px 12px rgba(0,0,0,.08); }\n*/",
				'style'       => 'font-family: monospace; font-size: 13px;',
			),
		)
	);
}
add_action( 'customize_register', 'jbclaw_customize_register' );
