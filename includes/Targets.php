<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Targets {
  public static function all() {
    global $wpdb;
    return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}screenshot_targets ORDER BY id DESC");
  }

  public static function create(array $data) {
    global $wpdb;
    $wpdb->insert($wpdb->prefix.'screenshot_targets', [
      'absolute_url' => $data['absolute_url'],
      'selector'     => $data['selector'] ?? null,
      'device'       => $data['device'] ?? 'desktop',
      'full_page'    => !empty($data['full_page']) ? 1 : 0,
      'enabled'      => 1,
      'schedule_rule'=> $data['schedule_rule'] ?? null,
      'retention'    => intval($data['retention'] ?? 10),
      'last_hash'    => null,
      'last_status'  => null,
    ]);
    return (int) $wpdb->insert_id;
  }

  public static function update_last_hash($id, $hash, $status='ok') {
    global $wpdb;
    $wpdb->update($wpdb->prefix.'screenshot_targets', [
      'last_hash' => $hash,
      'last_status' => $status
    ], ['id' => $id]);
  }
}
