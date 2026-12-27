<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

$u = require_role(['barber']);

require_once dirname(__DIR__) . '/app/view.php';

$allowedTabs = ['dashboard', 'bookings', 'schedule', 'accounting'];
$tab = trim((string)($_GET['tab'] ?? 'dashboard'));

if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'dashboard';
}

manager_shell_start($u, 'لوحة الحلاق', $tab);
?>

<?php if ($tab === 'dashboard'): ?>
    <div class="panel">
        <h2>لوحتي</h2>
        <div id="stats" class="grid"></div>
    </div>
<?php elseif ($tab === 'bookings'): ?>
    <div class="panel">
        <h3>الحجوزات</h3>
        <div id="bookings"></div>
    </div>
<?php elseif ($tab === 'schedule'): ?>
    <div class="panel">
        <h3>الجدول الأسبوعي</h3>
        <div id="schedule"></div>
        <button class="btn btn-primary" id="save-schedule">حفظ الجدول</button>
    </div>
<?php elseif ($tab === 'accounting'): ?>
    <div class="panel">
        <h3>حسابات الحلاق</h3>
        <div id="accounting" class="grid"></div>
    </div>
<?php endif; ?>

<div id="toast" class="toast"></div>

<?php manager_shell_end('barber.js'); ?>