<?php
/**
 * Time to send reminders?
 * 
 * Output the count for posts where it's time to send an sms.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Extra functions
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/reminder_sms_count.php';

// Get the count of posts where it's time to send an sms and late reminders.
$reminder_counts = reminder_sms_count();
$sms_count = $reminder_counts['sms_count'];
$late_count = $reminder_counts['late_count'];

// Output
echo '↓ Sena överlämningar';
echo '<hr>';
if ($late_count == 0) {
    echo '✅ 0 försenade överlämningar';
} else {
    echo '🔔 ' . $late_count . ' försenade överlämningar';
}

echo '<br>';

if ($sms_count == 0) {
    echo '✅ 0 sms att skicka';
} else {
    echo '<b>📱 ' . $sms_count . ' sms att skicka</b>';
}
