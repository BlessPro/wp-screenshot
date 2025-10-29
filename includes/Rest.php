<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Rest {
  public static function boot() {
    \add_action('rest_api_init', function () {
      \register_rest_route('screenshot/v1', '/preview', [
        'methods'  => 'POST',
        'permission_callback' => function(){ return \current_user_can('manage_options'); },
        'args' => [
          'url' => ['required'=>true, 'type'=>'string'],
          'device' => ['required'=>false, 'type'=>'string'],
          'full' => ['required'=>false, 'type'=>'boolean'],
        ],
        'callback' => [__CLASS__, 'preview'],
      ]);
    });
  }

  public static function preview(\WP_REST_Request $r) {
    $url = \esc_url_raw($r->get_param('url'));
    $device = $r->get_param('device') ?: 'desktop';
    $full = (bool) $r->get_param('full');
    $res = Renderer::capture($url, $device, $full);
    if (!$res['ok']) return new \WP_Error('renderer_fail', $res['error'] ?? 'Renderer failed', ['status'=>500]);

    // base64 small preview
    $b64 = 'data:image/webp;base64,' . base64_encode($res['binary']);
    return ['ok'=>true, 'image'=>$b64];
  }
}
