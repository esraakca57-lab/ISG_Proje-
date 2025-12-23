const questions = [
    {
        question: "Görseldeki çalışan yüksekten düşme tehlikesi yaşıyor. Hangi ekipman hayatını kurtarırdı?",
        image: "assets/img/q1.png", // Düşen adam resmi
        answers: [
            { text: "İş Eldiveni", correct: false },
            { text: "Emniyet Kemeri (Paraşüt Tipi)", correct: true },
            { text: "Toz Maskesi", correct: false },
            { text: "Kulaklık", correct: false }
        ]
    },
    {
        question: "Görseldeki zemin ıslak ve kaygan. Burada hangi uyarı levhası olmalıydı?",
        image: "assets/img/q2.jpeg", // Islak zemin resmi
        answers: [
            { text: "Dikkat Kaygan Zemin", correct: true },
            { text: "Sigara İçilmez", correct: false },
            { text: "Baret Tak", correct: false },
            { text: "Acil Çıkış", correct: false }
        ]
    },
    {
        question: "Kaynak yapan çalışan gözlerini korumak için ne kullanmalıdır?",
        image: "assets/img/q3.jpeg", // Kaynakçı resmi
        answers: [
            { text: "Güneş Gözlüğü", correct: false },
            { text: "Numaralı Gözlük", correct: false },
            { text: "Kaynakçı Yüz Siperi / Gözlüğü", correct: true },
            { text: "Bone", correct: false }
        ]
    },
    {
        question: "Çalışma alanında yukarıdan cisim düşme riski var. Başımızı korumak için ne takmalıyız?",
        image: "assets/img/insaatd.jpg", // İnşaat alanı resmi
        answers: [
            { text: "Şapka", correct: false },
            { text: "Baret", correct: true },
            { text: "Kapüşon", correct: false },
            { text: "Kulaklık", correct: false }
        ]
    },
    {
        question: "Görseldeki panoda açık kablolar var ve çarpılma riski yüksek. Hangi levha asılmalı?",
        image: "assets/img/kablo.jpg", // Elektrik panosu resmi
        answers: [
            { text: "Dikkat Elektrik Tehlikesi", correct: true },
            { text: "Dikkat Köpek Var", correct: false },
            { text: "Park Yapılmaz", correct: false },
            { text: "Su İçilmez", correct: false }
        ]
    },
    {
        question: "Yüksek gürültülü bir ortamda çalışan işçi hangi meslek hastalığına yakalanabilir?",
        image: "assets/img/gurultu.jpeg", // Gürültülü makine resmi
        answers: [
            { text: "Cilt Kanseri", correct: false },
            { text: "İşitme Kaybı", correct: true },
            { text: "Bel Fıtığı", correct: false },
            { text: "Göz Bozukluğu", correct: false }
        ]
    },
    {
        question: "Ağır bir yükü (koli) yerden kaldırırken bel sağlığı için nasıl kaldırmalıyız?",
        image: "assets/img/yukkaldıran.jpg", // Yük kaldırma resmi
        answers: [
            { text: "Belden eğilerek", correct: false },
            { text: "Dizleri bükerek ve yükü vücuda yakın tutarak", correct: true },
            { text: "Tek elle ani çekerek", correct: false },
            { text: "Zıplayarak", correct: false }
        ]
    },
    {
        question: "Görselde küçük çaplı bir yangın başlangıcı var. İlk müdahale ne ile yapılmalı?",
        image: "assets/img/yangınkacıs.jpeg", // Ufak ateş resmi
        answers: [
            { text: "Üfleyerek", correct: false },
            { text: "Yangın Söndürme Tüpü", correct: true },
            { text: "Tiner dökerek", correct: false },
            { text: "Kaçarak", correct: false }
        ]
    },
    {
        question: "Forkliftin çalıştığı alanda yaya olarak yürüyen kişi neye dikkat etmeli?",
        image: "assets/img/forklift.jpg", // Forklift resmi
        answers: [
            { text: "Müzik dinleyerek yürümeli", correct: false },
            { text: "Forklift yoluna girmemeli ve işaretçilere uymalı", correct: true },
            { text: "Forkliftin önüne atlamalı", correct: false },
            { text: "Koşarak geçmeli", correct: false }
        ]
    },
    {
        question: "Kimyasal maddelerle (asit vb.) çalışırken elleri korumak için ne giyilmeli?",
        image: "assets/img/laboratuvar_guvenligi_labakademi-e1491484048185.jpg", // Kimyasal sıvı resmi
        answers: [
            { text: "Yün Eldiven", correct: false },
            { text: "Kimyasala Dayanıklı Eldiven", correct: true },
            { text: "Bulaşık Eldiveni", correct: false },
            { text: "Çıplak el", correct: false }
        ]
    }
];

const questionElement = document.getElementById('question-text');
const imageElement = document.getElementById('question-image');
const answerButtonsElement = document.getElementById('answer-buttons');
const questionNumberElement = document.getElementById('question-number');
const resultArea = document.getElementById('result-area');
const questionArea = document.getElementById('question-area');
const scoreBox = document.getElementById('score-box');

let currentQuestionIndex = 0;
let score = 0;

function startQuiz() {
    currentQuestionIndex = 0;
    score = 0;
    resultArea.classList.add('hide');
    questionArea.classList.remove('hide');
    showQuestion();
}

function showQuestion() {
    resetState();
    let currentQuestion = questions[currentQuestionIndex];
    questionNumberElement.innerText = currentQuestionIndex + 1;
    questionElement.innerText = currentQuestion.question;
    imageElement.src = currentQuestion.image;

    currentQuestion.answers.forEach(answer => {
        const button = document.createElement('button');
        button.innerText = answer.text;
        button.classList.add('btn');
        if (answer.correct) {
            button.dataset.correct = answer.correct;
        }
        button.addEventListener('click', selectAnswer);
        answerButtonsElement.appendChild(button);
    });
}

function resetState() {
    while (answerButtonsElement.firstChild) {
        answerButtonsElement.removeChild(answerButtonsElement.firstChild);
    }
}

function selectAnswer(e) {
    const selectedBtn = e.target;
    const isCorrect = selectedBtn.dataset.correct === "true";
    
    if(isCorrect) {
        selectedBtn.classList.add('correct');
        score += 10;
    } else {
        selectedBtn.classList.add('wrong');
    }

    // Kullanıcı seçimi yaptıktan sonra diğer butonları kilitle ve doğruyu göster
    Array.from(answerButtonsElement.children).forEach(button => {
        if(button.dataset.correct === "true") {
            button.classList.add('correct');
        }
        button.disabled = true;
    });

    // 1 saniye bekle sonra diğer soruya geç
    setTimeout(() => {
        currentQuestionIndex++;
        if (currentQuestionIndex < questions.length) {
            showQuestion();
        } else {
            showScore();
        }
    }, 1500);
}

function showScore() {
    questionArea.classList.add('hide');
    resultArea.classList.remove('hide');
    scoreBox.innerText = `Toplam Puanınız: ${score} / 100`;
}

startQuiz();