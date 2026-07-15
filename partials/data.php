<?php
/**
 * Central content data for services + portfolio gallery.
 * Edit this file to add/remove services or portfolio images —
 * every page (home, services, portfolio) pulls from here.
 */

$services = [
  [
    'key'   => 'logos',
    'icon'  => '🏆',
    'title' => 'شعارات وهوية بصرية ثلاثية الأبعاد',
    'desc'  => 'تصميم شعارات فاخرة بخامات ذهبية ومعدنية واقعية (3D)، مع نظام هوية بصرية كامل (ألوان، خطوط، تطبيقات).',
    'bullets' => ['شعار 3D بخامة ذهب/معدن واقعية', 'دليل هوية بصرية (Brand Guide)', 'تطبيقات على كروت وواجهات وملفات رسمية'],
  ],
  [
    'key'   => 'social',
    'icon'  => '📱',
    'title' => 'تصميم سوشيال ميديا وإعلانات',
    'desc'  => 'بوستات وإعلانات مبهرة لمنصات التواصل الاجتماعي والمطاعم والعلامات التجارية، بأسلوب بصري جذاب يزيد التفاعل.',
    'bullets' => ['بوستات فيسبوك/انستجرام/تيك توك', 'إعلانات منتجات وعروض', 'تصميمات بروموشن للمطاعم والخدمات'],
  ],
  [
    'key'   => 'ai-tech',
    'icon'  => '🤖',
    'title' => 'حلول الذكاء الاصطناعي والداشبوردات الرقمية',
    'desc'  => 'تصميم واجهات ولوحات تحكم بمظهر تقني مستقبلي، ومحتوى تعليمي عن الذكاء الاصطناعي وأتمتة الأعمال.',
    'bullets' => ['تصميم Dashboards ولوحات تحكم', 'محتوى بصري تقني/AI', 'بنرات وعروض تقديمية تقنية'],
  ],
  [
    'key'   => 'branding',
    'icon'  => '💼',
    'title' => 'هوية مؤسسية وكروت شخصية',
    'desc'  => 'كروت شخصية فاخرة، وملفات هوية بصرية للشركات والمشاريع الناشئة بمظهر احترافي يعكس الثقة.',
    'bullets' => ['كروت شخصية (Business Cards)', 'ملف هوية بصرية متكامل', 'قوالب عرض تقديمي للشركات'],
  ],
  [
    'key'   => 'products',
    'icon'  => '🎨',
    'title' => 'تصميم منتجات رقمية (Click4Lap)',
    'desc'  => 'تصميم وبناء صفحات ومنتجات رقمية للسوق الإلكتروني click4lap.com — واجهات عربية RTL بلمسة فخامة.',
    'bullets' => ['تصميم صفحات هبوط وواجهات عربية RTL', 'أنظمة نقاط ولاء وعروض تفاعلية', 'تكامل تصميم مع المتاجر الرقمية'],
  ],
  [
    'key'   => 'crypto',
    'icon'  => '📊',
    'title' => 'استشارات وتصميم محتوى استثماري',
    'desc'  => 'تصميم تقارير ولوحات متابعة لمحافظ العملات الرقمية وخطط الاستثمار الدوري (DCA) بشكل احترافي وواضح.',
    'bullets' => ['تصميم تقارير وداشبوردات استثمارية', 'محتوى تعليمي عن العملات الرقمية', 'قوالب Excel/عرض بصري للبيانات المالية'],
  ],
];

// Portfolio gallery — auto read from assets/images/<category>/
$categories = [
  'logos'    => 'شعارات وهوية بصرية',
  'social'   => 'سوشيال ميديا وإعلانات',
  'ai-tech'  => 'ذكاء اصطناعي وتقنية',
  'branding' => 'هوية مؤسسية',
];

function getGalleryImages($categories){
  $base = __DIR__ . '/../assets/images/';
  $items = [];
  foreach($categories as $key => $label){
    $dir = $base.$key;
    if(!is_dir($dir)) continue;
    $files = glob($dir.'/*.webp');
    sort($files);
    foreach($files as $f){
      $items[] = [
        'src' => 'assets/images/'.$key.'/'.basename($f),
        'cat' => $key,
        'label' => $label,
      ];
    }
  }
  return $items;
}
