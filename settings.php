<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Settings - Jhed Strings PH</title>
<link rel="stylesheet" href="styled.css">
<link rel="icon" type="image/x-icon" href="images/Gemini_Generated_Image_15zxc815zxc815zx.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-header">
            Jhed Strings PH
    </div>

   <div class="sidebar-links">

<a href="home.php">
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

<a href="settings.php" class="active">
<i class="fa-solid fa-gear"></i>
<span id="navSettings">Settings</span>
</a>


</div>
</div>

<div class="main">

    <!-- TOP HEADER -->
    <div class="top-header">
   <h3 id="settingsHeader">Settings Page</h3>
    <div class="header-right">
        <button class="logout-btn" id="logoutBtn" onclick="openModal()">Logout</button>
    </div>
</div>
<!-- SETTINGS HERO TITLE -->
<div class="settings-hero">
   <h1 id="settingsTitle">Account Settings</h1>

<p id="settingsDesc">
Personalize your interface, manage your account, and secure your session.
</p>
</div>
    <!-- SETTINGS CONTENT -->
    <div class="settings-container">
        
     <div class="settings-card">

<div class="settings-left">
<h2 id="accountTitle">Account Settings</h2>

<p id="accountLogged" class="logged-text">
You are logged in as
<strong><?php echo $_SESSION['user_name'] ?? 'User'; ?></strong>
</p>
</div>

<div class="settings-right">
<div class="settings-options">

    <!-- DARK MODE -->
    <div class="theme-card">

        <div class="theme-info">
            <i class="fa-solid fa-moon"></i>
            <div>
             <h4 id="darkTitle">Dark Mode</h4>
<p id="darkDesc">Toggle theme</p>
            </div>
        </div>

        <div class="theme-toggle" onclick="toggleDarkMode()">
            <i class="fa-solid fa-moon"></i>
            <i class="fa-solid fa-sun"></i>
            <div class="toggle-ball"></div>
        </div>

    </div>


    <!-- LANGUAGE -->
    <div class="language-card">

        <div class="theme-info">
            <i class="fa-solid fa-globe"></i>
            <div>
                <h4 id="languageTitle">Language</h4>
<p id="languageDesc">Select your preferred language</p>
            </div>
        </div>

        <select id="languageSelect">
            <option value="en">🇺🇸 English</option>
            <option value="ph">🇵🇭 Filipino</option>
            <option value="kr">🇰🇷 Korean</option>
        </select>

    </div>

</div>


<!-- LOGOUT MODAL -->
 <div class="modal" id="logoutModal">

    <div class="modal-content">

        <h3 id="logoutTitle">Confirm Logout</h3>
        <p id="logoutMessage" class="modal-text">
Are you sure you want to logout?
</p>

        <div class="modal-buttons">

            <a href="logout.php" class="ok-btn" id="logoutConfirm">
                Logout
            </a>

            <button class="cancel-btn" onclick="closeModal()" id="cancelBtn">
                Cancel
            </button>

        </div>

    </div>

</div>
</div>

</div>
</div>
<script>
document.getElementById("languageSelect").addEventListener("change",function(){

let lang=this.value;

localStorage.setItem("language",lang);

location.reload();

});
</script>
<script>
    function applyLanguage(){

let lang=(localStorage.getItem("language")||"en").toLowerCase();

/* ENGLISH */

if(lang==="en"){

    document.getElementById("logoutTitle").innerText="Confirm Logout";
document.getElementById("logoutMessage").innerText="Are you sure you want to logout?";
document.getElementById("logoutConfirm").innerText="Logout";
document.getElementById("cancelBtn").innerText="Cancel";
document.getElementById("settingsHeader").innerText="Settings Page";
document.getElementById("settingsTitle").innerText="Account Settings";

document.getElementById("settingsDesc").innerText=
"Personalize your interface, manage your account, and secure your session.";

document.getElementById("accountTitle").innerText="Account Settings";

document.getElementById("darkTitle").innerText="Dark Mode";
document.getElementById("darkDesc").innerText="Toggle theme";

document.getElementById("languageTitle").innerText="Language";
document.getElementById("languageDesc").innerText="Select your preferred language";

document.getElementById("logoutBtn").innerText="Logout";
document.getElementById("accountLogged").innerText="You are logged in as User";
}

/* FILIPINO */

if(lang==="ph"){

    document.getElementById("logoutTitle").innerText="Kumpirmahin ang Pag-logout";
document.getElementById("logoutMessage").innerText="Sigurado ka bang gusto mong umalis?";
document.getElementById("logoutConfirm").innerText="Umalis";
document.getElementById("cancelBtn").innerText="Kanselahin";
document.getElementById("settingsHeader").innerText="Settings Page";
document.getElementById("settingsTitle").innerText="Mga Setting ng Account";

document.getElementById("settingsDesc").innerText=
"I-personalize ang iyong interface, pamahalaan ang iyong account, at siguraduhin ang iyong session.";

document.getElementById("accountTitle").innerText="Mga Setting ng Account";

document.getElementById("darkTitle").innerText="Dark Mode";
document.getElementById("darkDesc").innerText="Palitan ang tema";

document.getElementById("languageTitle").innerText="Wika";
document.getElementById("languageDesc").innerText="Piliin ang iyong gustong wika";

document.getElementById("logoutBtn").innerText="Umalis";
document.getElementById("accountLogged").innerText="Naka-log in ka bilang User";
}

/* KOREAN */

if(lang==="kr"){

    document.getElementById("logoutTitle").innerText="로그아웃 확인";
document.getElementById("logoutMessage").innerText="정말 로그아웃 하시겠습니까?";
document.getElementById("logoutConfirm").innerText="로그아웃";
document.getElementById("cancelBtn").innerText="취소";
document.getElementById("settingsHeader").innerText="설정 페이지";
document.getElementById("settingsTitle").innerText="계정 설정";

document.getElementById("settingsDesc").innerText=
"인터페이스를 개인화하고 계정을 관리하며 세션을 보호하세요.";

document.getElementById("accountTitle").innerText="계정 설정";

document.getElementById("darkTitle").innerText="다크 모드";
document.getElementById("darkDesc").innerText="테마 전환";

document.getElementById("languageTitle").innerText="언어";
document.getElementById("languageDesc").innerText="원하는 언어 선택";

document.getElementById("logoutBtn").innerText="로그아웃";
document.getElementById("accountLogged").innerText="사용자로 로그인했습니다";
}

/* SIDEBAR */

document.getElementById("navHome").innerText=
lang==="kr"?"홈":lang==="ph"?"Tahanan":"Home";

document.getElementById("navAbout").innerText=
lang==="kr"?"소개":lang==="ph"?"Tungkol":"About";

document.getElementById("navContact").innerText=
lang==="kr"?"연락처":lang==="ph"?"Kontak":"Contact";

document.getElementById("navSample").innerText=
lang==="kr"?"이력서":lang==="ph"?"Halimbawa":"Sample";

document.getElementById("navSettings").innerText=
lang==="kr"?"설정":lang==="ph"?"Mga Setting":"Settings";

}

window.addEventListener("load",function(){

applyLanguage();

if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}

});
</script>
<script>
    window.addEventListener("load", function(){

/* RESTORE DARK MODE */

if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}

/* RESTORE LANGUAGE */

let savedLang = localStorage.getItem("language");

if(savedLang){
document.getElementById("languageSelect").value = savedLang;
}

});
function openModal(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("logoutModal").style.display = "none";
}
</script>
<script>

function openModal(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("logoutModal").style.display = "none";
}

/* DARK MODE TOGGLE */
function toggleDarkMode(){

    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    }else{
        localStorage.setItem("theme","light");
    }

}

/* RESTORE THEME */
window.onload = function(){

    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark-mode");
    }

}

</script>
<script>
document.getElementById("languageSelect").addEventListener("change",function(){

let lang=this.value;

localStorage.setItem("language",lang);

location.reload();

});
</script>
</body>
</html>