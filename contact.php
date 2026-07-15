<?php
$active = 'contact';
$pageTitle = 'تواصل معنا';
require __DIR__.'/partials/data.php';
require __DIR__.'/partials/header.php';
$presetService = isset($_GET['service']) ? htmlspecialchars($_GET['service']) : '';
?>

<section class="hero" style="min-height:40vh;padding-top:150px;">
  <div class="lattice-bg"></div>
  <div class="hero-inner">
    <span class="eyebrow">تواصل معنا</span>
    <h1>لنبدأ مشروعك القادم</h1>
    <p class="lead">اترك بياناتك وهنرد عليك في أقرب وقت — أو تواصل مباشرة عبر واتساب.</p>
  </div>
</section>

<section class="section" style="padding-top:30px;">
  <div class="container contact-grid">
    <div class="contact-info">
      <h3>بيانات التواصل</h3>
      <div class="row"><span class="ic">📞</span> 01125549492</div>
      <div class="row"><span class="ic">💬</span> واتساب: <a href="https://wa.me/201125549492" target="_blank" rel="noopener">wa.me/201125549492</a></div>
      <div class="row"><span class="ic">📍</span> القاهرة، مصر</div>
      <h3 style="margin-top:34px;">تابعنا</h3>
      <div class="social-row">
        <a href="https://www.facebook.com/share/18z5Dx5Pi7/" target="_blank" rel="noopener" aria-label="فيسبوك">f</a>
        <a href="https://www.instagram.com/dr.mohamed.goda?igsh=M3VnaHI5ZzBqbzR1" target="_blank" rel="noopener" aria-label="انستجرام">IG</a>
        <a href="https://www.tiktok.com/@dr.mg.bet?_r=1&_t=ZS-982ncwRJrgm" target="_blank" rel="noopener" aria-label="تيك توك">TT</a>
      </div>
    </div>

    <form class="card" id="contactForm" autocomplete="off">
      <div class="field">
        <label for="name">الاسم بالكامل</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="field">
        <label for="phone">رقم الهاتف / واتساب</label>
        <input type="tel" id="phone" name="phone" required>
      </div>
      <div class="field">
        <label for="email">البريد الإلكتروني (اختياري)</label>
        <input type="email" id="email" name="email">
      </div>
      <div class="field">
        <label for="service_type">نوع الخدمة</label>
        <select id="service_type" name="service_type">
          <option value="">اختر الخدمة</option>
          <?php foreach($services as $s): ?>
            <option value="<?= $s['title'] ?>" <?= $presetService===$s['title']?'selected':'' ?>><?= $s['title'] ?></option>
          <?php endforeach; ?>
          <option value="أخرى">أخرى</option>
        </select>
      </div>
      <div class="field">
        <label for="message">تفاصيل الطلب</label>
        <textarea id="message" name="message" required></textarea>
      </div>
      <!-- honeypot anti-spam field -->
      <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off">
      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">إرسال الطلب</button>
      <div class="form-msg" id="formMsg"></div>
    </form>
  </div>
</section>

<script>
document.getElementById('contactForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = e.target;
  const msgBox = document.getElementById('formMsg');
  const btn = form.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'جارٍ الإرسال...';
  msgBox.className = 'form-msg';

  try{
    const data = new FormData(form);
    const res = await fetch('php/contact_handler.php', { method:'POST', body:data });
    const json = await res.json();
    if(json.success){
      msgBox.textContent = 'تم إرسال طلبك بنجاح! هنتواصل معك قريبًا.';
      msgBox.className = 'form-msg ok';
      form.reset();
    } else {
      msgBox.textContent = json.message || 'حدث خطأ أثناء الإرسال، برجاء المحاولة مرة أخرى.';
      msgBox.className = 'form-msg err';
    }
  } catch(err){
    msgBox.textContent = 'تعذر الاتصال بالخادم، برجاء المحاولة لاحقًا أو مراسلتنا واتساب.';
    msgBox.className = 'form-msg err';
  } finally {
    btn.disabled = false; btn.textContent = 'إرسال الطلب';
  }
});
</script>

<?php require __DIR__.'/partials/footer.php'; ?>
