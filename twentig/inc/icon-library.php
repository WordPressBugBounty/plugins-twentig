<?php
/**
 * Twentig icon collection.
 *
 * @package twentig
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the Twentig icon collection.
 */
function twentig_register_icon_collection() {
	wp_register_icon_collection(
		'twentig',
		array(
			'label'       => __( 'Material Symbols', 'twentig' ),
			'description' => __( 'A curated collection of Material Symbols provided by Twentig.', 'twentig' ),
		)
	);
}

/**
 * Registers the icons from the Twentig icon library manifest.
 */
function twentig_register_icons() {
	$manifest_path = TWENTIG_PATH . 'inc/icon-library-manifest.php';

	if ( ! is_readable( $manifest_path ) ) {
		wp_trigger_error(
			__FUNCTION__,
			__( 'Twentig icon collection manifest is missing or unreadable.', 'twentig' )
		);
		return;
	}

	$collection = include $manifest_path;

	if ( ! is_array( $collection ) ) {
		wp_trigger_error(
			__FUNCTION__,
			__( 'Twentig icon collection manifest is invalid.', 'twentig' )
		);
		return;
	}

	$icons_directory = TWENTIG_PATH . 'dist/images/icon-library/';

	foreach ( $collection as $icon_name => $icon_data ) {
		$icon_args = array(
			'label'     => $icon_data['label'],
			'file_path' => $icons_directory . $icon_data['filePath'],
		);

		if ( function_exists( 'wp_is_valid_icon_name' ) && isset( $icon_data['keywords'] ) ) {
			$icon_args['keywords'] = $icon_data['keywords'];
		}

		wp_register_icon( 'twentig/' . $icon_name, $icon_args );
	}
}

/**
 * Registers private SVG icons for the WordPress 7.2 admin menu.
 */
function twentig_register_admin_icons() {
	wp_register_icon_collection(
		'twentig-admin',
		array(
			'label'  => 'Twentig Admin',
			'public' => false,
		)
	);

	wp_register_icon(
		'twentig-admin/logo',
		array(
			'label'     => 'Twentig',
			'file_path' => TWENTIG_PATH . 'dist/images/admin/twentig.svg',
		)
	);

	wp_register_icon(
		'twentig-admin/portfolio',
		array(
			'label'     => __( 'Portfolio', 'twentig' ),
			'file_path' => TWENTIG_PATH . 'dist/images/admin/portfolio.svg',
		)
	);
}

// Namespaced admin menu icons and private collections are supported since 7.2.
if ( function_exists( 'wp_is_valid_icon_name' ) ) {
	add_action( 'init', 'twentig_register_admin_icons', 0 );
}

if ( function_exists( 'wp_register_icon_collection' ) ) {
	add_action( 'init', 'twentig_register_icon_collection', 0 );
	add_action( 'init', 'twentig_register_icons' );
}
