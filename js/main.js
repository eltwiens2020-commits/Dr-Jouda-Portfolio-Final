// ---------- Mobile nav toggle ----------
(function(){
  const toggle = document.getElementById('navToggle');
  const links = document.getElementById('navLinks');
  if(toggle && links){
    toggle.addEventListener('click', () => links.classList.toggle('open'));
    links.querySelectorAll('a').forEach(a => a.addEventListener('click', () => links.classList.remove('open')));
  }
})();

// ---------- Gallery filters (portfolio.php) ----------
(function(){
  const filters = document.getElementById('filters');
  const grid = document.getElementById('galleryGrid');
  if(!filters || !grid) return;
  filters.addEventListener('click', (e) => {
    const btn = e.target.closest('.filter-btn');
    if(!btn) return;
    filters.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    grid.querySelectorAll('.gallery-item').forEach(item => {
      item.style.display = (filter === 'all' || item.dataset.cat === filter) ? '' : 'none';
    });
  });
})();

// ---------- Lightbox (works on any page with .gallery-item + #lightbox) ----------
(function(){
  const lightbox = document.getElementById('lightbox');
  const lbImg = document.getElementById('lbImg');
  const lbClose = document.getElementById('lbClose');
  const lbPrev = document.getElementById('lbPrev');
  const lbNext = document.getElementById('lbNext');
  if(!lightbox) return;

  let currentList = [];
  let currentIndex = 0;

  function openLightbox(src, list){
    currentList = list;
    currentIndex = list.indexOf(src);
    lbImg.src = src;
    lightbox.classList.add('open');
  }
  function closeLightbox(){ lightbox.classList.remove('open'); }
  function show(delta){
    if(!currentList.length) return;
    currentIndex = (currentIndex + delta + currentList.length) % currentList.length;
    lbImg.src = currentList[currentIndex];
  }

  document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('click', () => {
      const visible = Array.from(document.querySelectorAll('.gallery-item'))
        .filter(el => el.style.display !== 'none')
        .map(el => el.dataset.src);
      openLightbox(item.dataset.src, visible.length ? visible : [item.dataset.src]);
    });
  });

  lbClose && lbClose.addEventListener('click', closeLightbox);
  lbPrev && lbPrev.addEventListener('click', () => show(1));
  lbNext && lbNext.addEventListener('click', () => show(-1));
  lightbox.addEventListener('click', (e) => { if(e.target === lightbox) closeLightbox(); });
  document.addEventListener('keydown', (e) => {
    if(!lightbox.classList.contains('open')) return;
    if(e.key === 'Escape') closeLightbox();
    if(e.key === 'ArrowLeft') show(1);
    if(e.key === 'ArrowRight') show(-1);
  });
})();
