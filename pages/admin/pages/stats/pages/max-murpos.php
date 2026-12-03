<?php
/**
 * Statistics for our special user Max Murpos.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
?>

<h1>📊 Max Murpos</h1>
<hr>
<p class="small">💡 Här ser du statistik för saker vi räddat från soprum.</p>

<?php
// Get the current year
$current_year = date('Y');

// Render dropdown and get the selected year
include_once LOOPIS_THEME_DIR . '/pages/admin/functions/stats_select_year.php';
$stats_selection = stats_select_year();
$selected_year = $stats_selection['selected_year'];
$days_passed = $stats_selection['days_passed'];
?>

<div class="columns"><div class="column1"><h3>Resultat</h3></div>
<div class="column2"><?php echo ($selected_year === 'all') ? '2024-' . $current_year : $selected_year; ?></div></div>
<hr>
<?php
// Get profile economy
$profile_economy = loopis_ledger_user_event_counts('66', $selected_year);
$count_submitted = intval($profile_economy['count_submitted']);
$count_given = intval($profile_economy['count_given']);
$given_percentage = ($count_submitted > 0) ? round(($count_given / $count_submitted) * 100) : 0;
?>

<div class="span-list">
<span class="mega-label">⬆ <?php echo $count_submitted; ?> saker upplagda</span><br>
<span class="mega-label">✅ <?php echo $count_given; ?> saker bortskänkta</span> <span class="small">♻ <?php echo $given_percentage; ?>%</span>
</div>