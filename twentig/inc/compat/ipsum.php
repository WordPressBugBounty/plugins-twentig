<?php
/**
 * Starter sites and simplified Customizer for Ipsum.
 *
 * @package twentig
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers Ipsum starters and enables the existing post-import Customizer flow.
 */
function twentig_ipsum_theme_support() {
	$template_path = TWENTIG_PATH . 'dist/templates/';
	$template_uri  = TWENTIG_URI . 'dist/templates/';

	$starters = array(
		array(
			'title'      => __( 'Classic Blog', 'twentig' ),
			'screenshot' => $template_uri . 'ipsum-classic-blog.webp',
			'file'       => $template_path . 'ipsum-classic-blog.xml',
			'url'        => 'https://demo.twentig.com/ipsum-classic-blog/',
			'type'       => 'ipsum',
			'options'    => array(
				'front_page'     => 'posts',
				'posts_per_page' => 12,
			),
		),
		array(
			'title'      => __( 'Visual Blog', 'twentig' ),
			'screenshot' => $template_uri . 'ipsum-visual-blog.webp',
			'file'       => $template_path . 'ipsum-visual-blog.xml',
			'url'        => 'https://demo.twentig.com/ipsum-visual-blog/',
			'type'       => 'ipsum',
			'options'    => array(
				'front_page'     => 'posts',
				'posts_per_page' => 12,
			),
		),
		array(
			'title'      => __( 'Minimal Blog', 'twentig' ),
			'screenshot' => $template_uri . 'ipsum-minimal-blog.webp',
			'file'       => $template_path . 'ipsum-minimal-blog.xml',
			'url'        => 'https://demo.twentig.com/ipsum-minimal-blog/',
			'type'       => 'ipsum',
			'options'    => array(
				'front_page'     => 'posts',
				'posts_per_page' => 12,
				'theme_mods'     => array(
					'color_palette' => _x( 'Sunrise', 'Style variation name', 'ipsum' ),
					'typography'    => 'Besley',
				),
			),
		),
		array(
			'title'      => __( 'Resume', 'twentig' ),
			'screenshot' => $template_uri . 'ipsum-resume.webp',
			'file'       => $template_path . 'ipsum-resume.xml',
			'url'        => 'https://demo.twentig.com/ipsum-resume/',
			'type'       => 'ipsum',
			'options'    => array(
				'front_page'     => 'About',
				'blog_page'      => 'Blog',
				'posts_per_page' => 12,
				'theme_mods'     => array(
					'color_palette' => _x( 'Evening', 'Style variation name', 'ipsum' ),
					'logo_width'    => 80,
				),
			),
		),
		array(
			'title'      => __( 'Business', 'twentig' ),
			'screenshot' => $template_uri . 'ipsum-business.webp',
			'file'       => $template_path . 'ipsum-business.xml',
			'url'        => 'https://demo.twentig.com/ipsum-business/',
			'type'       => 'ipsum',
			'options'    => array(
				'front_page'     => 'Home',
				'blog_page'      => 'Blog',
				'posts_per_page' => 12,
			),
		),
	);

	add_theme_support( 'twentig-starter-websites', $starters );
	add_theme_support( 'twentig-starter-customizer' );
	add_theme_support( 'twentig-v2' );
	add_theme_support( 'tw-spacing' );

	if ( Twentig_Starter_Config::get_type() ) {
		add_action( 'customize_register', 'twentig_ipsum_customize_register', 999 );
		add_action( 'customize_save_after', 'twentig_ipsum_save_site_identity' );
		add_action(
			'customize_preview_init',
			static function () {
				add_filter( 'the_posts', 'twentig_ipsum_preview_site_identity', 10, 2 );
			}
		);
	}
}
add_action( 'after_setup_theme', 'twentig_ipsum_theme_support' );

/**
 * Removes the frontend wrapper of an empty Search Bar template part.
 *
 * @param string $content Rendered template part.
 * @param array  $block   Parsed Template Part block.
 * @return string The rendered part, or nothing when its wrapper is empty.
 */
function twentig_ipsum_remove_empty_search_bar( $content, $block ) {
	if ( 'search-bar' !== ( $block['attrs']['slug'] ?? '' ) || is_admin() || wp_is_rest_endpoint() ) {
		return $content;
	}
	return preg_match( '#^\s*<([a-z][a-z0-9-]*)\b[^>]*>\s*</\1>\s*$#i', $content ) ? '' : $content;
}
add_filter( 'render_block_core/template-part', 'twentig_ipsum_remove_empty_search_bar', 10, 2 );

/** Sets the small Social Icons size on the frontend and in the editor. */
function twentig_ipsum_social_icons_styles() {
	wp_add_inline_style( 'wp-block-social-links', '.wp-block-social-links.has-small-icon-size { font-size: 18px; }' );
}
add_action( 'enqueue_block_assets', 'twentig_ipsum_social_icons_styles' );

/**
 * Returns the spacing adjustments for Ipsum.
 *
 * @param bool $is_editor Whether the CSS is for the block editor.
 * @return string CSS rules for default spacing.
 */
function twentig_ipsum_spacing_css( $is_editor = false ) {
	$column = '.wp-block-column';
	$tag    = '';

	if ( $is_editor ) {
		$column .= ':where(:not([class*="wp-container-core-column-is-layout-"]))';
		$tag     = 'div';
	}

	return "
	{$tag}{$column} > :where(.wp-block-image) + :where(.wp-block-heading) {
		margin-block-start: var(--wp--preset--spacing--40);
	}

	{$tag}:is(.wp-block-media-text__content,{$column}) > :where(h3,h4,h5,h6) + :where(p,.wp-block-list) {
		margin-block-start: var(--wp--preset--spacing--30);
	}

	:root :where(.wp-block-column, .wp-block-media-text__content) :where(.wp-block-quote) {
		margin-inline: 0;
	}

	:root :where(.wp-block-post-content > .alignfull + .alignfull) {
		margin-block-start: 0;
	}";
}

/** Adds spacing defaults after the global styles and before individual block styles. */
function twentig_ipsum_enqueue_spacing_styles() {
	if ( twentig_theme_supports_spacing() ) {
		wp_add_inline_style( 'global-styles', twentig_ipsum_spacing_css() );
	}
}
add_action( 'wp_enqueue_scripts', 'twentig_ipsum_enqueue_spacing_styles', 11 );

/**
 * Adds editor-only CSS for the empty Search Bar placeholder.
 *
 * @param array $settings Block editor settings.
 * @return array Updated editor settings.
 */
function twentig_ipsum_editor_styles( $settings ) {
	if ( twentig_theme_supports_spacing() ) {
		$settings['styles'][] = array(
			'css'            => twentig_ipsum_spacing_css( true ),
			'isGlobalStyles' => false,
		);
	}

	$settings['styles'][] = array(
		'css'            => '.wp-block-template-part.is-style-sticky-bottom:has(> [data-type="core/paragraph"][data-empty="true"]:only-child) { opacity: 0; }',
		'isGlobalStyles' => false,
	);
	return $settings;
}
add_filter( 'block_editor_settings_all', 'twentig_ipsum_editor_styles' );

/**
 * Keeps only Site Identity, Colors and Typography, reusing Twentig's controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function twentig_ipsum_customize_register( $wp_customize ) {
	$sections = array( 'title_tagline', 'colors', 'fonts' );
	foreach ( array_keys( $wp_customize->sections() ) as $id ) {
		if ( ! in_array( $id, $sections, true ) ) {
			$wp_customize->remove_section( $id );
		}
	}

	foreach ( array_diff( TwentigDashboard::get_theme_mod_keys(), array( 'logo_width', 'color_palette', 'typography' ) ) as $id ) {
		$wp_customize->remove_setting( $id );
	}

	$typography = $wp_customize->get_control( 'typography' );
	if ( $typography ) {
		$typography->choices[''] = 'Inter';
	}
}

/**
 * Keeps color selection independent of the typography bundled with Ipsum palettes.
 *
 * @param array $styles Color variation styles.
 * @return array Styles without typography overrides.
 */
function twentig_ipsum_color_variation_styles( $styles ) {
	unset( $styles['typography'] );
	foreach ( $styles as $key => $value ) {
		if ( is_array( $value ) ) {
			$styles[ $key ] = twentig_ipsum_color_variation_styles( $value );
		}
	}
	return $styles;
}
add_filter( 'twentig_starter_color_variation_styles', 'twentig_ipsum_color_variation_styles' );

/** Saves the imported header identity and footer copyright after publishing settings. */
function twentig_ipsum_save_site_identity() {
	foreach ( array( 'header', 'footer' ) as $slug ) {
		$part = get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
		if ( ! $part || ! $part->wp_id ) {
			continue;
		}
		$original = get_post_field( 'post_content', $part->wp_id, 'raw' );
		$content  = twentig_ipsum_replace_site_identity( $original, $slug );
		if ( $content !== $original ) {
			wp_update_post(
				array(
					'ID'           => $part->wp_id,
					'post_content' => wp_slash( $content ),
				)
			);
		}
	}
}

/**
 * Previews site identity changes without modifying stored posts.
 *
 * @param WP_Post[] $posts Queried posts.
 * @param WP_Query  $query Current query.
 * @return WP_Post[] Posts with updated header and footer markup for the preview.
 */
function twentig_ipsum_preview_site_identity( $posts, $query ) {
	if ( 'wp_template_part' !== $query->get( 'post_type' ) ) {
		return $posts;
	}

	foreach ( $posts as $index => $post ) {
		$content = twentig_ipsum_replace_site_identity( $post->post_content, $post->post_name );
		if ( $content !== $post->post_content ) {
			$posts[ $index ]               = clone $post;
			$posts[ $index ]->post_content = $content;
		}
	}

	return $posts;
}

/**
 * Applies the site identity to the header and footer template parts.
 *
 * @param string $content Template part markup.
 * @param string $slug    Template part slug.
 * @return string Updated template part markup.
 */
function twentig_ipsum_replace_site_identity( $content, $slug ) {
	if ( 'header' === $slug ) {
		return Twentig_Customizer_Updater::replace_site_identity( $content );
	}
	if ( 'footer' === $slug ) {
		return Twentig_Customizer_Updater::replace_footer_copyright( $content );
	}
	return $content;
}
