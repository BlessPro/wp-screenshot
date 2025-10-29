<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Jobs {
  public static function boot() {
    \add_filter('cron_schedules', function($s){ $s['wpss_fifteen']=['interval'=>900,'display'=>'Every 15 Minutes']; return $s; });
    \add_action('wpss_run_due_jobs', [__CLASS__, 'run']);
  }

  public static function run($force=false) {
    // simple mutex
    if (\get_transient('wpss_mutex') && !$force) return;
    \set_transient('wpss_mutex', 1, 60);

    $targets = Targets::all();
    foreach ($targets as $t) {
      if (!$t->enabled) continue;
      self::capture_target($t);
    }

    \delete_transient('wpss_mutex');
  }

  protected static function capture_target($t) {
    $res = Renderer::capture($t->absolute_url, $t->device, (bool)$t->full_page);
    if ($res['ok']) {
      $attach_id = Storage::save_binary_as_attachment($res['binary'], $t->absolute_url);
      $hash = Hash::dhash64($res['binary']);
      Targets::update_last_hash($t->id, $hash, 'ok');
      self::record_capture($t->id, $attach_id, $hash, $res['width']??null, $res['height']??null, strlen($res['binary']), 'ok', null);
      Storage::enforce_retention($t->id, (int)$t->retention);
    } else {
      Targets::update_last_hash($t->id, null, 'failed');
      self::record_capture($t->id, null, null, null, null, null, 'failed', $res['error'] ?? 'Unknown');
    }
  }

  protected static function record_capture($target_id,$attach_id,$hash,$w,$h,$size,$status,$msg) {
    global $wpdb;
    $wpdb->insert($wpdb->prefix.'screenshot_captures', [
      'target_id' => $target_id,
      'attachment_id' => $attach_id,
      'hash' => $hash,
      'width' => $w,
      'height' => $h,
      'filesize' => $size,
      'status' => $status,
      'message' => $msg,
    ]);
  }
}
