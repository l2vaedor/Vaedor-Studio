<?php
/**
 * Front page: no own layout in the base.
 *
 * A static front page uses the normal page template (page.php or the page's
 * custom template), latest posts use home.php. A child theme can ship its own
 * front-page.php for a fixed landing page.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require is_home() ? get_home_template() : get_page_template();
