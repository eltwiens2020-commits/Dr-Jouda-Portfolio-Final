-- ============================================
-- قاعدة بيانات نموذج التواصل — DR.GODA Portfolio
-- نفّذ هذا الكود من phpMyAdmin (داخل hPanel في Hostinger)
-- بعد إنشاء قاعدة البيانات، افتح phpMyAdmin، اختر القاعدة، وروح تبويب "SQL" وألصق الكود ده وشغّله.
-- ============================================

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  service_type VARCHAR(150) DEFAULT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  is_read TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
