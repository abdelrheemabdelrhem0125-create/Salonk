<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

$u = require_role(['salon_admin']);

require_once dirname(__DIR__) . '/app/view.php';

$allowedTabs = [
    'dashboard',
    'people',
    'services',
    'tools',
    'finance',
    'trash',
];

$tab = trim((string)($_GET['tab'] ?? 'dashboard'));

if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'dashboard';
}

manager_shell_start($u, 'إدارة الصالون', $tab);
?><?php if ($tab === 'dashboard'): ?><div class="panel">
    <h2>لوحة مدير الصالون</h2><div id="stats" class="grid"></div>

</div><?php elseif ($tab === 'people'): ?><div class="panel">
    <h3>الحلاقون</h3><div class="actions">
    <button class="btn btn-primary" id="new-barber">
        إضافة حلاق
    </button>
</div>

<div id="barbers"></div>

</div><?php elseif ($tab === 'services'): ?><div class="panel">
    <h3>الخدمات</h3><div class="actions">
    <button class="btn btn-primary" id="new-service">
        إضافة خدمة
    </button>
</div>

<div id="services"></div>

</div><?php elseif ($tab === 'tools'): ?><div class="panel">
    <h3>الأدوات</h3><div class="actions">
    <button class="btn btn-primary" id="new-tool">
        إضافة أداة
    </button>
</div>

<div id="tools"></div>

</div><?php elseif ($tab === 'finance'): ?><div class="panel">
    <h3>النسب والأرصدة</h3><div id="finance"></div>

</div><?php elseif ($tab === 'trash'): ?><div class="panel">
    <h3>سلة المهملات</h3><div id="trash-users"></div>

</div><?php endif; ?><div id="toast" class="toast"></div><dialog id="editor">
    <form class="panel" id="editor-form"></form>
</dialog><?php manager_shell_end('salon.js'); ?>