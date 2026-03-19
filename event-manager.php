<?php
/**
 * Plugin Name:     Event Manager
 * Plugin URI:      PLUGIN SITE HERE
 * Description:     Custom post type plugin for managing events with RSVP, filtering and REST API support.
 * Author:          Erwin
 * Author URI:      YOUR SITE HERE
 * Text Domain:     event-manager
 * Domain Path:     /languages
 * Version:         0.1.0
 *
 * @package         Event_Manager
 */

// Store the full path to this file — used later for locating templates and assets
define('EM_PLUGIN_FILE', __FILE__);

// Load each feature class from the includes folder
require_once __DIR__ . '/includes/class-em-cpt.php';
require_once __DIR__ . '/includes/class-em-admin.php';
require_once __DIR__ . '/includes/class-em-templates.php';
require_once __DIR__ . '/includes/class-em-shortcodes.php';
require_once __DIR__ . '/includes/class-em-filters.php';
require_once __DIR__ . '/includes/class-em-notifications.php';
require_once __DIR__ . '/includes/class-em-rest.php';

// Once all plugins are loaded, register hooks from each class
add_action('plugins_loaded', static function () {
    EM_CPT::init();
    EM_Admin::init();
    EM_Templates::init();
    EM_Shortcodes::init();
    EM_Filters::init();
    EM_Notifications::init();
    EM_Rest::init();
});
