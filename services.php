<?php
$active = 'services';
$pageTitle = 'الخدمات';
require __DIR__.'/partials/data.php';
require __DIR__.'/partials/header.php';

$gallery = getGalleryImages($categories);
function imagesFor($gallery,$cat,$limit=4){
  $out = array_filter($gallery, fn($g)=>$g['cat']===$cat);
  return array_slice(array_values($out),0,$limit);
}
?>

<section class="hero" style="min-height:50vh;padding-top:150px;">
  <div class="lattice-bg"></div>
  <div class="hero-inner">
    <span class="eyebrow">خدماتنا</span>
    <h1>باقة خدمات تصميم متكاملة</h1>
    <p class="lead">كل خدمة مبنية على أسلوب بصري واحد: فخامة، دقة، واتساق كامل مع هوية علامتك.</p>
  </div>
</section>

<section class="section" style="padding-top:40px;">
  <div class="container">
    <?php foreach($services as $i => $s):
      $imgs = imagesFor($gallery, $s['key']==='products' || $s['key']==='crypto' ? 'ai-tech' : $s['key']);
    ?>
    <div class="service-block" id="<?= $s['key'] ?>">
      <div class="service-block-head">
        <span class="num"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
        <div>
          <div style="font-size:1.8rem;"><?= $s['icon'] ?></div>
          <h3><?= $s['title'] ?></h3>
        </div>
      </div>
      <p class="desc"><?= $s['desc'] ?></p>
      <ul class="about-list" style="margin-bottom:30px;">
        <?php foreach($s['bullets'] as $b): ?><li><?= $b ?></li><?php endforeach; ?>
      </ul>
      <?php if(!empty($imgs)): ?>
      <div class="gallery-grid">
        <?php foreach($imgs as $img): ?>
          <div class="gallery-item" data-cat="<?= $img['cat'] ?>" data-src="<?= $img['src'] ?>">
            <img src="<?= $img['src'] ?>" alt="<?= $s['title'] ?>" loading="lazy">
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div style="margin-top:26px;">
        <a href="contact.php?service=<?= urlencode($s['title']) ?>" class="btn btn-outline">اطلب هذه الخدمة</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__.'/partials/footer.php'; ?>
