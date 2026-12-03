<?php
/**
 * Comments overview page
 * 
 * Displays comment content, author, and associated post
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<?php $admin_url = home_url('/admin/'); ?>

<h1>🗨 Kommentarer</h1>
<hr>
<p class="small">💡 Senaste 50 kommentarer och händelser.</p>

<?php
// Enqueue tabs script
wp_enqueue_script('loopis-tabs', get_template_directory_uri() . '/assets/js/tabs.js', array(), '1.0.0', true);

// Query latest 50 manual comments (not starting with <p)
global $wpdb;
$comments_manual = $wpdb->get_results(
    "SELECT comment_ID, comment_content, comment_post_ID, comment_date, comment_author
     FROM {$wpdb->comments}
     WHERE comment_approved = '1'
       AND comment_content NOT LIKE '<p%'
     ORDER BY comment_date_gmt DESC
     LIMIT 50"
);
$count_manual = count($comments_manual);

// Query latest 50 automatic comments (starting with <p)
$comments_auto = $wpdb->get_results(
    "SELECT comment_ID, comment_content, comment_post_ID, comment_date, comment_author
     FROM {$wpdb->comments}
     WHERE comment_approved = '1'
       AND comment_content LIKE '<p%'
     ORDER BY comment_date_gmt DESC
     LIMIT 50"
);
$count_auto = count($comments_auto);
?>


<!-- Tab Navigation -->
<div class="tab-nav">
    <nav class="tab-navbar">
        <a href="#" class="tab-link" data-tab="tab-manual">🗣️</a>
        <a href="#" class="tab-link" data-tab="tab-automatic">♻️</a>
    </nav>
</div>

<!-- Tab Content -->
<div class="tab-content">

    <!-- Manual comments -->
    <div id="tab-manual" class="tab-panel">
        
    <h3>🗣️ Kommentarer</h3>
    <div class="columns">
    <div class="column1">↓ <?php echo $count_manual; ?> kommentarer</div>
    <div class="column2 small">💡 Senaste överst</div>
    </div>
    <hr>

    <div class="post-list">
        <?php if (!empty($comments_manual)) : ?>
            <?php foreach ($comments_manual as $comment) : ?>
                <div class="post-list-post">
                    <a href="<?php echo esc_url(get_post_permalink($comment->comment_post_ID)); ?>">
                        <div class="post-list-post-thumbnail">
                            <?php echo get_the_post_thumbnail($comment->comment_post_ID, 'thumbnail'); ?>
                        </div>
                        <div class="post-list-post-comment">
                            <p>
                                <?php
                                $comment_content = $comment->comment_content;
                                // Remove links in comments
                                $comment_content = preg_replace('/<a\b[^>]+>/', '<span>', $comment_content);
                                $comment_content = preg_replace('/<\/a>/', '</span>', $comment_content);
                                echo wp_kses_post($comment_content);
                                ?>
                            </p>
                        </div>
                        <div class="post-list-post-meta">
                            <?php echo get_comment_author_link($comment); ?> → <?php echo esc_html(get_the_title($comment->comment_post_ID)); ?>
                            <span class="right">
                                <i class="far fa-comment"></i><?php echo human_time_diff(strtotime($comment->comment_date), current_time('timestamp')); ?> sen
                            </span>
                        </div>
                    </a>
                </div><!--post-list-post-->
            <?php endforeach; ?>
        <?php else : ?>
            <p>💢 Inga manuella kommentarer.</p>
        <?php endif; ?>
    </div><!--post-list-->

    </div><!--tab-panel-->

    <!-- Automatic comments -->
    <div id="tab-automatic" class="tab-panel">
        
    <h3>♻️ Händelser</h3>
    <div class="columns">
    <div class="column1">↓ <?php echo $count_auto; ?> händelser</div>
    <div class="column2 small">💡 Senaste överst</div>
    </div>
    <hr>

    <div class="post-list">
        <?php if (!empty($comments_auto)) : ?>
            <?php foreach ($comments_auto as $comment) : ?>
                <div class="post-list-post">
                    <a href="<?php echo esc_url(get_post_permalink($comment->comment_post_ID)); ?>">
                        <div class="post-list-post-thumbnail">
                            <?php echo get_the_post_thumbnail($comment->comment_post_ID, 'thumbnail'); ?>
                        </div>
                        <div class="post-list-post-comment">
                            <p>
                                <?php
                                $comment_content = $comment->comment_content;
                                // Remove links in comments
                                $comment_content = preg_replace('/<a\b[^>]+>/', '<span>', $comment_content);
                                $comment_content = preg_replace('/<\/a>/', '</span>', $comment_content);
                                echo wp_kses_post($comment_content);
                                ?>
                            </p>
                        </div>
                        <div class="post-list-post-meta">
                            <?php echo get_comment_author_link($comment); ?> → <?php echo esc_html(get_the_title($comment->comment_post_ID)); ?>
                            <span class="right">
                                <i class="far fa-comment"></i><?php echo human_time_diff(strtotime($comment->comment_date), current_time('timestamp')); ?> sen
                            </span>
                        </div>
                    </a>
                </div><!--post-list-post-->
            <?php endforeach; ?>
        <?php else : ?>
            <p>💢 Inga automatiska kommentarer.</p>
        <?php endif; ?>
    </div><!--post-list-->


</div><!--tab-panel-->
</div><!--tab-content-->

<!-- Mention script -->
<script src="<?php echo LOOPIS_THEME_URI; ?>/assets/js/mentions-show-list.js"></script>
