<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://www.launchpoint.no
 * @since      1.0.0
 *
 * @package    Lb_Flyttekalkulator
 * @subpackage Lb_Flyttekalkulator/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Lb_Flyttekalkulator
 * @subpackage Lb_Flyttekalkulator/includes
 * @author     Torbjørn Kristensen <torbjorn@launchpoint.no>
 */
class Lb_Flyttekalkulator_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'lb-flyttekalkulator',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
