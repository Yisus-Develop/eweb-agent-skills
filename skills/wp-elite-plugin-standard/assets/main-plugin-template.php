<?php
/**
 * Plugin Name: EWEB - [Plugin Name]
 * Description: Elite Interactive [Plugin Function]. Premium performance, customizable features, and seamless integration for modern editors.
 * Version: 1.0.0
 * Author: Yisus Develop
 * Author URI: https://github.com/Yisus-Develop
 * Plugin URI: https://enlaweb.co/
 * Text Domain: eweb-plugin-domain
 * License: GPL v2 or later
 * Requires at least: 6.0
 * Requires PHP: 8.1+
 *
 * @package EWEB_Elite_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Constantes.
define( '[PREFIX]_PATH', plugin_dir_path( __FILE__ ) );
define( '[PREFIX]_URL', plugin_dir_url( __FILE__ ) );
define( '[PREFIX]_VERSION', '1.0.0' );

/**
 * Carga del Actualizador Elite.
 */
if ( is_admin() ) {
	// Elite GitHub Updater (Pro Elements Standard).
	if ( ! class_exists( '[PREFIX]_GitHub_Updater' ) ) {
		require_once [PREFIX]_PATH . 'includes/class-[slug]-github-updater.php';
	}
	new [PREFIX]_GitHub_Updater( __FILE__, 'Yisus-Develop', '[repo-name]' );
}

// Carga de módulos.
// require_once [PREFIX]_PATH . 'includes/core.php';

// Inicialización.
// add_action( 'init', '[prefix]_register_core' );
// register_activation_hook( __FILE__, '[prefix]_plugin_activate' );
