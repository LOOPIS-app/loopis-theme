<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php $admin_url = home_url('/admin/'); ?>

<h1>📊 Statistik</h1>
<hr>
<p class="small">💡 Välj vilken statistik du vill se.</p>

<!-- Ads -->
<h3>🎁 Annonser</h3>
<hr>
<div class="span-list">
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/posts'), $admin_url) ); ?>">🎁 Annonser</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/charts'), $admin_url) ); ?>">📈 Diagram</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/stats/pages/categories', $admin_url) ); ?>">🚦 Kategorier</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/tags'), $admin_url) ); ?>">#⃣ Taggar</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/stats/pages/archived', $admin_url) ); ?>">🕸 Inaktiva</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/current'), $admin_url) ); ?>">⌚ Just nu</a></span>
<br>
<h3>👤 Användare</h3>
<hr>
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/users'), $admin_url) ); ?>">👤 Användare</a></span><br>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/highscore'), $admin_url) ); ?>">🥇 Topplistor</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/demography'), $admin_url) ); ?>">👯 Demografi</a></span>
<span class="big-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/max-murpos'), $admin_url) ); ?>">🕵 Max Murpos</a></span>
<br>
<h3>🛠️ Övrigt</h3>
<hr>
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/admin'), $admin_url) ); ?>"><img src="<?php echo LOOPIS_THEME_URI; ?>/assets/img/admin.png" alt="Admin" class="symbol"> Admin</a></span>
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/weekly'), $admin_url) ); ?>">✉ Veckobrev</a></span>
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/yearly'), $admin_url) ); ?>">🎆 Wrapped</a></span>
</div>
