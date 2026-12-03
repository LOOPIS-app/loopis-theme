<?php
/**
 * Output timer for fetching in locker.
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Get time
$now_time = get_now_time();
$expiration = strtotime(get_post_meta($post_id, 'locker_date', true)) + 24 * 3600; // Calculate expiration time in seconds
$remaining = $expiration - $now_time; // Calculate remaining time in seconds

// Output
    if ($remaining > 0) {
        $hours_left = ceil($remaining / 3600); // Calculate remaining time in hours (rounded up)
        if ($hours_left === 1) {
            echo "⏳ 1 timme kvar";
        } else {
            echo "⏳ $hours_left timmar kvar";
        }
    } else {
        $hours_ago = -1 * floor($remaining / 3600); // Calculate elapsed time in hours (rounded down)
        if ($hours_ago > 48) {
            $days_ago = floor($hours_ago / 24);
            if ($days_ago === 1) {
                echo "⌛️ 1 dag försenad";
            } else {
                echo "<b>🐌 $days_ago dagar försenad</b>";
            }
        } else {
            if ($hours_ago === 1) {
                echo "⌛️ 1 timme försenad";
            } else {
                echo "⌛️ $hours_ago timmar försenad";
            }
        }
    }