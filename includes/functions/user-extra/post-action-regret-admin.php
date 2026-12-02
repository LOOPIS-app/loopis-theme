<?php
/**
 * Post handling functions for admin.
 *
 * Included where needed.
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * ADMIN: REGRET
 * Admin clicks regret on booked post
 */
function admin_action_fetcher_regret(int $post_id) {
	loopis_get_mail();
	// Set variables
	$fetcher = get_post_meta($post_id, 'fetcher', true);
	$fetcher_name = get_userdata($fetcher)->display_name; 
	$author = get_post_field( 'post_author', $post_id );
	$timestamp = current_time('Y-m-d H:i:s');

	// Update ledger
	loopis_ledger_add_post('cancelled', $fetcher, $post_id,['timestamp' => $timestamp, 'type'=>'regret']);

	// Count queue
	$queue = get_post_meta($post_id, 'queue', true);
	if (!empty($queue)) { $queue_count = count($queue);
	} else { $queue_count = 0; }

	// Get locker code
    $locker_code = get_locker_code();
		
	// Change post meta
	update_post_meta($post_id,'fetcher', null);
	update_post_meta($post_id,'book_date', null);

	// Leave comment by current user
	add_comment ('<p class="regret">🐌 Mottagaren har inte reagerat på påminnelser om att hämta. <br>🦀 Admin tolkar det som att <span> @' . $fetcher_name . '</span> har ångrat sig.</p>', $post_id );
	
	// No queue
	if ($queue_count == 0) {
	
	// Send notification from LOOPIS to author	
	send_admin_notification_email('💔 ' . $fetcher_name . ' har ångrat sig och ingen stod i kö. <br>⏳ Du får behålla tills vidare @' . get_the_author() , $post_id, 2, $author); 
	
	// Leave comment by LOOPIS
	add_admin_comment ('<p class="unremove">🟢 Tillgänglig för andra att paxa. <br>⏳ Du får behålla tills vidare <span>🔔' . get_the_author() . '</span></p>', $post_id, 2); 
		
	// Set category
	wp_set_object_terms( $post_id, null, 'category' ); 
	wp_set_object_terms( $post_id, 'old', 'category' );
	}
	
	// Queue exists
	if ($queue_count > 0) {
	
	// Pick next in queue
	$fetcher = $queue[0];							// Pick first user ID in queue
	array_shift($queue);   							// Remove first user ID from queue
	update_post_meta($post_id, 'queue', $queue); 	// Update queue
	
	// Change post meta & variables
	update_post_meta($post_id,'fetcher', $fetcher);
	update_post_meta($post_id,'book_date', $timestamp);
	$fetcher_name = get_userdata($fetcher)->display_name;
	
	// Update ledger
	loopis_ledger_add_post('booked', $fetcher, $post_id, ['timestamp' => $timestamp]);
	
	// Category is 'booked'
	if (has_category( 'booked', $post_id)) {
	
	// Send notification from LOOPIS to fetcher
	send_admin_notification_email('💔 Mottagaren har ångrat sig och... <br>❤ Du stod först i kön @' . $fetcher_name . ' ! <br>⌛ Du får ett meddelanden när du kan hämta i skåpet.', $post_id, 2, $fetcher); 
	
	// Send notification from LOOPIS to author	
	send_admin_notification_email('💔 Mottagaren har ångrat sig men... <br>❤ ' . $fetcher_name . ' stod i kö och har nu paxat! <br>⌛ Lämna gärna i skåpet inom 24 timmar @' . get_the_author() . '.<br>🔓 Kod till skåpet: <b>' . $locker_code . '</b>', $post_id, 2, $author);
	
	// Leave comment by LOOPIS
	add_admin_comment ('<p class="book">❤ Paxad av <span>🔔' . $fetcher_name . '</span> som stod först i kön. <br>⌛ Du får ett meddelanden när du kan hämta i skåpet.</p>', $post_id, 2); 
	}
		
	// Category is 'booked_custom'
	if (has_category( 'booked_custom', $post_id)) {
	
	// Get variables
	$author_name = get_the_author_meta('first_name');
	$author_phone = get_the_author_meta('wpum_phone');
	$location = get_post_meta($post_id, 'location', true);
		
	// Send notification from LOOPIS to fetcher
	send_admin_notification_email('💔 Mottagaren har ångrat sig och... <br>❤ Du stod först i kön @' . $fetcher_name . '! <br>📲 Du ska nu skicka ett sms till ' .$author_name. ' på ' .$author_phone. ' för att komma överens om hämtning på ' .$location. '.', $post_id, 2, $fetcher);
	
	// Send notification from LOOPIS to author	
	send_admin_notification_email('💔 Mottagaren har ångrat sig men... <br>❤ ' . $fetcher_name . ' stod i kö och har nu paxat! <br>⌛ ' . $fetcher_name . ' ska nu skicka ett sms till dig för att komma överens om hämtning på ' . $location . ' @' . get_the_author() . '.', $post_id, 2, $author); 
	
	// Leave comment by LOOPIS
	add_admin_comment ('<p class="book">❤ Paxad av <span>🔔' . $fetcher_name . '</span> som stod först i kön. <br>📱 Du ska nu skicka ett sms till <span>🔔'.$author_name.'</span> för att komma överens om hämtning.</p>', $post_id, 2 );
	}
	
	// Already in locker?
	if (has_category( 'locker', $post_id)) {
	
	// Change post meta
	update_post_meta($post_id,'locker_date', current_time('Y-m-d H:i:s'));
	
	// Send notification from LOOPIS to fetcher
	send_admin_notification_email('💔 Mottagaren har ångrat sig och... <br>❤ Du stod först i kön @' . $fetcher_name . ' ! <br>⌛ Du  bör hämta i skåpet inom 24 timmar. <br>🔓 Kod till skåpet: <b>' . $locker_code . '</b>', $post_id, 2, $fetcher); 
	
	// Leave comment by LOOPIS
	add_admin_comment('<p class="book">💔 Mottagaren har ångrat sig men... <br>❤ ' . $fetcher_name . ' stod i kö och har nu paxat!</p>', $post_id, 2); 
	} 
		
	}
	
	// Refresh page
    refresh_page();
}