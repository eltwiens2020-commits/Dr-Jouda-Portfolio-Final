<?php
$active = 'home';
$pageTitle = 'الرئيسية';
require __DIR__.'/partials/data.php';
require __DIR__.'/partials/header.php';

$gallery = getGalleryImages($categories);
$featured = array_slice($gallery, 0, 8);
?>

<section class="hero">
  <div class="lattice-bg"></div>
  <div class="hero-inner">
    <img src="assets/logo/logo.webp" alt="شعار د. محمد جودة" class="logo-hero">
    <span class="eyebrow">استوديو تصميم إبداعي</span>
    <h1>د. محمد جودة — نصنع هوية تليق بطموحك</h1>
    <p class="lead">تصميم شعارات ثلاثية الأبعاد، هوية بصرية فاخرة، محتوى سوشيال ميديا، وحلول رقمية مدعومة بالذكاء الاصطناعي — كل ذلك بلمسة ذهبية مميزة.</p>
    <div class="hero-actions">
      <a href="portfolio.php" class="btn btn-gold">استعرض الأعمال</a>
      <a href="contact.php" class="btn btn-outline">اطلب استشارة مجانية</a>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="stats">
      <div class="stat"><b>45+</b><span>تصميم منجز</span></div>
      <div class="stat"><b>6</b><span>مجالات خدمة</span></div>
      <div class="stat"><b>+12,000</b><span>تصميم مولّد بالـ AI</span></div>
      <div class="stat"><b>100%</b><span>هوية بصرية مخصصة</span></div>
    </div>
  </div>
</section>

<section class="section" id="services-preview">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">خدماتنا</span>
      <h2>كل ما تحتاجه لهوية بصرية متكاملة</h2>
      <p>من الشعار إلى المحتوى الرقمي اليومي — نغطي كل مراحل بناء العلامة.</p>
    </div>
    <div class="services-grid">
      <?php foreach($services as $s): ?>
        <div class="service-card">
          <div class="icon"><?= $s['icon'] ?></div>
          <h3><?= $s['title'] ?></h3>
          <p><?= $s['desc'] ?></p>
          <a class="more" href="services.php#<?= $s['key'] ?>">اعرف أكتر ←</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--indigo);">
  <div class="lattice-bg"></div>
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">أحدث الأعمال</span>
      <h2>لمحة من البورتفوليو</h2>
    </div>
    <div class="gallery-grid">
      <?php foreach($featured as $img): ?>
        <div class="gallery-item" data-cat="<?= $img['cat'] ?>" data-src="<?= $img['src'] ?>">
          <img src="<?= $img['src'] ?>" alt="<?= $img['label'] ?>" loading="lazy">
          <span class="tag"><?= $img['label'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
      <a href="portfolio.php" class="btn btn-gold">مشاهدة كل الأعمال</a>
    </div>
  </div>
</section>

<section class="section" id="about">
  <div class="container about-grid">
    <img src="assets/images/logos/logos-05.webp" alt="د. محمد جودة">
    <div>
      <span class="eyebrow">من نحن</span>
      <h2>د. محمد جودة</h2>
      <p>مصمم ومطوّر رقمي، أبني علامات تجارية بهوية بصرية فاخرة ومتسقة، وأدير منصة "Click4Lap" السوقية الرقمية، مع شغف بمتابعة أسواق العملات الرقمية الناشئة.</p>
      <ul class="about-list">
        <li>تصميم هوية بصرية وشعارات 3D فاخرة</li>
        <li>محتوى سوشيال ميديا وإعلانات احترافية</li>
        <li>حلول رقمية وواجهات مدعومة بالذكاء الاصطناعي</li>
        <li>إدارة وتطوير منصة Click4Lap الرقمية</li>
      </ul>
      <div style="margin-top:26px;">
        <a href="contact.php" class="btn btn-gold">تواصل معي الآن</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__.'/partials/footer.php'; ?>
