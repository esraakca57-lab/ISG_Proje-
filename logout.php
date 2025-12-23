

<?php
// Oturumu başlat
session_start();

// 1. Tüm Session verilerini sil (Sunucu tarafındaki oturumu kapatır)
session_unset();
session_destroy();

// 2. Cookie'yi sil (Tarayıcıdaki "Beni Hatırla" çerezini temizler)
// Kriter: Cookie Sonlandırma
if (isset($_COOKIE['user_login'])) {
    setcookie("user_login", "", time() - 3600, "/");
}

// 3. Kullanıcıyı güvenli bir şekilde giriş sayfasına at
header("Location: login.php");
exit;
?>