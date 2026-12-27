<?php
declare(strict_types=1);

require_once dirname(__DIR__).'/app/bootstrap.php';

/* السماح فقط لمدير النظام والمدير الأعلى بالدخول */
$u=require_role(['admin','super_admin']);
require_once dirname(__DIR__).'/app/view.php';

/* تحديد التبويبات المسموحة ورفض أي قيمة غير معروفة */
$allowedTabs=['dashboard','users','salons','bookings','resets','trash'];
$tab=trim((string)($_GET['tab']??'dashboard'));
if (!in_array($tab,$allowedTabs,true)) $tab='dashboard';

/* إنشاء هيكل لوحة الإدارة والقائمة حسب الدور */
manager_shell_start($u,'الإدارة العامة',$tab);
?>

<?php if ($tab==='dashboard'): ?>
<div class="panel">
    <h2>لوحة الإدارة</h2>
    <!-- تحميل الإحصائيات من admin.js -->
    <div id="stats" class="grid"></div>
</div>

<?php elseif ($tab==='users'): ?>
<div class="panel">
    <h3>المستخدمون</h3>
    <!-- فتح نافذة إضافة مستخدم جديد -->
    <div class="actions"><button class="btn btn-primary" id="new-user">إضافة مستخدم</button></div>
    <!-- عرض المستخدمين النشطين -->
    <div id="users"></div>
</div>

<?php elseif ($tab==='salons'): ?>
<div class="panel">
    <h3>الصوالين</h3>
    <!-- فتح نافذة إضافة صالون جديد -->
    <div class="actions"><button class="btn btn-primary" id="new-salon">إضافة صالون</button></div>
    <!-- عرض قائمة الصوالين -->
    <div id="salons"></div>
</div>

<?php elseif ($tab==='bookings'): ?>
<div class="panel">
    <h3>الحجوزات</h3>
    <!-- تحميل الحجوزات يتم من خلال admin.js -->
    <div id="bookings"></div>
</div>

<?php elseif ($tab==='resets'): ?>
<div class="panel">
    <h3>طلبات استعادة كلمات المرور</h3>
    <!-- تحميل طلبات الاستعادة من API -->
    <div id="resets"></div>
</div>

<?php elseif ($tab==='trash'): ?>
<div class="panel">
    <h3>سلة المهملات</h3>
    <!-- عرض الحسابات المحذوفة مؤقتاً مع خيارات الاستعادة والحذف النهائي -->
    <div id="trash-users"></div>
</div>
<?php endif; ?>

<!-- عرض رسائل النجاح والأخطاء وفتح نافذة الإضافة والتعديل -->
<div id="toast" class="toast"></div>
<dialog id="editor"><form method="dialog" class="panel" id="editor-form"></form></dialog>

<?php manager_shell_end('admin.js'); ?>