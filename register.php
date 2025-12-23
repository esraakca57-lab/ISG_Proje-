<?php
include_once 'classes.php';

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!empty($username) && !empty($email) && !empty($password)){
        if($user->register($username, $email, $password)){
            $mesaj = "<div class='alert alert-success'>Kayıt başarılı! <a href='login.php'>Giriş Yap</a></div>";
        } else {
            $mesaj = "<div class='alert alert-danger'>Bu kullanıcı adı veya e-posta zaten kullanılıyor.</div>";
        }
    } else {
        $mesaj = "<div class='alert alert-warning'>Lütfen tüm alanları doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - İSG Simülatörü</title>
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
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">
            <i class="fa-solid fa-user-plus"></i>
            <h3 class="fw-bold text-dark">Kayıt Ol</h3>
            <p class="text-muted small">Simülatörü kullanmak için hesap oluşturun.</p>
        </div>

        <?php echo $mesaj; ?>

        <form method="POST" action="register.php">
            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">E-Posta</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label fw-bold small">Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-custom">KAYIT OL</button>
        </form>
        
        <div class="mt-3">
            <p class="small text-muted">Zaten hesabın var mı? <a href="login.php" class="text-dark fw-bold">Giriş Yap</a></p>
        </div>
    </div>

</body>
</html>