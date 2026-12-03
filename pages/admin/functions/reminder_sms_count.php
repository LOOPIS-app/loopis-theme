<?php
/**
 * Count posts with SMS reminders needed and posts with 3+ reminders total.
 *
 * Returns an array with two counts:
 * - sms_count: Posts where it's time to send an SMS reminder (3+ reminders sent + enough days passed)
 * - late_count: Posts with 3 or more reminders sent (regardless of timing)
 *
 * The sms_count result is cached for 1 hour in the transient 'loopis_reminder_sms_count'.
 * Cleared when an sms reminder is sent, see reminder_sms.php.
 *
 * @return array Array with keys 'sms_count' and 'late_count'
 */
function reminder_sms_count(): array {

    // Check if old integer cache exists and clear it
    $cached = get_transient('loopis_reminder_sms_count');
    if ($cached !== false && !is_array($cached)) {
        delete_transient('loopis_reminder_sms_count');
        $cached = false;
    }

    // Return cached array if available
    if ($cached !== false) {
        return (array) $cached;
    }

    // Get current timestamp
    $now_time = (new DateTime(current_time('mysql')))->getTimestamp();

    // Each list: category, reminder meta key, and the date meta key the sms timing is based on
    $reminder_lists = array(
        array('cat' => loopis_cat('locker'),        'reminder' => 'reminder_fetch', 'date' => 'locker_date'),
        array('cat' => loopis_cat('booked'),        'reminder' => 'reminder_leave', 'date' => 'book_date'),
        array('cat' => loopis_cat('booked_custom'), 'reminder' => 'reminder_fetch', 'date' => 'book_date'),
    );

    $sms_count = 0;
    $late_count = 0;

    foreach ($reminder_lists as $list) {

        // Posts with 3 or more reminders sent
        $the_query = new WP_Query(array(
            'post_type'      => 'post',
            'cat'            => $list['cat'],
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
            'meta_query'     => array(
                array(
                    'key'     => $list['reminder'],
                    'value'   => 3,
                    'type'    => 'NUMERIC',
                    'compare' => '>=',
                ),
            ),
        ));

        // Count posts and check timing for sms
        foreach ($the_query->posts as $post_id) {
            $late_count++;

            $date_time = strtotime((string) get_post_meta($post_id, $list['date'], true));
            if (!$date_time) { continue; } // Skip missing or invalid date

            $reminder = absint(get_post_meta($post_id, $list['reminder'], true));
            if (($now_time - $date_time) > ($reminder + 1) * DAY_IN_SECONDS) {
                $sms_count++;
            }
        }
    }

    $result = array('sms_count' => $sms_count, 'late_count' => $late_count);
    set_transient('loopis_reminder_sms_count', $result, HOUR_IN_SECONDS);

    return $result;
}
