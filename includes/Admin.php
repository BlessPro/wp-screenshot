<?php
namespace Wpss;



if (!defined('ABSPATH')) exit;

class Admin {
  public static function boot() {
    \add_action('admin_menu', [__CLASS__, 'menu']);
    \add_action('admin_enqueue_scripts', [__CLASS__, 'assets']);
    \add_action('admin_post_wpss_add_target', [__CLASS__, 'handle_add_target']);
    \add_action('admin_post_wpss_run_now', [__CLASS__, 'handle_run_now']);
    \add_action('admin_init', [__CLASS__, 'register_settings']);
  }

  public static function menu() {
    \add_menu_page('WP Screenshot', 'WP Screenshot', 'manage_options', 'wpss', [__CLASS__, 'page'], 'dashicons-camera', 55);
  }

  public static function assets($hook) {
    if (strpos($hook, 'wpss') === false) return;
    \wp_enqueue_style('wpss-admin', WPSS_URL . 'assets/admin.css', [], WPSS_VER);
    \wp_enqueue_script('wpss-admin', WPSS_URL . 'assets/admin.js', ['wp-api-fetch'], WPSS_VER, true);
    \wp_localize_script('wpss-admin', 'WPSS', [
      'rest' => \esc_url_raw(\rest_url('screenshot/v1')),
      'nonce' => \wp_create_nonce('wp_rest'),
    ]);
  }

  public static function register_settings() {
    \register_setting('wpss', 'wpss_renderer_endpoint'); // e.g. https://api.screenshotone.com/take
    \register_setting('wpss', 'wpss_renderer_key');      // API key
    \register_setting('wpss', 'wpss_default_retention', ['type'=>'integer','default'=>10]);
  }

  public static function page() {
    include WPSS_PATH . 'templates/wizard.php';
  }

  public static function handle_add_target() {
    if (!\current_user_can('manage_options')) \wp_die('Nope');
    \check_admin_referer('wpss_add_target');
    $url = \esc_url_raw($_POST['absolute_url'] ?? '');
    $device = \sanitize_text_field($_POST['device'] ?? 'desktop');
    $full = isset($_POST['full_page']) ? 1 : 0;
    $retention = intval($_POST['retention'] ?? \get_option('wpss_default_retention', 10));

    if (!$url) \wp_redirect(\admin_url('admin.php?page=wpss&err=url')); else {
      Targets::create([
        'absolute_url' => $url,
        'device' => $device,
        'full_page' => $full,
        'retention' => $retention,
      ]);
      \wp_redirect(\admin_url('admin.php?page=wpss&added=1'));
    }
    exit;
  }

  public static function handle_run_now() {
    if (!\current_user_can('manage_options')) \wp_die('Nope');
    \check_admin_referer('wpss_run_now');
    Jobs::run(true); // force immediate
    \wp_redirect(\admin_url('admin.php?page=wpss&ran=1'));
    exit;
  }
}
