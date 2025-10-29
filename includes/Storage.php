<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Storage {
  public static function save_binary_as_attachment(string $binary, string $source_url): int {
    $upload = \wp_upload_bits(uniqid('screenshot_').'.webp', null, $binary);
    if (!empty($upload['error'])) return 0;

    $attachment = [
      'post_mime_type' => 'image/webp',
      'post_title'     => 'Screenshot: ' . \esc_url_raw($source_url),
      'post_status'    => 'inherit',
    ];
    $attach_id = \wp_insert_attachment($attachment, $upload['file']);
    require_once ABSPATH.'wp-admin/includes/image.php';
    \wp_update_attachment_metadata($attach_id, \wp_generate_attachment_metadata($attach_id, $upload['file']));
    return (int)$attach_id;
  }

  public static function enforce_retention(int $target_id, int $keep=10): void {
    global $wpdb;
    $table = $wpdb->prefix.'screenshot_captures';
    // get attachment ids sorted newest first
    $rows = $wpdb->get_results($wpdb->prepare("SELECT id, attachment_id FROM $table WHERE target_id=%d ORDER BY id DESC", $target_id));
    if (!$rows) return;
    $to_delete = array_slice($rows, $keep);
    foreach ($to_delete as $row) {
      if ($row->attachment_id) wp_delete_attachment((int)$row->attachment_id, true);
      $wpdb->delete($table, ['id'=>$row->id]);
    }
  }
}
