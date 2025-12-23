
// KRİTER 14: Değişkenler
let riskList = []; 
const API_URL = "backend/api.php"; // API Adresimiz

// KRİTER 27: Web Projesinde OOP Mantığı
class RiskItem {
    constructor(id, name, probability, severity, score, level) {
        this.id = id;
        this.name = name;
        this.probability = parseInt(probability);
        this.severity = parseInt(severity);
        this.score = score;
        this.level = level;
    }
}

// Sayfa Yüklendiğinde Verileri Çek
document.addEventListener("DOMContentLoaded", () => {
    fetchRisks(); // KRİTER 16: Asenkron İşlemler
});

// KRİTER 16: Asenkron İşlemler (async/await) & Fetch API
async function fetchRisks() {
    try {
        const response = await fetch(API_URL); // GET isteği atar
        const data = await response.json(); // JSON verisini çözer
        
        // Gelen veriyi listeye atıp ekrana basalım
        riskList = data;
        renderTable();
    } catch (error) {
        console.error("Veri çekme hatası:", error); // KRİTER 30: Hata Yönetimi
    }
}

// Risk Hesapla ve Veritabanına Kaydet
const calculateRisk = async () => {
    const nameInput = document.getElementById("riskName");
    const probInput = document.getElementById("probability");
    const sevInput = document.getElementById("severity");

    const nameVal = nameInput.value;
    const probVal = probInput.value;
    const sevVal = sevInput.value;

    if (nameVal.trim() === "") {
        alert("Lütfen bir tehlike tanımı giriniz!");
        return;
    }

    // Gönderilecek Veri Objesi
    const newRiskData = {
        name: nameVal,
        probability: probVal,
        severity: sevVal
    };

    try {
        // KRİTER 35: API ve JSON Kullanımı (POST işlemi)
        const response = await fetch(API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(newRiskData) // Veriyi JSON formatına çevir
        });

        const result = await response.json();
        
        if (result.message) {
            alert(result.message); // Kullanıcıya geri bildirim
            fetchRisks(); // Tabloyu güncellemek için verileri tekrar çek
            nameInput.value = ""; // Formu temizle
        }

    } catch (error) {
        console.error("Kayıt hatası:", error);
    }
};

// Tabloyu Ekrana Yazdırma (DOM Manipülasyonu)
function renderTable() {
    const tbody = document.getElementById("riskTableBody");
    tbody.innerHTML = ""; 

    if(riskList.length === 0) {
        tbody.innerHTML = "<tr><td colspan='7' style='text-align:center;'>Kayıt bulunamadı.</td></tr>";
        return;
    }

    // KRİTER 16: Diziler (forEach)
    riskList.forEach((risk) => {
        // Renk Ayarı
        let colorStyle = "";
        if(risk.risk_level === "YÜKSEK") colorStyle = "color: red; font-weight: bold;";
        else if(risk.risk_level === "ORTA") colorStyle = "color: orange; font-weight: bold;";
        else colorStyle = "color: green; font-weight: bold;";

        // KRİTER 34: Template Literals
        const rowHTML = `
            <tr>
                <td>${risk.id}</td>
                <td>${risk.risk_name}</td>
                <td>${risk.probability}</td>
                <td>${risk.severity}</td>
                <td style="${colorStyle}">${risk.risk_score}</td>
                <td style="${colorStyle}">${risk.risk_level}</td>
                <td>
                    <button onclick="deleteRisk(${risk.id})" style="background:none; border:none; color:red; cursor:pointer;">
                        <i class="fa-solid fa-trash"></i> Sil
                    </button>
                </td>
            </tr>
        `;
        tbody.innerHTML += rowHTML;
    });
}

// Silme İşlemi (DELETE)
async function deleteRisk(id) {
    if(!confirm("Bu kaydı silmek istediğinize emin misiniz?")) return;

    try {
        // API'ye ID parametresi ile istek atıyoruz
        await fetch(`${API_URL}?id=${id}`, {
            method: "DELETE"
        });

        fetchRisks(); // Listeyi güncelle
    } catch (error) {
        console.error("Silme hatası:", error);
    }
}