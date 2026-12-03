<?php
/**
 * Show statistics for comments in admin dashboard
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Set timespan
$timespan = gmdate('Y-m-d H:i:s', strtotime('-24 hours'));

// Get all comments from the last 24 hours
$comment_count = $wpdb->get_var(
    $wpdb->prepare(
        "SELECT COUNT(*) 
         FROM {$wpdb->comments}
         WHERE comment_date_gmt >= %s
           AND LEFT(comment_content, 2) != '<p'",
        $timespan
    )
);

// Get action comments from the last 24 hours
$actions_count = $wpdb->get_var(
    $wpdb->prepare(
        "SELECT COUNT(*)
         FROM {$wpdb->comments}
         WHERE comment_date_gmt >= %s
           AND LEFT(comment_content, 2) = '<p'",
        $timespan
    )
);


// Output
echo '↓ Senaste dygnet';
echo '<hr>';
if ($comment_count == 0) {
    echo '🗣️ 0 kommentarer';
} else {
    echo '<b>🗣️ ' . $comment_count;
    if ($comment_count == 1) {
        echo ' kommentar';
    } else {
        echo ' kommentarer';
    }
    echo '</b>';
}

echo '<br>';

if ($actions_count == 0) {
    echo '♻️ 0 händelser';
} else {
    echo '♻️ ' . $actions_count;
    if ($actions_count == 1) {
        echo ' händelse';
    } else {
        echo ' händelser';
    }
}