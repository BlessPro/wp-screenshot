<?php
/**
 * Plugin Name: WP Screenshot
 * Description: Capture webpage screenshots (preview + scheduled) and store in Media Library.
 * Version: 0.1.0
 * Author: You
 * Requires PHP: 8.1
 */

if (!defined('ABSPATH')) exit;

define('WPSS_FILE', __FILE__);
define('WPSS_PATH', plugin_dir_path(__FILE__));
define('WPSS_URL', plugin_dir_url(__FILE__));
define('WPSS_VER', '0.1.0');

require_once WPSS_PATH . 'includes/Installer.php';
require_once WPSS_PATH . 'includes/Admin.php';
require_once WPSS_PATH . 'includes/Targets.php';
require_once WPSS_PATH . 'includes/Jobs.php';
require_once WPSS_PATH . 'includes/Renderer.php';
require_once WPSS_PATH . 'includes/Storage.php';
require_once WPSS_PATH . 'includes/Rest.php';
require_once WPSS_PATH . 'includes/Hash.php';

register_activation_hook(__FILE__, ['Wpss\\Installer', 'activate']);
register_deactivation_hook(__FILE__, ['Wpss\\Installer', 'deactivate']);

\add_action('plugins_loaded', function () {
  Wpss\Admin::boot();
  Wpss\Jobs::boot();
  Wpss\Rest::boot();
});
