<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Renderer {
  // MVP uses an external API (configure in Settings)
  public static function capture(string $url, string $device='desktop', bool $full=true): array {
    $endpoint = trim(get_option('wpss_renderer_endpoint', ''));
    $key = trim(get_option('wpss_renderer_key', ''));
    if (!$endpoint || !$key) return ['ok'=>false,'error'=>'Renderer not configured'];

    $viewport = match ($device) {
      'mobile' => ['width'=>390,'height'=>844,'deviceScaleFactor'=>2],
      'tablet' => ['width'=>834,'height'=>1112,'deviceScaleFactor'=>2],
      default  => ['width'=>1440,'height'=>900,'deviceScaleFactor'=>1],
    };

    $args = [
      'timeout' => 45,
      'headers' => ['Authorization' => 'Bearer ' . $key],
      'body' => [
        'url' => $url,
        'fullPage' => $full ? '1':'0',
        'viewport' => \wp_json_encode($viewport),
        'format' => 'webp'
      ]
    ];
    $resp = \wp_remote_post($endpoint, $args);
    if (is_wp_error($resp)) return ['ok'=>false,'error'=>$resp->get_error_message()];
    $code = wp_remote_retrieve_response_code($resp);
    $bin = wp_remote_retrieve_body($resp);
    if ($code >= 200 && $code < 300 && $bin) {
      return ['ok'=>true,'binary'=>$bin];
    }
    return ['ok'=>false,'error'=>'Renderer HTTP '.$code];
  }
}
