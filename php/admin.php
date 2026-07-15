<?php
session_start();
require __DIR__.'/config.php';

// --- Login handling ---
if(isset($_POST['login_password'])){
  if($_POST['login_password'] === ADMIN_PASSWORD){
    $_SESSION['is_admin'] = true;
  } else {
    $loginError = 'كلمة المرور غير صحيحة';
  }
}
if(isset($_GET['logout'])){
  session_destroy();
  header('Location: admin.php');
  exit;
}

$isAdmin = !empty($_SESSION['is_admin']);

// --- Actions (mark read / delete) ---
if($isAdmin){
  $pdo = getDB();
  if(isset($_GET['mark_read'])){
    $stmt = $pdo->prepare('UPDATE contacts SET is_read = 1 WHERE id = ?');
    $stmt->execute([(int)$_GET['mark_read']]);
    header('Location: admin.php'); exit;
  }
  if(isset($_GET['delete'])){
    $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: admin.php'); exit;
  }
  $rows = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة التحكم | DR.GODA</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php if(!$isAdmin): ?>
  <div class="login-box">
    <h2 style="color:var(--gold-light);margin-top:0;">دخول لوحة التحكم</h2>
    <?php if(!empty($loginError)): ?><p style="color:#f0a0a0;"><?= $loginError ?></p><?php endif; ?>
    <form method="post" class="field">
      <label for="login_password">كلمة المرور</label>
      <input type="password" name="login_password" id="login_password" required style="width:100%;padding:12px;border-radius:10px;border:1px solid var(--line);background:var(--black);color:var(--ivory);margin-bottom:16px;">
      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">دخول</button>
    </form>
  </div>
<?php else: ?>
  <div class="admin-wrap">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;flex-wrap:wrap;gap:12px;">
      <h2 style="color:var(--gold-light);margin:0;">طلبات التواصل (<?= count($rows) ?>)</h2>
      <a href="?logout=1" class="btn btn-outline">تسجيل الخروج</a>
    </div>

    <?php if(empty($rows)): ?>
      <p style="color:var(--muted);">لا توجد طلبات حتى الآن.</p>
    <?php else: ?>
    <div style="overflow-x:auto;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>الحالة</th><th>الاسم</th><th>الهاتف</th><th>البريد</th><th>الخدمة</th><th>الرسالة</th><th>التاريخ</th><th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
        <tr class="<?= $r['is_read'] ? '' : 'unread' ?>">
          <td><span class="pill <?= $r['is_read']?'':'new' ?>"><?= $r['is_read'] ? 'مقروء' : 'جديد' ?></span></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['phone']) ?></td>
          <td><?= htmlspecialchars($r['email'] ?: '—') ?></td>
          <td><?= htmlspecialchars($r['service_type'] ?: '—') ?></td>
          <td style="max-width:260px;white-space:normal;"><?= nl2br(htmlspecialchars($r['message'])) ?></td>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
          <td style="white-space:nowrap;">
            <?php if(!$r['is_read']): ?><a href="?mark_read=<?= $r['id'] ?>" style="color:var(--gold-light);">تعليم كمقروء</a><br><?php endif; ?>
            <a href="?delete=<?= $r['id'] ?>" onclick="return confirm('تأكيد حذف الطلب؟');" style="color:#f0a0a0;">حذف</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

</body>
</html>
