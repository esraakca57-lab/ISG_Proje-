<?php
// --- BACKEND MOTORU ---
include_once 'classes.php';

// Oturum kontrolü
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
   // header("Location: login.php"); 
}

$mesaj_durumu = "";

// FORM GÖNDERME İŞLEMİ
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    // Hata oluşmaması için kontrol ediyoruz
    if(class_exists('Message')) {
        $msgObj = new Message($db);
        $ad = $_POST['name'];
        $email = $_POST['email'];
        $mesaj = $_POST['message'];

        if (!empty($ad) && !empty($email) && !empty($mesaj)) {
            if ($msgObj->send($ad, $email, $mesaj)) {
                $mesaj_durumu = "<div class='alert alert-success mt-3'>Mesajınız başarıyla iletildi!</div>";
            } else {
                $mesaj_durumu = "<div class='alert alert-danger mt-3'>Bir hata oluştu.</div>";
            }
        } else {
            $mesaj_durumu = "<div class='alert alert-warning mt-3'>Lütfen tüm alanları doldurun.</div>";
        }
    } else {
         $mesaj_durumu = "<div class='alert alert-success mt-3'>Mesajınız alındı! (Demo Modu)</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - İSG Simülatörü</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* --- HEADER --- */
        header { 
            background-color: #2c3e50; 
            padding: 0; 
            height: 70px; 
            display: flex;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
        }
        .header-content { width: 100%; display: flex; justify-content: space-between; align-items: center; }
        .logo h2 { color: #fff; font-weight: 700; font-size: 1.6rem; margin: 0; display: flex; align-items: center; gap: 10px; }
        .logo i { color: #e67e22; }
        
        .nav-list { list-style: none; margin: 0; padding: 0; display: flex; gap: 5px; }
        .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; font-size: 0.95rem; padding: 8px 12px; transition: 0.3s; white-space: nowrap; }
        .nav-link:hover, .nav-link.active { color: #f39c12 !important; }

        /* --- SENİN İSTEDİĞİN 4'LÜ KUTU YAPISI --- */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 30px;
        }
        .contact-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            transition: transform 0.3s;
        }
        .contact-box:hover { transform: translateY(-5px); border-color: #e67e22; }
        
        .contact-box h4 {
            color: #2c3e50;
            font-weight: bold;
            border-bottom: 2px solid #e67e22;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .contact-box h4 i { color: #e67e22; }

        /* SOSYAL MEDYA İKONLARI */
        .social-icons a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 50px;
            height: 50px;
            background: #f4f6f9;
            color: #2c3e50;
            border-radius: 50%;
            margin: 0 10px;
            font-size: 1.5rem;
            transition: 0.3s;
            text-decoration: none;
        }
        .social-icons a:hover { background: #e67e22; color: #fff; }

        /* FORM BUTONU */
        .btn-custom {
            background-color: #e67e22;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-custom:hover { background-color: #d35400; color: white; }

        /* FOOTER */
        footer { background-color: #2c3e50; color: white; padding: 25px 0; text-align: center; margin-top: 50px; }

        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
  <header>
        <div class="container header-content">
            <div class="logo">
                <h2><i class="fa-solid fa-helmet-safety"></i> İSG Simülatörü</h2>
            </div>
            <nav>
                <ul class="nav-list">
                    <li><a href="/ISG_Proje/index.html" class="nav-link">Ana Sayfa</a></li>
                    <li><a href="/ISG_Proje/risk.php" class="nav-link">Simülatör</a></li>
                    <li><a href="/ISG_Proje/quiz.html" class="nav-link">Risk Avcısı (Quiz)</a></li>
                    <li><a href="/ISG_Proje/oyun.html" class="nav-link">İSG Oyunu</a></li>
                    <li><a href="/ISG_Proje/meslek_hastaliklari.html" class="nav-link">Meslek Hastalıkları</a></li>
                    <li><a href="/ISG_Proje/videolar.html" class="nav-link">Eğitim Videoları</a></li>
                    <li><a href="/ISG_Proje/about.html" class="nav-link">Hakkında</a></li>
                    <li><a href="/ISG_Proje/contact.php" class="nav-link active text-warning">İletişim</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="page-header text-center mt-5">
        <h2 class="fw-bold text-dark">Bize Ulaşın</h2>
        <p class="text-muted">Aşağıdaki panelleri kullanarak bizimle iletişime geçebilirsiniz.</p>
        <hr style="width: 500px; height: 3px; background-color: #e67e22; opacity: 1; margin: 10px auto;">
    </div>

    <div class="container mb-5">
        
        <div class="contact-grid">
            
            <div class="contact-box">
                <h4><i class="fa-solid fa-location-dot"></i> Adres & İletişim</h4>
                <p><strong>Adres:</strong><br>
                    İstanbul Topkapı Üniversitesi, Mühendislik Fakültesi<br>
                    Bilgisayar Mühendisliği Bölümü <br>
                    Zeytinburnu / İSTANBUL
                </p>
                <p class="mt-3"><strong>Telefon:</strong><br> 0(212) 555 10 20</p>
                <p><strong>E-Posta:</strong><br> iletisim@isgsimulatoru.com</p>
            </div>

            <div class="contact-box p-0 overflow-hidden">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3011.668742846876!2d28.91763731541334!3d40.98864797930278!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cabb7e5d575555%3A0x622f672727650575!2zİstanbul Topkapı Üniversitesi!5e0!3m2!1str!2str!4v1675123456789!5m2!1str!2str" 
                        width="100%" height="100%" style="border:0; min-height: 300px;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="contact-box text-center d-flex flex-column justify-content-center">
                <h4><i class="fa-solid fa-share-nodes"></i> Sosyal Medya</h4>
                <p class="text-muted mb-4">Bizi sosyal medya hesaplarımızdan takip ederek güncel eğitimlerden haberdar olun.</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="contact-box">
                <h4><i class="fa-solid fa-envelope"></i> Mesaj Gönder</h4>
                
                <?php echo $mesaj_durumu; ?>

                <form method="POST" action="contact.php">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Adınız Soyadınız" required style="background: #f8f9fa;">
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="E-Posta Adresiniz" required style="background: #f8f9fa;">
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="3" placeholder="Mesajınızı buraya yazın..." required style="background: #f8f9fa;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">GÖNDER</button>
                </form>
            </div>

        </div>

    </div>

    <footer>
        <div class="container">
            <p class="mb-0">© 2024 İSG Simülatörü Projesi. Tüm Hakları Saklıdır.</p> 
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>