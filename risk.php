<?php
// --- BACKEND KISMI ---
include_once 'classes.php';

// !!! GÜVENLİK KİLİDİ AKTİF !!!
// Eğer kullanıcı giriş yapmamışsa, direkt login.php sayfasına atar.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// -----------------------------

$database = new Database();
$db = $database->getConnection();
$risk = new Risk($db);

$duzenleme_modu = false;
$edit_data = null;

// 1. DÜZENLEME MODU
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    if(method_exists($risk, 'readOne')){
        $edit_data = $risk->readOne($id);
        if($edit_data) { $duzenleme_modu = true; }
    }
}

// 2. KAYIT & GÜNCELLEME
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $risk_name = $_POST['risk_name']; 
    $probability = $_POST['probability'];
    $severity = $_POST['severity'];
    $image_path = null;

    if(isset($_FILES['risk_image']) && $_FILES['risk_image']['error'] == 0){
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $file_name = time() . "_" . basename($_FILES["risk_image"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["risk_image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    if(!empty($risk_name)) {
        if (isset($_POST['update_id']) && !empty($_POST['update_id'])) {
            if(method_exists($risk, 'update')) {
                $risk->update($_POST['update_id'], $risk_name, $probability, $severity);
                header("Location: risk.php"); exit;
            }
        } else {
            $risk->create($risk_name, $probability, $severity, $image_path);
            header("Location: risk.php"); exit;
        }
    }
}

// 3. SİLME
if (isset($_GET['del'])) {
    $risk->delete($_GET['del']);
    header("Location: risk.php"); exit;
}

$stmt = $risk->readAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İSG Simülatörü</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* --- 1. ÜST MENÜ --- */
        header { 
            background-color: #2c3e50; 
            padding: 0; 
            height: 70px; 
            display: flex;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
        }
        .header-content {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo h2 { 
            color: #fff; 
            font-weight: 700; 
            font-size: 1.6rem; 
            margin: 0; 
            display: flex; 
            align-items: center; 
            gap: 10px;
        }
        .logo i { color: #e67e22; }
        
        .nav-list { list-style: none; margin: 0; padding: 0; display: flex; gap: 5px; }
        .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; font-size: 0.95rem; padding: 8px 12px; transition: 0.3s; white-space: nowrap; }
        .nav-link:hover, .nav-link.active { color: #f39c12 !important; }

        /* --- 2. SOL MENÜ --- */
        .left-menu-box { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .left-menu-box h5 { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 15px; color: #2c3e50; font-weight: bold; font-size: 1rem; }
        .left-menu-box ul { list-style: none; padding: 0; margin: 0; }
        .left-menu-box li { margin-bottom: 8px; }
        .left-menu-box a { text-decoration: none; color: #555; display: block; padding: 8px; transition: 0.3s; border-radius: 5px; font-size: 0.95rem; }
        .left-menu-box a:hover { background: #f9f9f9; color: #e67e22; padding-left: 15px; }
        
        /* ÇIKIŞ BUTONU STİLİ */
        .logout-link { color: #e74c3c !important; font-weight: bold; border-top: 1px solid #eee; margin-top: 10px; padding-top: 10px !important; }
        .logout-link:hover { background-color: #ffe6e6 !important; color: #c0392b !important; }

        /* --- 3. ORTA FORM --- */
        .card-header-custom {
            background-color: #e67e22; 
            color: white;
            font-weight: bold;
            padding: 15px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            font-size: 1.1rem;
        }
        .drop-zone {
            width: 100%;
            height: 140px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border: 3px dashed #e67e22; 
            border-radius: 10px;
            cursor: pointer;
            background-color: #fffaf0;
            color: #d35400;
            transition: 0.3s;
        }
        .drop-zone:hover { background-color: #ffe0b2; }

        /* --- 4. SAĞ TARAF --- */
        .pro-info-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-top: 20px;
        }
        .pro-info-header {
            background-color: #2c3e50;
            color: white;
            padding: 12px 15px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pro-info-header i { color: #f39c12; }
        .pro-info-body { padding: 15px; }
        .pro-info-body ul { list-style: none; padding: 0; margin: 0; }
        .pro-info-body li {
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: #555;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .pro-info-body li i { color: #2c3e50; margin-top: 3px; }
        .formula-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .matrix-container { display: grid; grid-template-columns: repeat(5, 1fr); gap: 2px; background-color: #333; border: 3px solid #2c3e50; border-radius: 5px; overflow: hidden; margin-top: 10px; }
        .matrix-cell { padding: 10px 0; text-align: center; font-weight: bold; color: white; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; }
        .bg-green { background-color: #27ae60; }
        .bg-yellow { background-color: #f1c40f; color: #333; }
        .bg-red { background-color: #c0392b; }

        /* --- 5. SAĞ REKLAM BANNER'I --- */
        .sidebar-ad-banner {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border: 2px dashed #e67e22;
            border-radius: 12px;
            padding: 20px; 
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .sidebar-ad-banner i.fa-4x { font-size: 3em; margin-bottom: 15px; color: #e67e22; } 
        .sidebar-ad-banner h3 { color: #d35400; font-weight: 800; margin-bottom: 10px; font-size: 1.3rem; }
        .sidebar-ad-banner p { color: #7f8c8d; margin-bottom: 15px; font-size: 0.9rem; }
        .sidebar-ad-btn {
            background-color: #d35400;
            color: white;
            border: none;
            padding: 10px 20px; 
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            font-size: 1rem;
        }
        .sidebar-ad-btn:hover { background-color: #e67e22; box-shadow: 0 6px 12px rgba(0,0,0,0.2); color: #fff; transform: translateY(-2px); }


        /* --- ALT KISIMLAR --- */
        .scrolling-logos { background: #fff; padding: 20px 0; border-top: 1px solid #ddd; margin-top: 40px; }
        .scrolling-logos img { height: 50px; margin: 0 40px; opacity: 0.8; filter: grayscale(100%); transition: 0.3s; }
        .scrolling-logos img:hover { opacity: 1; filter: grayscale(0%); }

        footer { background-color: #2c3e50; color: white; padding: 25px 0; text-align: center; margin-top: 0; }
        .thumb-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd; }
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
                    <li><a href="index.html" class="nav-link">Ana Sayfa</a></li>
                    <li><a href="risk.php" class="nav-link text-warning">Simülatör</a></li>
                    <li><a href="quiz.html" class="nav-link">Risk Avcısı (Quiz)</a></li>
                    <li><a href="oyun.html" class="nav-link">İSG Oyunu</a></li>
                    <li><a href="meslek_hastaliklari.html" class="nav-link">Meslek Hastalıkları</a></li>
                    <li><a href="videolar.html" class="nav-link">Eğitim Videoları</a></li>
                    <li><a href="about.html" class="nav-link">Hakkında</a></li>
                    <li><a href="contact.php" class="nav-link">İletişim</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 30px;">
        <div class="row">
            
            <div class="col-md-3">
                <div class="left-menu-box">
                    <h5><i class="fa-solid fa-bars"></i> Menü</h5>
                    <ul>
                        <li><a href="risk.php"><i class="fa-solid fa-calculator"></i> Risk Hesapla</a></li>
                        <li><a href="#tableSection"><i class="fa-solid fa-list"></i> Kayıtlar</a></li>
                        <li><a href="meslek_hastaliklari.html"><i class="fa-solid fa-book-medical"></i> Hastalıklar</a></li>
                        <li><a href="index.html"><i class="fa-solid fa-home"></i> Ana Sayfa </a></li>
                        <li><a href="contact.php "><i class="fa-solid fa-phone"></i> İletişim </a></li>
                        <li><a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap</a></li>
                    </ul>
                </div>

                <div class="left-menu-box">
                    <h5><i class="fa-solid fa-wrench"></i> Araçlar</h5>
                    <ul>
                        <li><a href="#" onclick="window.print()"><i class="fa-solid fa-print"></i> Yazdır</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header-custom">
                        <i class="fa-solid fa-<?php echo $duzenleme_modu ? 'pen' : 'plus-circle'; ?>"></i> 
                        <?php echo $duzenleme_modu ? 'RİSKİ DÜZENLE' : 'YENİ RİSK EKLE'; ?>
                    </div>
                    <div class="card-body">
                        
                        <form method="POST" action="risk.php" enctype="multipart/form-data">
                            <?php if($duzenleme_modu): ?>
                                <input type="hidden" name="update_id" value="<?php echo $edit_data['id']; ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="fw-bold mb-1">Tehlike Tanımı:</label>
                                <input type="text" name="risk_name" class="form-control" placeholder="Örn: Yüksekten Düşme" value="<?php echo $duzenleme_modu ? $edit_data['risk_name'] : ''; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold mb-1">Olasılık (1-5):</label>
                                    <select name="probability" class="form-select">
                                        <?php 
                                        $p = $duzenleme_modu ? $edit_data['probability'] : '';
                                        for($i=1;$i<=5;$i++) echo "<option value='$i' ".($p==$i?'selected':'').">$i</option>";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold mb-1">Şiddet (1-5):</label>
                                    <select name="severity" class="form-select">
                                        <?php 
                                        $s = $duzenleme_modu ? $edit_data['severity'] : '';
                                        for($i=1;$i<=5;$i++) echo "<option value='$i' ".($s==$i?'selected':'').">$i</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold mb-2">Risk Fotoğrafı:</label>
                                <div class="drop-zone" onclick="document.getElementById('fileInput').click()">
                                    <i class="fa-solid fa-cloud-arrow-up fa-3x"></i>
                                    <span class="fw-bold">Fotoğrafı Buraya Sürükle</span>
                                    <span class="small text-muted">veya seçmek için tıkla</span>
                                    <input type="file" id="fileInput" name="risk_image" style="display:none;">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 fw-bold text-white py-2" style="background-color: #e67e22; border:none;">
                                <?php echo $duzenleme_modu ? 'GÜNCELLEMEYİ KAYDET' : 'HESAPLA VE KAYDET'; ?>
                            </button>
                            
                            <?php if($duzenleme_modu): ?>
                                <a href="risk.php" class="btn btn-secondary w-100 mt-2">İptal</a>
                            <?php endif; ?>
                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="bg-white p-3 border rounded shadow-sm">
                    <h6 class="text-center fw-bold border-bottom pb-2">5x5 Risk Matrisi</h6>
                    <div class="matrix-container">
                        <div class="matrix-cell bg-yellow">5</div><div class="matrix-cell bg-yellow">10</div><div class="matrix-cell bg-red">15</div><div class="matrix-cell bg-red">20</div><div class="matrix-cell bg-red">25</div>
                        <div class="matrix-cell bg-green">4</div><div class="matrix-cell bg-yellow">8</div><div class="matrix-cell bg-yellow">12</div><div class="matrix-cell bg-red">16</div><div class="matrix-cell bg-red">20</div>
                        <div class="matrix-cell bg-green">3</div><div class="matrix-cell bg-green">6</div><div class="matrix-cell bg-yellow">9</div><div class="matrix-cell bg-yellow">12</div><div class="matrix-cell bg-red">15</div>
                        <div class="matrix-cell bg-green">2</div><div class="matrix-cell bg-green">4</div><div class="matrix-cell bg-green">6</div><div class="matrix-cell bg-yellow">8</div><div class="matrix-cell bg-yellow">10</div>
                        <div class="matrix-cell bg-green">1</div><div class="matrix-cell bg-green">2</div><div class="matrix-cell bg-green">3</div><div class="matrix-cell bg-green">4</div><div class="matrix-cell bg-green">5</div>
                    </div>
                </div>

                <div class="pro-info-card">
                    <div class="pro-info-header">
                        <i class="fa-solid fa-circle-info"></i> Risk Skoru Nedir?
                    </div>
                    <div class="pro-info-body">
                        <div class="formula-box">Risk = Olasılık x Şiddet</div>
                        <ul>
                            <li><i class="fa-solid fa-circle text-success"></i> 1-6: Düşük Risk (Kabul Edilebilir)</li>
                            <li><i class="fa-solid fa-circle text-warning"></i> 8-12: Orta Risk (Dikkat Gerektirir)</li>
                            <li><i class="fa-solid fa-circle text-danger"></i> 15-25: Yüksek Risk (Acil Önlem)</li>
                        </ul>
                    </div>
                </div>

                <div class="sidebar-ad-banner mt-4">
                    <i class="fa-solid fa-percent fa-4x"></i>
                    <h3>FIRSAT ÜRÜNLERİ</h3>
                    <p>İş Güvenliği Ekipmanlarında Sezon İndirimi Başladı! Hemen İnceleyin.</p>
                    <a href="https://www.amazon.com.tr/s?k=iş+güvenliği+malzemeleri" target="_blank" class="sidebar-ad-btn">Şimdi İncele <i class="fa-solid fa-arrow-right"></i></a>
                </div>

            </div>

        </div>

        <hr class="my-5">

        <section id="tableSection">
            <h3 class="mb-3"><i class="fa-solid fa-list"></i> Risk Değerlendirme Listesi</h3>
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered m-0 text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Görsel</th>
                                <th>Tehlike Tanımı</th>
                                <th>Olasılık</th>
                                <th>Şiddet</th>
                                <th>Skor</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($stmt->rowCount() > 0): ?>
                                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
                                    $score = $row['risk_score'];
                                    $badge = ($score > 12) ? 'bg-danger' : (($score > 6) ? 'bg-warning text-dark' : 'bg-success');
                                    $img = !empty($row['image_path']) ? "<img src='".$row['image_path']."' class='thumb-img'>" : "-";
                                ?>
                                <tr>
                                    <td><?php echo $img; ?></td>
                                    <td class="text-start ps-3 fw-bold"><?php echo $row['risk_name']; ?></td>
                                    <td><?php echo $row['probability']; ?></td>
                                    <td><?php echo $row['severity']; ?></td>
                                    <td class="fw-bold fs-5"><?php echo $score; ?></td>
                                    <td><span class="badge <?php echo $badge; ?> px-3 py-2"><?php echo $row['risk_level']; ?></span></td>
                                    <td style="width: 140px;">
                                        <a href="risk.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen"></i></a>
                                        <a href="risk.php?del=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Silmek istediğine emin misin?')"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php } ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="p-4 text-muted">Henüz kayıt yok.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <div class="scrolling-logos">
        <div class="container">
            <h6 style="text-align:center; color:#872c2c; margin-bottom:15px; font-size:0.9rem;">DESTEKLEYEN KURULUŞLAR</h6>
            <marquee behavior="scroll" direction="left" scrollamount="10">
                <img src="assets/img/tse.jpeg" alt="TSE">
                <img src="assets/img/afad.png" alt="AFAD">
                <img src="assets/img/csgb.webp" alt="CSGB">
                <img src="assets/img/turkkızılayı.webp" alt="Kızılay">
                <img src="assets/img/iskur.png" alt="ISKUR">
            </marquee>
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