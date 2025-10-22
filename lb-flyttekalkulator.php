<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.launchpoint.no
 * @since             1.0.0
 * @package           Lb_Flyttekalkulator
 *
 * @wordpress-plugin
 * Plugin Name:       Linebox Flyttekalkulator
 * Plugin URI:        https://www.launchpoint.no
 * Description:       This is a description of the plugin.
 * Version:           1.0.0
 * Author:            Torbjørn Kristensen
 * Author URI:        https://www.launchpoint.no/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       lb-flyttekalkulator
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'LB_FLYTTEKALKULATOR_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-lb-flyttekalkulator-activator.php
 */
function activate_lb_flyttekalkulator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-lb-flyttekalkulator-activator.php';
	Lb_Flyttekalkulator_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-lb-flyttekalkulator-deactivator.php
 */
function deactivate_lb_flyttekalkulator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-lb-flyttekalkulator-deactivator.php';
	Lb_Flyttekalkulator_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_lb_flyttekalkulator' );
register_deactivation_hook( __FILE__, 'deactivate_lb_flyttekalkulator' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-lb-flyttekalkulator.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_lb_flyttekalkulator() {

	$plugin = new Lb_Flyttekalkulator();
	$plugin->run();

}
run_lb_flyttekalkulator();
