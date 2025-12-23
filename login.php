<?php
include_once 'classes.php';

// 1. OTOMATİK GİRİŞ KONTROLÜ (COOKIE VAR MI?)
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_login'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Cookie'deki kullanıcı adına göre bilgileri çek
    $cookie_username = $_COOKIE['user_login'];
    $query = "SELECT id, username, email FROM users WHERE username = :username LIMIT 0,1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $cookie_username);
    $stmt->execute();

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        header("Location: risk.php"); 
        exit;
    }
}

// 2. ZATEN GİRİŞ YAPMIŞSA YÖNLENDİR
if(isset($_SESSION['user_id'])){
    header("Location: risk.php");
    exit;
}

$error = "";

// 3. FORM GÖNDERİLDİĞİNDE (NORMAL GİRİŞ)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    // Formdan gelen 3 veri
    $username = $_POST['username'];
    $email = $_POST['email']; // YENİ EKLENDİ
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); 

    // 3'ünü de fonksiyona gönderiyoruz
    if($user->login($username, $email, $password)){
        
        // EĞER "BENİ HATIRLA" İŞARETLİYSE -> COOKIE OLUŞTUR
        if ($remember) {
            setcookie("user_login", $username, time() + (86400 * 30), "/");
        }

        header("Location: risk.php");
        exit;
    } else {
        $error = "Bilgiler hatalı! Lütfen Kullanıcı Adı, E-Posta ve Şifreyi kontrol edin.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - İSG Simülatörü</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo i { color: #e67e22; font-size: 3rem; margin-bottom: 10px; }
        .btn-custom { background-color: #e67e22; color: white; width: 100%; padding: 10px; font-weight: bold; border: none; border-radius: 5px; transition: 0.3s; }
        .btn-custom:hover { background-color: #d35400; color: white; }
        
        /* Checkbox Stili */
        .form-check-input:checked {
            background-color: #e67e22;
            border-color: #e67e22;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">
            <i class="fa-solid fa-helmet-safety"></i>
            <h3 class="fw-bold text-dark">Giriş Yap</h3>
            <p class="text-muted small">Güvenli giriş için bilgilerinizi giriniz.</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger p-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            
            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" placeholder="Örn: admin" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">E-Posta Adresi</label>
                <input type="email" name="email" class="form-control" placeholder="Örn: admin@isg.com" required>
            </div>
            
            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">Şifre</label>
                <input type="password" name="password" class="form-control" placeholder="******" required>
            </div>

            <div class="mb-3 form-check text-start">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Beni Hatırla</label>
            </div>

            <button type="submit" class="btn btn-custom">GİRİŞ YAP</button>
        </form>
        
        <div class="mt-3">
            <p class="small text-muted mb-1">Hesabın yok mu? <a href="register.php" class="text-dark fw-bold">Kayıt Ol</a></p>
            <a href="index.html" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Ana Sayfaya Dön</a>
        </div>
    </div>

</body>
</html>