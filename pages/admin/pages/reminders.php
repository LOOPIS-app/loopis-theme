<?php
/**
 * Reminders page
 * 
 * Show items with more than 3 automatic mail reminders sent + buttons for sending sms reminders.
 * 
 * Reached on admin/?view=pages/reminders.php
 */

if (!defined('ABSPATH')) {
    exit;
}

// Extra functions - include FIRST before checking POST
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/reminder_symbols.php';
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/reminder_sms.php';

// Handle SMS reminder submission at the top level BEFORE rendering
function handle_sms_reminder_submission_global() {
    if (empty($_POST)) {
        return;
    }

    // Check all possible SMS button submissions
    $sms_buttons = array(
        'reminder_fetch_sms' => 'reminder_fetch_sms',
        'reminder_leave_sms' => 'reminder_leave_sms',
        'reminder_custom_sms' => 'reminder_custom_sms',
    );

    foreach ($_POST as $key => $value) {
        foreach ($sms_buttons as $button_prefix => $sms_function) {
            if (strpos($key, $button_prefix) === 0) {
                $post_id = str_replace($button_prefix, '', $key);
                if (!empty($post_id) && is_numeric($post_id)) {
                    // Get reminder count
                    if ($button_prefix === 'reminder_fetch_sms') {
                        $reminder_param = absint(get_post_meta($post_id, 'reminder_fetch', true));
                    } elseif ($button_prefix === 'reminder_leave_sms') {
                        $reminder_param = absint(get_post_meta($post_id, 'reminder_leave', true));
                    } else {
                        $reminder_param = absint(get_post_meta($post_id, 'reminder_fetch', true));
                    }
                    
                    $sms_url = call_user_func($sms_function, $reminder_param, $post_id);
                    if ($sms_url) {
                        // Encode the SMS URL for use in query parameter
                        $encoded_sms_url = base64_encode($sms_url);
                        wp_safe_redirect(add_query_arg('sms_url', $encoded_sms_url, add_query_arg('sms_sent', '1', $_SERVER['REQUEST_URI'])));
                    } else {
                        wp_safe_redirect(add_query_arg('sms_sent', '1', $_SERVER['REQUEST_URI']));
                    }
                    exit;
                }
            }
        }
    }
}

// Handle POST submission before any output
handle_sms_reminder_submission_global();

// If there's an SMS URL in the query parameter, output a script to open it
if (!empty($_GET['sms_url'])) {
    $sms_url = base64_decode(sanitize_text_field($_GET['sms_url']));
    if ($sms_url && strpos($sms_url, 'sms:') === 0) {
        echo '<script>
            window.location.href = ' . wp_json_encode($sms_url) . ';
            setTimeout(function() {
                window.location.href = ' . wp_json_encode(remove_query_arg(['sms_url', 'sms_sent'], $_SERVER['REQUEST_URI'])) . ';
            }, 500);
        </script>';
        exit;
    }
} elseif (isset($_GET['sms_sent']) && $_GET['sms_sent'] === '1') {
    // SMS was processed but returned null (no phone number)
    echo '<div style="background:#fee;padding:10px;margin:10px 0;border:1px solid #f00;">⚠️ Fel: Användaren har ingen telefonnummer registrerad.</div>';
}

?>

<h1>📱 Påminnelser</h1>
<hr>
<p class="small">💡 Långsamma överlämningar.</p>

<p>Här skickar du sms-påminnelser till användare som har fått 3 mail-påminnelser om att hämta/lämna.</p>

<div class="wrapped">
    <h5>📌 Instruktioner</h5>
    <hr>
    <p class="small">• Du kan vänta tills 5-7 dagar har gått innan du skickar sms.</p>
    <p class="small">• Kolla om användaren har skrivit en kommentar på annonsen innan du skickar!</p>
    <p class="small">• Om samma användare har flera saker att lämna/hämta räcker det att skicka ett sms.</p>
</div>

<?php
// Extra functions
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/reminder_symbols.php';
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/reminder_sms.php';

// Get current timestamp
$now_time = (new DateTime(current_time('mysql')))->getTimestamp();
?>

<!-- FETCH IN LOCKER -->
<?php
// args
$args = array( 
	'post_type' => 'post',
	'cat' => loopis_cat('locker'),
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key'     => 'reminder_fetch',
            'value'   => 3,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ),
    ),
);

// query
$the_query = new WP_Query( $args );
$count = $the_query->found_posts;
?>

<h3>⏹ Saker i skåpet</h3>
<div class="columns"><div class="column1">
↓ <?php echo $count; if ( $count == 1 ) { echo ' sak'; } else { echo ' saker'; } ?>
</div><div class="column2">
</div></div>
<hr>
<div class="post-list">

<?php if ($the_query->have_posts()) : ?>
    <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
        <?php
        $post_id = get_the_ID();
        $book_time = strtotime(get_post_meta($post_id, 'book_date', true));
        $locker_time = strtotime(get_post_meta($post_id, 'locker_date', true));
        $fetcher = get_post_meta($post_id, 'fetcher', true);
        if ($fetcher) { $fetcher_name = get_userdata($fetcher)->display_name; $fetcher_link = get_author_posts_url($fetcher); }
        $reminder_fetch = absint(get_post_meta($post_id, 'reminder_fetch', true)); ?>

        <div class="post-list-post" style="position:relative;" onclick="location.href='<?php the_permalink(); ?>';">
            <div class="post-list-post-thumbnail"><?php the_post_thumbnail('thumbnail'); ?></div>
            
            <!-- Send sms? -->
            <?php if ($reminder_fetch >= 3) : ?>
                <?php if (($now_time - $locker_time) > ($reminder_fetch + 1) * (24 * 3600)) : ?>
                    <form method="post" class="arb" action=""><button name="reminder_fetch_sms<?php echo $post_id; ?>" type="submit" class="notif-button small orange">📱</button></form>
                <?php endif; ?>
            <?php endif; ?>

            <div class="logg">
                <p><i class="fas fa-heart"></i><a href="<?php echo esc_url($fetcher_link); ?>"><?php echo $fetcher_name; ?></a> – <?php echo human_time_diff($book_time, $now_time); ?> sedan</p>
                <p><i class="fas fa-check-square"></i><?php echo get_the_author_posts_link(); ?> – <?php echo human_time_diff($locker_time, $now_time); ?> sedan</p>
                <p><i class="far fa-square"></i><a href="<?php echo esc_url($fetcher_link); ?>"><?php echo $fetcher_name; ?></a>... <?php include LOOPIS_THEME_DIR . '/templates/post/timer-fetch.php';?> <?php echo reminder_symbols($reminder_fetch); ?></p>
            </div><!--logg-->
        </div><!--post-list-post-->

    <?php endwhile; ?>
<?php else : ?>
    <p>💢 Inga försenade hämtningar.</p>
<?php endif; ?>

</div><!--post-list-->	

<?php wp_reset_postdata(); ?>


<!-- LEAVE IN LOCKER -->
 <?php
// args
$args = array( 
	'post_type' => 'post',
     'cat' => loopis_cat('booked'),
     'posts_per_page' => -1,
     'meta_query' => array(
        array(
            'key'     => 'reminder_leave',
            'value'   => 3,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ),
    ),
);

// query
$the_query = new WP_Query( $args );
$count = $the_query->found_posts; 
?>

<h3>💟 Saker på väg till skåpet</h3>
<div class="columns"><div class="column1">
↓ <?php echo $count; if ( $count == 1 ) { echo ' sak'; } else { echo ' saker'; } ?>
</div><div class="column2">
</div></div>
<hr>
<div class="post-list">
<?php if( $the_query->have_posts() ):
	while( $the_query->have_posts() ) : $the_query->the_post();
		$post_id = get_the_ID();
		$book_time = strtotime(get_post_meta($post_id, 'book_date', true));
		$author = get_post_field('post_author');
		$fetcher = get_post_meta($post_id, 'fetcher', true);
		if ($fetcher && $user = get_userdata($fetcher)) { $fetcher_name = $user->display_name; $fetcher_link = get_author_posts_url($fetcher);}
	    $reminder_leave = absint(get_post_meta($post_id, 'reminder_leave', true)); ?>

    <div class="post-list-post" style="position:relative;" onclick="location.href='<?php the_permalink(); ?>';">
        <div class="post-list-post-thumbnail"><?php the_post_thumbnail('thumbnail'); ?></div>

        <!-- Send sms? -->
        <?php if ($reminder_leave >= 3) : ?>
            <?php if (($now_time - $book_time) > ($reminder_leave + 1) * (24 * 3600)) : ?>
                <form method="post" class="arb" action=""><button name="reminder_leave_sms<?php echo $post_id; ?>" type="submit" class="notif-button small orange">📱</button></form>
            <?php endif; ?>
        <?php endif; ?>

    <div class="logg">
        <p><i class="fas fa-arrow-alt-circle-up"></i><?php echo get_the_author_posts_link(); ?> – <?php echo human_time_diff(get_the_time('U'), $now_time);?> sedan</p>		
        <p><i class="fas fa-heart"></i><a href="<?php echo esc_url($fetcher_link); ?>"><?php echo $fetcher_name; ?></a> – <?php echo human_time_diff($book_time, $now_time);?> sedan</p>
        <p><i class="far fa-square"></i><?php echo get_the_author_posts_link(); ?>... <?php include LOOPIS_THEME_DIR . '/templates/post/timer-locker.php';?> <?php echo reminder_symbols($reminder_leave); ?></p>
    </div><!--logg-->	
</div><!--post-list-post-->

    <?php endwhile; ?>
<?php else : ?>
		<p>💢 Inga försenade lämningar.</p>
<?php endif; ?>

</div><!--post-list-->	

<?php wp_reset_postdata(); ?>

<!-- CUSTOM LOCATION -->
 <?php
// args
$args = array( 
	'post_type' => 'post',
	'cat' => loopis_cat('booked_custom'),
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key'     => 'reminder_fetch',
            'value'   => 3,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ),
    ),
);

// query
$the_query = new WP_Query( $args );
$count = $the_query->found_posts;
?>

<h3>🗺️ Ska hämtas på annan adress</h3>
<div class="columns"><div class="column1">
↓ <?php echo $count; if ( $count == 1 ) { echo ' sak'; } else { echo ' saker'; } ?>
</div><div class="column2">
</div></div>
<hr>
<div class="post-list">

<?php if( $the_query->have_posts() ):
	while( $the_query->have_posts() ) : $the_query->the_post();
		$post_id = get_the_ID();
		$book_time = strtotime(get_post_meta($post_id, 'book_date', true));
		$author = get_post_field('post_author');
		$fetcher = get_post_meta($post_id, 'fetcher', true);
		if ($fetcher) { $fetcher_name = get_userdata($fetcher)->display_name; $fetcher_link = get_author_posts_url($fetcher);}
		$reminder_fetch = absint(get_post_meta($post_id, 'reminder_fetch', true)); ?>

    <div class="post-list-post" style="position:relative;" onclick="location.href='<?php the_permalink(); ?>';">
        <div class="post-list-post-thumbnail"><?php the_post_thumbnail('thumbnail'); ?></div>

        <!-- Send sms? -->
        <?php if ($reminder_fetch >= 3) : ?>
            <?php if (($now_time - $book_time) > ($reminder_fetch + 1) * (24 * 3600)) : ?>
                <form method="post" class="arb" action=""><button name="reminder_custom_sms<?php echo $post_id; ?>" type="submit" class="notif-button small orange">📱</button></form>
            <?php endif; ?>
        <?php endif; ?>

    <div class="logg">
        <p><i class="fas fa-arrow-alt-circle-up"></i><?php echo get_the_author_posts_link(); ?> – <?php echo human_time_diff(get_the_time('U'), $now_time);?> sedan</p>		
        <p><i class="fas fa-heart"></i><a href="<?php echo esc_url($fetcher_link); ?>"><?php echo $fetcher_name; ?></a> – <?php echo human_time_diff($book_time, $now_time);?> sedan</p>
    <p><i class="fas fa-mobile-alt"></i><a href="<?php echo esc_url($fetcher_link); ?>"><?php echo $fetcher_name; ?></a> ska hämta... <?php include LOOPIS_THEME_DIR . '/templates/post/timer-locker.php';?> <?php echo reminder_symbols($reminder_fetch); ?></p>
    </div><!--logg-->	
</div><!--post-list-post-->	
				
    <?php endwhile; ?>
<?php else : ?>
		<p>💢 Inga försenade hämtningar.</p>
<?php endif; ?>

</div><!--post-list-->	

<?php wp_reset_postdata(); ?>
