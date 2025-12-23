<?php
session_start();

class Database {
    private $host = "localhost";
    private $db_name = "isg_proje";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // Karakter seti ayarı
            $this->conn->exec("set names utf8");
            
            // Hata modunu aç (Madde 48: Exception Kriteri için önemli)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            // MADDE 48: Error Logging (Hata Günlüğü)
            // Hatayı sunucuya gizlice kaydeder, kullanıcıya göstermez.
            error_log("Veritabanı Hatası: " . $exception->getMessage());
            
            // Kullanıcıya sadece basit bir mesaj gösterir (Güvenlik için)
            echo "Sistem hatası: Veritabanına bağlanılamadı.";
        }
        return $this->conn;
    }
}

class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GİRİŞ YAPMA FONKSİYONU
    public function login($username, $email, $password) {
        $query = "SELECT id, username, password, email FROM " . $this->table_name . " WHERE username = :username AND email = :email LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($password == $row['password']) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];
                return true;
            }
        }
        return false;
    }

    // KAYIT OLMA FONKSİYONU
    public function register($username, $email, $password) {
        $checkQuery = "SELECT id FROM " . $this->table_name . " WHERE username = :username OR email = :email";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([':username' => $username, ':email' => $email]);
        
        if($checkStmt->rowCount() > 0){
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " (username, email, password, created_at) VALUES (:username, :email, :password, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
}

class Risk {
    private $conn;
    private $table_name = "risks"; 
    public function __construct($db) { $this->conn = $db; }

    public function create($name, $prob, $sev, $img) {
        $score = $prob * $sev;
        $level = ($score > 12) ? "Yüksek" : (($score > 6) ? "Orta" : "Düşük");
        $query = "INSERT INTO " . $this->table_name . " (risk_name, probability, severity, risk_score, risk_level, image_path) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $prob, $sev, $score, $level, $img]);
    }
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $name, $prob, $sev) {
        $score = $prob * $sev;
        $level = ($score > 12) ? "Yüksek" : (($score > 6) ? "Orta" : "Düşük");
        $query = "UPDATE " . $this->table_name . " SET risk_name=?, probability=?, severity=?, risk_score=?, risk_level=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $prob, $sev, $score, $level, $id]);
    }
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}

class Message {
    private $conn;
    public function __construct($db){ $this->conn = $db; }
    public function send($name, $email, $msg) { return true; }
}
?>