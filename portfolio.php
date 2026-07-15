<?php
$active = 'portfolio';
$pageTitle = 'الأعمال';
require __DIR__.'/partials/data.php';
require __DIR__.'/partials/header.php';

$gallery = getGalleryImages($categories);
?>

<section class="hero" style="min-height:45vh;padding-top:150px;">
  <div class="lattice-bg"></div>
  <div class="hero-inner">
    <span class="eyebrow">معرض الأعمال</span>
    <h1>بورتفوليو كامل</h1>
    <p class="lead">تصفّح أعمالنا حسب نوع الخدمة، واضغط على أي تصميم لعرضه بحجم كبير.</p>
  </div>
</section>

<section class="section" style="padding-top:30px;">
  <div class="container">
    <div class="filters" id="filters">
      <button class="filter-btn active" data-filter="all">الكل</button>
      <?php foreach($categories as $key=>$label): ?>
        <button class="filter-btn" data-filter="<?= $key ?>"><?= $label ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid" id="galleryGrid">
      <?php foreach($gallery as $i => $img): ?>
        <div class="gallery-item" data-cat="<?= $img['cat'] ?>" data-src="<?= $img['src'] ?>" data-index="<?= $i ?>">
          <img src="<?= $img['src'] ?>" alt="<?= $img['label'] ?>" loading="lazy">
          <span class="tag"><?= $img['label'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox">
  <button class="lightbox-close" id="lbClose">✕</button>
  <button class="lightbox-nav lightbox-prev" id="lbPrev">›</button>
  <img id="lbImg" src="" alt="">
  <button class="lightbox-nav lightbox-next" id="lbNext">‹</button>
</div>

<script>
  window.__GALLERY__ = <?php
    echo json_encode(array_map(fn($g)=>$g['src'], $gallery));
  ?>;
</script>

<?php require __DIR__.'/partials/footer.php'; ?>
