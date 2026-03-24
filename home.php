<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Jhed Strings PH</title>
    <link rel="icon" type="image/x-icon" href="images/Gemini_Generated_Image_15zxc815zxc815zx.png">
    <!-- External Stylesheets -->
    <link rel="stylesheet" href="styled.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- SIDEBAR NAVIGATION -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <span class="brand-name">Jhed Strings PH</span>
            
        </div>
        
       <nav class="sidebar-links">
    <a href="home.php" class="active">
        <i class="fa-solid fa-house"></i> 
        <span id="navHome">Home</span>
    </a>
    
    <a href="about.php">
        <i class="fa-solid fa-circle-info"></i> 
        <span id="navAbout">About</span>
    </a>
    
    <a href="contact.php">
        <i class="fa-solid fa-envelope"></i> 
        <span id="navContact">Contact</span>
    </a>
    
    <a href="sample.php">
        <i class="fa-solid fa-file"></i> 
        <span id="navSample">Sample</span>
    </a>
    
    <a href="settings.php">
        <i class="fa-solid fa-gear"></i> 
        <span id="navSettings">Settings</span>
    </a>
</nav>
    </aside>

    <!-- MAIN CONTENT AREA --> <main class="main"> <!-- Top Header Section --> <header class="top-header"> <h3 id="pageTitle">Home Page</h3> </header>
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
              <h1 id="welcomeTitle">Welcome to Jhed Strings PH</h1>
                
             <p id="welcomeDesc">
A web-based dashboard system developed using HTML, CSS, PHP, and MySQL...
</p>

<!-- FEATURES MUNA -->
<div class="features">

    <div class="feature-box">
        <div class="feature-title">
            <i class="fa-solid fa-check"></i>
            <span id="feature1">Secure Access System</span>
        </div>
        <small id="feature1desc">Protected Login & Session Handling</small>
    </div>

    <div class="feature-box">
        <div class="feature-title">
            <i class="fa-solid fa-check"></i>
            <span id="feature2">Modern User Interface</span>
        </div>
        <small id="feature2desc">Structured Navigation & Clean Layout</small>
    </div>

    <div class="feature-box">
        <div class="feature-title">
            <i class="fa-solid fa-check"></i>
            <span id="feature3">Integrated System Pages</span>
        </div>
        <small id="feature3desc">Home • About • Contact • Resume • Settings</small>
    </div>

</div>

<!-- BUTTON SA BABA -->
<a href="about.php" class="shop-btn" id="learnBtn">
    <i class="fa-solid fa-circle-info"></i> Learn More About the System
</a>

            </div>
        </section>
    </main>
    <script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    } else {
        localStorage.setItem("theme","light");
    }
}


</script>
<script>

function applyLanguage(){

let lang = localStorage.getItem("language") || "en";

/* ENGLISH */
if(lang === "en"){

document.getElementById("welcomeTitle").innerText =
"Welcome to Jhed Strings PH";

document.getElementById("welcomeDesc").innerText =
"A web-based dashboard system developed using HTML, CSS, PHP, and MySQL that allows users to securely log in, browse products, view profile information, and manage account settings.";

document.getElementById("learnBtn").innerText =
"Learn More About the System";

document.getElementById("feature1").innerText =
"Secure Access System";

document.getElementById("feature1desc").innerText =
"Protected Login & Session Handling";

document.getElementById("feature2").innerText =
"Modern User Interface";

document.getElementById("feature2desc").innerText =
"Structured Navigation & Clean Layout";

document.getElementById("feature3").innerText =
"Integrated System Pages";

document.getElementById("feature3desc").innerText =
"Home • About • Contact • Resume • Settings";
document.getElementById("navHome").innerText = "Home";
document.getElementById("navAbout").innerText = "About";
document.getElementById("navContact").innerText = "Contact";
document.getElementById("navSample").innerText = "Sample";
document.getElementById("navSettings").innerText = "Settings";

document.getElementById("pageTitle").innerText = "Home Page";
}

/* FILIPINO */
if(lang === "ph"){
document.getElementById("navHome").innerText = "Tahanan";
document.getElementById("navAbout").innerText = "Tungkol";
document.getElementById("navContact").innerText = "Kontak";
document.getElementById("navSample").innerText = "Halimbawa";
document.getElementById("navSettings").innerText = "Mga Setting";

document.getElementById("pageTitle").innerText = "Home Page";
document.getElementById("welcomeTitle").innerText =
"Maligayang Pagdating sa Jhed Strings PH";

document.getElementById("welcomeDesc").innerText =
"Isang web-based dashboard system na ginawa gamit ang HTML, CSS, PHP, at MySQL na nagbibigay-daan sa mga user na makapag login nang secure, mag browse ng system pages, at pamahalaan ang kanilang account settings.";

document.getElementById("learnBtn").innerText =
"Matuto Pa Tungkol sa System";

document.getElementById("feature1").innerText =
"Secure na Access System";

document.getElementById("feature1desc").innerText =
"Protektadong Login at Session Handling";

document.getElementById("feature2").innerText =
"Modernong User Interface";

document.getElementById("feature2desc").innerText =
"Maayos na Navigation at Layout";

document.getElementById("feature3").innerText =
"Integrated na System Pages";

document.getElementById("feature3desc").innerText =
"Home • About • Contact • Resume • Settings";

}

/* KOREAN */
if(lang === "kr"){

document.getElementById("navHome").innerText = "홈";
document.getElementById("navAbout").innerText = "소개";
document.getElementById("navContact").innerText = "연락처";
document.getElementById("navSample").innerText = "샘플";
document.getElementById("navSettings").innerText = "설정";

document.getElementById("pageTitle").innerText = "홈 페이지";
document.getElementById("welcomeTitle").innerText =
"Jhed Strings PH에 오신 것을 환영합니다";

document.getElementById("welcomeDesc").innerText =
"HTML, CSS, PHP, MySQL을 사용하여 개발된 웹 기반 대시보드 시스템으로 사용자가 안전하게 로그인하고 시스템 페이지를 탐색하며 계정 설정을 관리할 수 있습니다.";

document.getElementById("learnBtn").innerText =
"시스템에 대해 더 알아보기";

document.getElementById("feature1").innerText =
"보안 로그인 시스템";

document.getElementById("feature1desc").innerText =
"보호된 로그인 및 세션 관리";

document.getElementById("feature2").innerText =
"현대적인 사용자 인터페이스";

document.getElementById("feature2desc").innerText =
"정리된 네비게이션과 깔끔한 레이아웃";

document.getElementById("feature3").innerText =
"통합 시스템 페이지";

document.getElementById("feature3desc").innerText =
"홈 • 소개 • 연락처 • 이력서 • 설정";

}

}

/* APPLY LANGUAGE WHEN PAGE LOADS */

window.onload = function(){

applyLanguage();

/* RESTORE DARK MODE */

if(localStorage.getItem("theme") === "dark"){
document.body.classList.add("dark-mode");
}

}

</script>
</body>
</html>