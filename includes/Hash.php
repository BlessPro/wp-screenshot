<?php
namespace Wpss;

if (!defined('ABSPATH')) exit;

class Hash {
  // Super-light dHash on binary webp -> convert with GD if available; otherwise fallback to md5
  public static function dhash64(string $binary): string {
    if (!function_exists('imagecreatefromstring')) return md5($binary);
    $img = @imagecreatefromstring($binary);
    if (!$img) return md5($binary);

    $w = 9; $h = 8; // dHash width 9 to compare 8 differences
    $tmp = imagecreatetruecolor($w, $h);
    imagecopyresampled($tmp, $img, 0,0,0,0, $w,$h, imagesx($img), imagesy($img));
    imagefilter($tmp, IMG_FILTER_GRAYSCALE);

    $hash = 0;
    for ($y=0; $y<$h; $y++) {
      for ($x=0; $x<$w-1; $x++) {
        $rgb1 = imagecolorat($tmp, $x, $y);
        $rgb2 = imagecolorat($tmp, $x+1, $y);
        $l1 = ($rgb1 >> 16 & 0xFF) + ($rgb1 >> 8 & 0xFF) + ($rgb1 & 0xFF);
        $l2 = ($rgb2 >> 16 & 0xFF) + ($rgb2 >> 8 & 0xFF) + ($rgb2 & 0xFF);
        $bit = ($l1 > $l2) ? 1 : 0;
        $hash = ($hash << 1) | $bit;
      }
    }
    imagedestroy($tmp); imagedestroy($img);
    return sprintf('%016x', $hash);
  }
}
