<?php
/**
 * Admin functions for sending sms reminders.
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}


// Get first name of the admin sending the sms, for signing
function reminder_sms_sender_name(): string {
    return wp_get_current_user()->first_name;
}

/** REMINDER: DELIVER */
// Post booked for locker fetching
function reminder_leave_sms(int $reminder_leave, int $post_id) {
    // Check if the reminder leave count is 3
    if ($reminder_leave == 3) {
        // Prepare SMS
        $author = get_post_field('post_author', $post_id);
		$author_name = get_userdata($author)->display_name;
        $book_time = strtotime(get_post_meta($post_id, 'book_date', true));
        $now_time = (new DateTime(current_time('mysql')))->getTimestamp();
        $time_difference = $now_time - $book_time;
        $days = floor($time_difference / (24 * 3600));
        $phone = get_the_author_meta('wpum_phone', $author);
        
        if (!$phone) {
            error_log('WARNING: No phone number found for user ' . $author . ' on post ' . $post_id);
            return null;
        }
        
        $name = get_userdata($author)->first_name;
        $link = get_the_permalink($post_id);
        $firstname = reminder_sms_sender_name();
        $message = "Hej $name!\nHar du sett våra påminnelser om att lämna i skåpet? Det har gått $days dagar nu.\n💚 $firstname \n admin på LOOPIS\n\n$link";

        // Encode the message for URL and replace '+' with '%20'
        $message_encoded = str_replace('+', '%20', urlencode($message));

        // Add admin comment
        add_comment('<p class="reminder">💡 Påminnelse skickad via sms till <span>📱' . $author_name . '</span><br>💚 Admin</p>', $post_id);

        // Increase number
        update_post_meta($post_id,'reminder_leave', $reminder_leave + 1);
        delete_transient('loopis_reminder_sms_count'); // Refresh count on admin start

        // Return the SMS URL
        return "sms:$phone?body=$message_encoded";
    } else { 
        $author = get_post_field('post_author', $post_id);
		$phone = get_the_author_meta('wpum_phone', $author);
		
		if (!$phone) {
            error_log('WARNING: No phone number found for user ' . $author . ' on post ' . $post_id);
            return null;
        }
		
		$name = get_userdata($author)->first_name;
		$message = "Hej igen $name!\n";
		$message_encoded = str_replace('+', '%20', urlencode($message));
		return "sms:$phone?body=$message_encoded";
	}
	return null;
}

/** REMINDER: FETCH */
// Post delivered for locker fetching
function reminder_fetch_sms(int $reminder_fetch, int $post_id) {
    // Check if the reminder fetch count is 3
    if ($reminder_fetch == 3) {
        // Prepare SMS
        $fetcher = get_post_meta($post_id, 'fetcher', true);
		$fetcher_name = get_userdata($fetcher)->display_name;
        $locker_time = strtotime(get_post_meta($post_id, 'locker_date', true));
		$now_time = (new DateTime(current_time('mysql')))->getTimestamp();
        $time_difference = $now_time - $locker_time;
        $days = floor($time_difference / (24 * 3600));
        $phone = get_the_author_meta('wpum_phone', $fetcher);
        
        if (empty($phone) || $phone === false || $phone === '') {
            error_log('WARNING: No phone number found for user ' . $fetcher . ' on post ' . $post_id);
            return null;
        }
        
        $name = get_userdata($fetcher)->first_name;
        $link = get_the_permalink($post_id);
        $firstname = reminder_sms_sender_name();
        $message = "Hej $name!\nHar du sett våra påminnelser om att hämta i skåpet? Det har gått $days dagar nu.\n💚 $firstname \n admin på LOOPIS\n\n$link";
        
        // Encode the message for URL and replace '+' with '%20'
        $message_encoded = str_replace('+', '%20', urlencode($message));

        // Add admin comment
        add_comment('<p class="reminder">💡 Påminnelse skickad via sms till <span>📱' . $fetcher_name . '</span><br>💚 Admin</p>', $post_id);

        // Increase number
        update_post_meta($post_id,'reminder_fetch', $reminder_fetch + 1);
        delete_transient('loopis_reminder_sms_count'); // Refresh count on admin start

        // Return the SMS URL
        return "sms:$phone?body=$message_encoded";
    } else { 
		$fetcher = get_post_meta($post_id, 'fetcher', true);
		$name = get_userdata($fetcher)->first_name;
		$phone = get_the_author_meta('wpum_phone', $fetcher);
		
		if (!$phone) {
            error_log('WARNING: No phone number found for user ' . $fetcher . ' on post ' . $post_id);
            return null;
        }
		
		$message = "Hej igen $name!\n";
		$message_encoded = str_replace('+', '%20', urlencode($message));
		return "sms:$phone?body=$message_encoded";
	}
	return null;
}

/** REMINDER: CUSTOM */
// Post booked for custom location fetching
function reminder_custom_sms(int $reminder_fetch, int $post_id) {
    // Check if the reminder fetch count is 3
    if ($reminder_fetch == 3) {
        // Prepare SMS
        $fetcher = get_post_meta($post_id, 'fetcher',true);
		$fetcher_name = get_userdata($fetcher)->display_name;
        $book_time = strtotime(get_post_meta($post_id, 'book_date',true));
		$now_time = (new DateTime(current_time('mysql')))->getTimestamp();
        $time_difference = $now_time - $book_time;
        $days = floor($time_difference / (24 * 3600));
        $phone = get_the_author_meta('wpum_phone', $fetcher);
        
        if (!$phone) {
            error_log('WARNING: No phone number found for user ' . $fetcher . ' on post ' . $post_id);
            return null;
        }
        
        $name = get_userdata($fetcher)->first_name;
		$location = get_post_meta($post_id, 'location', true);
        $link = get_the_permalink($post_id);
        $firstname = reminder_sms_sender_name();
        $message = "Hej $name!\nHur går det med hämtningen på $location? Det har gått $days dagar nu.\n💚 $firstname\nAdmin på LOOPIS\n\n$link";
        
        // Encode the message for URL and replace '+' with '%20'
        $message_encoded = str_replace('+', '%20', urlencode($message));

        // Add admin comment
        add_comment('<p class="reminder">💡 Påminnelse skickad via sms till <span>📱' . $fetcher_name . '</span><br>💚 Admin</p>', $post_id);

        // Increase number
        update_post_meta($post_id,'reminder_fetch', $reminder_fetch + 1);
        delete_transient('loopis_reminder_sms_count'); // Refresh count on admin start

        // Return the SMS URL
        return "sms:$phone?body=$message_encoded";
    } else { 
		$fetcher = get_post_meta($post_id, 'fetcher',true);
		$phone = get_the_author_meta('wpum_phone', $fetcher);
		
		if (!$phone) {
            error_log('WARNING: No phone number found for user ' . $fetcher . ' on post ' . $post_id);
            return null;
        }
		
		$name = get_userdata($fetcher)->first_name;
		$message = "Hej igen $name!\n";
		$message_encoded = str_replace('+', '%20', urlencode($message));
		return "sms:$phone?body=$message_encoded";
	}
	return null;
}