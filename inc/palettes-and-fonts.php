<?php
/**
 * Color palettes, custom color overrides, and Google Fonts pairings.
 *
 * @package JBCLaw_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available light color palette presets (WCAG AA contrast checked).
 *
 * @return array
 */
function jbclaw_get_light_palettes() {
	return array(
		'classic-slate' => array(
			'label'   => __( 'Classic Slate (Light)', 'jbclaw-theme' ),
			'colors'  => array(
				'bg'         => '#f8fafc',
				'surface'    => '#ffffff',
				'text'       => '#0f172a',
				'muted'      => '#475569',
				'primary'    => '#1d4ed8',
				'primary_fg' => '#ffffff',
				'accent'     => '#0f766e',
				'border'     => '#cbd5e1',
				'header_bg'  => '#ffffff',
				'header_fg'  => '#0f172a',
				'footer_bg'  => '#0f172a',
				'footer_fg'  => '#f1f5f9',
				'bar_bg'     => '#020617',
				'bar_fg'     => '#cbd5e1',
			),
		),
		'navy-gold' => array(
			'label'   => __( 'Navy & Brass (Light)', 'jbclaw-theme' ),
			'colors'  => array(
				'bg'         => '#f7f6f2',
				'surface'    => '#ffffff',
				'text'       => '#132238',
				'muted'      => '#4a5568',
				'primary'    => '#1b365d',
				'primary_fg' => '#ffffff',
				'accent'     => '#8c6200',
				'border'     => '#d6d3c8',
				'header_bg'  => '#1b365d',
				'header_fg'  => '#ffffff',
				'footer_bg'  => '#102038',
				'footer_fg'  => '#f4f1ea',
				'bar_bg'     => '#091322',
				'bar_fg'     => '#d6d3c8',
			),
		),
		'warm-parchment' => array(
			'label'   => __( 'Warm Parchment (Light)', 'jbclaw-theme' ),
			'colors'  => array(
				'bg'         => '#fbf8f3',
				'surface'    => '#ffffff',
				'text'       => '#231f1a',
				'muted'      => '#5c5347',
				'primary'    => '#7c2d12',
				'primary_fg' => '#ffffff',
				'accent'     => '#3f6212',
				'border'     => '#ddd4c7',
				'header_bg'  => '#ffffff',
				'header_fg'  => '#231f1a',
				'footer_bg'  => '#231f1a',
				'footer_fg'  => '#f5f0e8',
				'bar_bg'     => '#14110e',
				'bar_fg'     => '#d6cbbd',
			),
		),
		'forest-ivory' => array(
			'label'   => __( 'Forest & Ivory (Light)', 'jbclaw-theme' ),
			'colors'  => array(
				'bg'         => '#f4f7f5',
				'surface'    => '#ffffff',
				'text'       => '#10241b',
				'muted'      => '#3f574b',
				'primary'    => '#14532d',
				'primary_fg' => '#ffffff',
				'accent'     => '#0e7490',
				'border'     => '#c6d6cd',
				'header_bg'  => '#ffffff',
				'header_fg'  => '#10241b',
				'footer_bg'  => '#10241b',
				'footer_fg'  => '#edf4ef',
				'bar_bg'     => '#08150f',
				'bar_fg'     => '#bfd2c7',
			),
		),
		'custom' => array(
			'label'  => __( 'Custom Light Colors', 'jbclaw-theme' ),
			'colors' => array(),
		),
	);
}

/**
 * Available dark color palette presets (WCAG AA contrast checked).
 *
 * @return array
 */
function jbclaw_get_dark_palettes() {
	return array(
		'midnight-charcoal' => array(
			'label'  => __( 'Midnight Charcoal (Dark)', 'jbclaw-theme' ),
			'colors' => array(
				'bg'         => '#0b1120',
				'surface'    => '#111827',
				'text'       => '#f1f5f9',
				'muted'      => '#94a3b8',
				'primary'    => '#60a5fa',
				'primary_fg' => '#0b1120',
				'accent'     => '#2dd4bf',
				'border'     => '#273449',
				'header_bg'  => '#0f172a',
				'header_fg'  => '#f8fafc',
				'footer_bg'  => '#060a14',
				'footer_fg'  => '#e2e8f0',
				'bar_bg'     => '#02040a',
				'bar_fg'     => '#94a3b8',
			),
		),
		'obsidian-gold' => array(
			'label'  => __( 'Obsidian & Gold (Dark)', 'jbclaw-theme' ),
			'colors' => array(
				'bg'         => '#111113',
				'surface'    => '#1a1a1f',
				'text'       => '#f4f1ea',
				'muted'      => '#a8a29e',
				'primary'    => '#eab308',
				'primary_fg' => '#111113',
				'accent'     => '#38bdf8',
				'border'     => '#2e2e36',
				'header_bg'  => '#151519',
				'header_fg'  => '#f4f1ea',
				'footer_bg'  => '#0b0b0d',
				'footer_fg'  => '#e7e2d7',
				'bar_bg'     => '#050506',
				'bar_fg'     => '#a8a29e',
			),
		),
		'deep-pine' => array(
			'label'  => __( 'Deep Pine (Dark)', 'jbclaw-theme' ),
			'colors' => array(
				'bg'         => '#0c1613',
				'surface'    => '#13221d',
				'text'       => '#ecf5f1',
				'muted'      => '#9cb8ac',
				'primary'    => '#4ade80',
				'primary_fg' => '#062012',
				'accent'     => '#22d3ee',
				'border'     => '#253c34',
				'header_bg'  => '#0f1c18',
				'header_fg'  => '#ecf5f1',
				'footer_bg'  => '#070e0c',
				'footer_fg'  => '#dcebe4',
				'bar_bg'     => '#030706',
				'bar_fg'     => '#9cb8ac',
			),
		),
		'royal-twilight' => array(
			'label'  => __( 'Royal Twilight (Dark)', 'jbclaw-theme' ),
			'colors' => array(
				'bg'         => '#121024',
				'surface'    => '#1c1836',
				'text'       => '#f3f1ff',
				'muted'      => '#b3acd6',
				'primary'    => '#a78bfa',
				'primary_fg' => '#121024',
				'accent'     => '#fbbf24',
				'border'     => '#312b54',
				'header_bg'  => '#17142d',
				'header_fg'  => '#f3f1ff',
				'footer_bg'  => '#0b0917',
				'footer_fg'  => '#e5e0ff',
				'bar_bg'     => '#05040b',
				'bar_fg'     => '#b3acd6',
			),
		),
		'custom' => array(
			'label'  => __( 'Custom Dark Colors', 'jbclaw-theme' ),
			'colors' => array(),
		),
	);
}

/**
 * Available preset font pairings.
 *
 * @return array
 */
function jbclaw_get_font_pairings() {
	return array(
		'editorial-serif' => array(
			'label'   => __( 'Editorial Serif (Playfair Display + Inter)', 'jbclaw-theme' ),
			'heading' => 'Playfair Display',
			'body'    => 'Inter',
			'query'   => 'family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Inter:wght@400;500;600;700',
			'h_stack' => "'Playfair Display', Georgia, 'Times New Roman', serif",
			'b_stack' => "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
		),
		'classic-legal' => array(
			'label'   => __( 'Classic Legal (Merriweather + Source Sans 3)', 'jbclaw-theme' ),
			'heading' => 'Merriweather',
			'body'    => 'Source Sans 3',
			'query'   => 'family=Merriweather:wght@400;700&family=Source+Sans+3:wght@400;500;600;700',
			'h_stack' => "'Merriweather', Georgia, serif",
			'b_stack' => "'Source Sans 3', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		),
		'modern-sans' => array(
			'label'   => __( 'Modern Sans (Plus Jakarta Sans + Inter)', 'jbclaw-theme' ),
			'heading' => 'Plus Jakarta Sans',
			'body'    => 'Inter',
			'query'   => 'family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700',
			'h_stack' => "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif",
			'b_stack' => "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
		),
		'geometric-studio' => array(
			'label'   => __( 'Geometric Studio (Space Grotesk + DM Sans)', 'jbclaw-theme' ),
			'heading' => 'Space Grotesk',
			'body'    => 'DM Sans',
			'query'   => 'family=Space+Grotesk:wght@500;600;700&family=DM+Sans:wght@400;500;700',
			'h_stack' => "'Space Grotesk', -apple-system, BlinkMacSystemFont, sans-serif",
			'b_stack' => "'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif",
		),
		'warm-literary' => array(
			'label'   => __( 'Warm Literary (Lora + Open Sans)', 'jbclaw-theme' ),
			'heading' => 'Lora',
			'body'    => 'Open Sans',
			'query'   => 'family=Lora:ital,wght@0,600;0,700;1,400&family=Open+Sans:wght@400;500;600;700',
			'h_stack' => "'Lora', Georgia, serif",
			'b_stack' => "'Open Sans', -apple-system, BlinkMacSystemFont, sans-serif",
		),
		'system-default' => array(
			'label'   => __( 'System Default (No external fonts)', 'jbclaw-theme' ),
			'heading' => '',
			'body'    => '',
			'query'   => '',
			'h_stack' => "Georgia, 'Times New Roman', Times, serif",
			'b_stack' => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif",
		),
		'custom' => array(
			'label'   => __( 'Custom Google Fonts (Enter names below)', 'jbclaw-theme' ),
			'heading' => '',
			'body'    => '',
			'query'   => '',
			'h_stack' => '',
			'b_stack' => '',
		),
	);
}

/**
 * Get the default color mode setting.
 *
 * @return string light|dark|system
 */
function jbclaw_get_default_color_mode() {
	$mode = get_theme_mod( 'jbclaw_default_color_mode', 'light' );
	return in_array( $mode, array( 'light', 'dark', 'system' ), true ) ? $mode : 'light';
}

/**
 * Build Google Fonts stylesheet URL based on Customizer settings.
 *
 * @return string
 */
function jbclaw_get_google_fonts_url() {
	if ( ! get_theme_mod( 'jbclaw_enable_google_fonts', true ) ) {
		return '';
	}

	$pairing_key = get_theme_mod( 'jbclaw_font_pairing', 'classic-legal' );
	$pairings    = jbclaw_get_font_pairings();

	if ( 'system-default' === $pairing_key ) {
		return '';
	}

	if ( 'custom' === $pairing_key ) {
		$heading = trim( (string) get_theme_mod( 'jbclaw_custom_heading_font', '' ) );
		$body    = trim( (string) get_theme_mod( 'jbclaw_custom_body_font', '' ) );
		$parts   = array();

		if ( '' !== $heading ) {
			$parts[] = 'family=' . rawurlencode( $heading ) . ':wght@400;600;700';
		}
		if ( '' !== $body && strtolower( $body ) !== strtolower( $heading ) ) {
			$parts[] = 'family=' . rawurlencode( $body ) . ':wght@400;500;600;700';
		}

		if ( empty( $parts ) ) {
			return '';
		}

		return 'https://fonts.googleapis.com/css2?' . implode( '&', $parts ) . '&display=swap';
	}

	if ( isset( $pairings[ $pairing_key ] ) && ! empty( $pairings[ $pairing_key ]['query'] ) ) {
		return 'https://fonts.googleapis.com/css2?' . $pairings[ $pairing_key ]['query'] . '&display=swap';
	}

	return '';
}

/**
 * Resolve heading and body font stacks.
 *
 * @return array{heading:string,body:string}
 */
function jbclaw_get_font_stacks() {
	$pairings    = jbclaw_get_font_pairings();
	$pairing_key = get_theme_mod( 'jbclaw_font_pairing', 'classic-legal' );

	if ( ! get_theme_mod( 'jbclaw_enable_google_fonts', true ) || 'system-default' === $pairing_key ) {
		return array(
			'heading' => $pairings['system-default']['h_stack'],
			'body'    => $pairings['system-default']['b_stack'],
		);
	}

	if ( 'custom' === $pairing_key ) {
		$heading = preg_replace( '/[^a-zA-Z0-9\s\-]/', '', (string) get_theme_mod( 'jbclaw_custom_heading_font', '' ) );
		$body    = preg_replace( '/[^a-zA-Z0-9\s\-]/', '', (string) get_theme_mod( 'jbclaw_custom_body_font', '' ) );
		return array(
			'heading' => $heading ? "'{$heading}', Georgia, serif" : $pairings['system-default']['h_stack'],
			'body'    => $body ? "'{$body}', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif" : $pairings['system-default']['b_stack'],
		);
	}

	$selected = isset( $pairings[ $pairing_key ] ) ? $pairings[ $pairing_key ] : $pairings['classic-legal'];
	return array(
		'heading' => $selected['h_stack'],
		'body'    => $selected['b_stack'],
	);
}

/**
 * Resolve effective color map for light or dark mode.
 *
 * @param string $mode 'light' or 'dark'.
 * @return array
 */
function jbclaw_get_effective_colors( $mode = 'light' ) {
	if ( 'dark' === $mode ) {
		$palettes = jbclaw_get_dark_palettes();
		$key      = get_theme_mod( 'jbclaw_dark_palette', 'midnight-charcoal' );
		$base     = $palettes['midnight-charcoal']['colors'];
		if ( isset( $palettes[ $key ] ) && ! empty( $palettes[ $key ]['colors'] ) ) {
			$base = $palettes[ $key ]['colors'];
		}
		$prefix = 'jbclaw_dark_color_';
	} else {
		$palettes = jbclaw_get_light_palettes();
		$key      = get_theme_mod( 'jbclaw_light_palette', 'navy-gold' );
		$base     = $palettes['navy-gold']['colors'];
		if ( isset( $palettes[ $key ] ) && ! empty( $palettes[ $key ]['colors'] ) ) {
			$base = $palettes[ $key ]['colors'];
		}
		$prefix = 'jbclaw_light_color_';
	}

	foreach ( $base as $token => $default_hex ) {
		$override = get_theme_mod( $prefix . $token, '' );
		if ( 'custom' === $key && ! empty( $override ) ) {
			$sanitized = sanitize_hex_color( $override );
			if ( $sanitized ) {
				$base[ $token ] = $sanitized;
			}
		} elseif ( ! empty( $override ) && get_theme_mod( 'jbclaw_enable_custom_overrides', false ) ) {
			$sanitized = sanitize_hex_color( $override );
			if ( $sanitized ) {
				$base[ $token ] = $sanitized;
			}
		}
	}

	return $base;
}

/**
 * Generate dynamic CSS variable overrides for :root, [data-theme="light"], [data-theme="dark"].
 *
 * @return string
 */
function jbclaw_generate_dynamic_css() {
	$light = jbclaw_get_effective_colors( 'light' );
	$dark  = jbclaw_get_effective_colors( 'dark' );
	$fonts = jbclaw_get_font_stacks();

	$base_size = absint( get_theme_mod( 'jbclaw_base_font_size', 16 ) );
	if ( $base_size < 14 || $base_size > 22 ) {
		$base_size = 16;
	}

	$container_max = absint( get_theme_mod( 'jbclaw_container_width', 1200 ) );
	if ( $container_max < 960 || $container_max > 1680 ) {
		$container_max = 1200;
	}

	$card_max_width = absint( get_theme_mod( 'jbclaw_card_max_width', 1200 ) );
	if ( $card_max_width < 480 || $card_max_width > 1680 ) {
		$card_max_width = 1200;
	}

	$card_pad_y = absint( get_theme_mod( 'jbclaw_card_padding_y', 40 ) );
	if ( $card_pad_y > 140 ) {
		$card_pad_y = 140;
	}

	$card_pad_x = absint( get_theme_mod( 'jbclaw_card_padding_x', 44 ) );
	if ( $card_pad_x > 140 ) {
		$card_pad_x = 140;
	}

	$map_vars = function ( $colors ) {
		return sprintf(
			'--c-bg:%s;--c-surface:%s;--c-text:%s;--c-muted:%s;--c-primary:%s;--c-primary-fg:%s;--c-accent:%s;--c-border:%s;--c-header-bg:%s;--c-header-fg:%s;--c-footer-bg:%s;--c-footer-fg:%s;--c-bar-bg:%s;--c-bar-fg:%s;',
			esc_attr( $colors['bg'] ),
			esc_attr( $colors['surface'] ),
			esc_attr( $colors['text'] ),
			esc_attr( $colors['muted'] ),
			esc_attr( $colors['primary'] ),
			esc_attr( $colors['primary_fg'] ),
			esc_attr( $colors['accent'] ),
			esc_attr( $colors['border'] ),
			esc_attr( $colors['header_bg'] ),
			esc_attr( $colors['header_fg'] ),
			esc_attr( $colors['footer_bg'] ),
			esc_attr( $colors['footer_fg'] ),
			esc_attr( $colors['bar_bg'] ),
			esc_attr( $colors['bar_fg'] )
		);
	};

	$css  = sprintf(
		':root{--font-heading:%s;--font-body:%s;--font-size-base:%dpx;--container-max:%dpx;--card-max-width:%dpx;--card-pad-y:%dpx;--card-pad-x:%dpx;%s}',
		$fonts['heading'],
		$fonts['body'],
		$base_size,
		$container_max,
		$card_max_width,
		$card_pad_y,
		$card_pad_x,
		$map_vars( $light )
	);
	$css .= sprintf( 'html[data-theme="light"]{%scolor-scheme:light;}', $map_vars( $light ) );
	$css .= sprintf( 'html[data-theme="dark"]{%scolor-scheme:dark;}', $map_vars( $dark ) );

	return $css;
}
