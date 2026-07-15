<?php
// $active should be set by the including page: home | services | portfolio | contact
$active = $active ?? '';
function navClass($key,$active){ return $key === $active ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle).' | ' : '' ?>د. محمد جودة | Dr. Goda — استوديو التصميم الإبداعي</title>
<meta name="description" content="بورتفوليو د. محمد جودة — تصميم هوية بصرية، شعارات ثلاثية الأبعاد، محتوى سوشيال ميديا، وحلول رقمية بالذكاء الاصطناعي.">
<link rel="icon" href="assets/logo/logo.webp">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <div class="nav-inner">
    <a href="index.php" class="brand">
      <img src="assets/logo/logo.webp" alt="شعار د. محمد جودة">
      <span>DR.GODA</span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="<?= navClass('home',$active) ?>">الرئيسية</a></li>
      <li><a href="services.php" class="<?= navClass('services',$active) ?>">الخدمات</a></li>
      <li><a href="portfolio.php" class="<?= navClass('portfolio',$active) ?>">الأعمال</a></li>
      <li><a href="index.php#about" >من نحن</a></li>
      <li><a href="contact.php" class="<?= navClass('contact',$active) ?>">تواصل معنا</a></li>
    </ul>
    <div class="nav-cta">
      <a class="btn btn-gold" href="https://wa.me/201125549492" target="_blank" rel="noopener">
        <span class="txt">واتساب</span> 📞
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="فتح القائمة">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
