<?php
/**
 * Overview for admin pages
 *
 * Dynamic content of page-admin.php
 * Reached on /admin (this view is set as default)
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="columns">
    <div class="column1"><h1>🦀 Admin</h1></div>
    <div class="column2"></div>
</div>
<hr>
<p class="small">💡 Information och verktyg för <span class="small-label">👤<?php echo wp_get_current_user()->user_login; ?></span></p>

<!-- More panels-->
<h3>📌 Daglig koll</h3>
<hr>

<!-- Reminders -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/reminders', $admin_url) ); ?>'">
    <h6>⏰ Påminnelser</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/reminders.php'; ?></p>
</div>

<!-- Support -->
<div class="wrapped link" style="min-width:250px; max-width: 500px;" onclick="location.href='<?php echo get_home_url( null, '/support' ); ?>'">
    <h6>🛟 Support</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/support.php'; ?></p>
</div>

<!-- Comments -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/comments', $admin_url) ); ?>'">
    <h6>🗨 Kommentarer</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/comments-count.php'; ?></p>
</div>

<!-- Comments output-->
<?php include LOOPIS_THEME_DIR . '/pages/admin/panels/comments-output.php'; ?>
<?php include LOOPIS_THEME_DIR . '/pages/admin/panels/comments-output-actions.php'; ?>

<!-- Statistics-->
 <div class="columns">
    <div class="column1"><h6><h3>🤓 Siffror</h3></h6></div>
    <div class="column2"><a href='<?php echo esc_url( add_query_arg('view', 'pages/stats/overview', $admin_url) ); ?>'>→ Mer siffror</a></div>
</div>
<hr>

<!-- Week summary -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/stats/overview', $admin_url) ); ?>'">
    <h6>📊 Senaste veckan</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/stats.php'; ?></p>
</div>

<!-- Raffles -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/raffle', $admin_url) ); ?>'">
    <h6>🎲 Lottningar</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/raffle.php'; ?></p>
</div>

<!-- Transfers -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/transfers', $admin_url) ); ?>'">
    <h6><i class="fas fa-walking"></i> Överlämningar</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/transfers.php'; ?></p>
</div>

<!-- Locker traffic -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/stats/pages/traffic-locker', $admin_url) ); ?>'">
    <h6>🔐 Trafik i skåp</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/pages/stats/panels/traffic-locker.php'; ?></p>
</div>

<!-- App traffic -->
<div class="wrapped">
    <h6>📲 Trafik i app</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/pages/stats/panels/traffic-app.php'; ?></p>
</div>

<!-- Users -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/users', $admin_url) ); ?>'">
    <h6>👤 Användare</h6>
    <p><?php include LOOPIS_THEME_DIR . '/pages/admin/panels/users.php'; ?></p>
</div>


<!-- Tools -->
<h3>🛠 Verktyg</h3>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/search-post', $admin_url) ); ?>">🔍 Sök annons</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/search-member', $admin_url) ); ?>">👤 Sök användare</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/inventory', $admin_url) ); ?>">📋 Inventering</a></span> 
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/collage', $admin_url) ); ?>">🖼 Kollage</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/ledger', $admin_url) ); ?>">📕 Loggbok</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/tips', $admin_url) ); ?>">💡 Tips</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/mail', $admin_url) ); ?>">💌 Mail</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/access', $admin_url) ); ?>">🚧 Tillgång</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/settings', $admin_url) ); ?>">⚙️ Inställningar</a></span>
</div>

<!-- Webmaster Section -->
<?php if ( current_user_can('manage_options') ) : ?>
<div class="admin-block">
<h6>😈 Webmaster</h6>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="https://loopis.app/12845/?p=X">🎁 URL för post_id X</a></span>
    <span class="mega-link"><a href="https://loopis.app/12845/?author=X">👤 URL för user_id X</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( admin_url() )?>">👩‍💻 Gå till WP-admin</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'webmaster/test', $admin_url) ); ?>">💣 Testsida</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'webmaster/settings', $admin_url) ); ?>">⚙️ Inställningar</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/email-list', $admin_url) ); ?>">✉ Epost-adresser</a></span>
</div>

</div>
<?php endif; ?>