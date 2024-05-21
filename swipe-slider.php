<?php
/*
 * Plugin Name:			Swipe Slider
 * Plugin URI:			https://pluginenvision.com/plugins/swipe-slider
 * Description:			Make dynamic slider for your gutenberg editor.
 * Version:				0.01
 * Requires at least:	6.2
 * Requires PHP:		7.2
 * Author:				Plugin Envision
 * Author URI:			https://pluginenvision.com
 * License:				GPLv3 or later
 * License URI:			https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:			swipe-slider
 * Domain Path:			/languages
*/

if ( !defined( 'ABSPATH' ) ) { exit; }

define( 'EVSS_VERSION', isset( $_SERVER['HTTP_HOST'] ) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '0.01' );
define( 'EVSS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'EVSS_DIR_PATH', plugin_dir_path( __FILE__ ) );

require_once EVSS_DIR_PATH . 'inc/block.php';