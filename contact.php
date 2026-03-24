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
<title>Contact - Jhed Strings PH</title>
<link rel="stylesheet" href="styled.css">
<link rel="icon" type="image/x-icon" href="images/Gemini_Generated_Image_15zxc815zxc815zx.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<style>
    
</style>
<body>
<?php if(isset($_GET['success'])): ?>
<div class="success-modal" id="successModal">
    <div class="success-box">
        <div class="success-icon">✔</div>
        <h2 id="msgTitle">Message Sent!</h2>
<p id="msgDesc">Your message has been successfully sent.</p>
<button type="submit" class="contact-btn" id="contactBtn">Send Message</button>
    </div>
</div>
<?php endif; ?>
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

<a href="contact.php" class="active">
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

</div>
</div>

<div class="main">

    <div class="top-header">
      <h3 id="contactHeader">Contact Page</h3>
       
    </div>

    <!-- COVER -->
    <div class="profile-cover">
        <img src="images/320916136_548062427204592_689630771658686084_n.jpg" alt="Cover Photo">
    </div>

    <!-- PROFILE -->
    <div class="profile-section">
        <div class="profile-pic">
            <img src="images/72516afe-2ff6-4741-a9c1-ab9cfadd6890.jpg" alt="Profile Picture">
        </div>

        <div class="profile-info">
           <h2 id="profileName">Jhedrick I. Palaganas</h2>
           <p id="profileRole">BSIT Student | Aspiring Web Developer</p>
            <span class="badge" id="availabilityBadge">
Available on Saturday to Sunday
</span>
        </div>
    </div>

    <!-- INTRO -->
    <div class="contact-intro">
        <h2 id="contactTitle">Let’s Connect</h2>
        <p id="contactDesc">
I am available for projects, collaborations, and consultations every Saturday and Sunday. Feel free to contact me through the platforms below.
</p>
    </div>

    <!-- CONTACT GRID -->
    <div class="contact-card-premium">
        <div class="contact-grid">
            <div>
                <i class="fa-solid fa-envelope"></i>
              <h4 id="emailTitle">Email</h4>
                <p>palaganasexample@gmail.com</p>
            </div>

            <div>
                <i class="fa-solid fa-phone"></i>
            <h4 id="phoneTitle">Phone</h4>
                <p id="phoneNum">09987654321</p>
            </div>

            <div>
                <i class="fa-brands fa-github"></i>
                <h4 id="githubTitle">Github</h4>
                <p>github.com/jhed.palaganas</p>
            </div>

            <div>
                <i class="fa-brands fa-facebook"></i>
               <h4 id="facebookTitle">Facebook</h4>
                <p>facebook.com/jhed.palaganas</p>
            </div>

            <div>
                <i class="fa-brands fa-instagram"></i>
                <h4 id="instagramTitle">Instagram</h4>
                <p>instagram.com/jhed.palaganas</p>
            </div>

            <div>
                <i class="fa-brands fa-discord"></i>
               <h4 id="discordTitle">Discord</h4>
                <p>discord.com/jhed.palaganas</p>
            </div>
        </div>

       <form action="send_message.php" method="POST">

<textarea class="premium-textarea" name="message" placeholder="Type your message..." required></textarea>

<br><br>

<button type="submit" class="contact-btn">Send Message</button>

</form>
    </div>

</div>

<script>
if(window.location.search.includes("success=1")){
    // remove query after showing modal
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

<script>
function closeModal(){
    document.getElementById("successModal").style.display = "none";
}
</script>

<script>
setTimeout(()=>{
    let modal = document.getElementById("successModal");
    if(modal){
        modal.style.display = "none";
    }
},3000);
</script>
<script>

function toggleDarkMode(){

    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    }else{
        localStorage.setItem("theme","light");
    }

}

window.onload = function(){

    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark-mode");
    }

}

</script>
<script>

function applyLanguage(){

let lang=(localStorage.getItem("language")||"en").toLowerCase();

/* ENGLISH */

if(lang==="en"){

    document.getElementById("navHome").innerText="Home";
document.getElementById("navAbout").innerText="About";
document.getElementById("navContact").innerText="Contact";
document.getElementById("navSample").innerText="Sample";
document.getElementById("navSettings").innerText="Settings";
document.getElementById("contactHeader").innerText="Contact Page";

document.getElementById("profileRole").innerText=
"BSIT Student | Aspiring Web Developer";

document.getElementById("profileName").innerText =
"Jhedrick I. Palaganas";

document.getElementById("availabilityBadge").innerText=
"Available on Saturday to Sunday";

document.getElementById("contactTitle").innerText="Let’s Connect";

document.getElementById("contactDesc").innerText=
"I am available for projects, collaborations, and consultations every Saturday and Sunday. Feel free to contact me through the platforms below.";

document.getElementById("emailTitle").innerText="Email";
document.getElementById("phoneTitle").innerText="Phone";
document.getElementById("githubTitle").innerText="Github";
document.getElementById("facebookTitle").innerText="Facebook";
document.getElementById("instagramTitle").innerText="Instagram";
document.getElementById("discordTitle").innerText="Discord";

document.getElementById("contactBtn").innerText="Send Message";
document.getElementById("msgTitle").innerText="Message Sent!";
document.getElementById("msgDesc").innerText="Your message has been successfully sent.";
document.getElementById("msgBtn").innerText="OK";
}

/* FILIPINO */

if(lang==="ph"){

    document.getElementById("navHome").innerText="Tahanan";
document.getElementById("navAbout").innerText="Tungkol";
document.getElementById("navContact").innerText="Kontak";
document.getElementById("navSample").innerText="Halimbawa";
document.getElementById("navSettings").innerText="Mga Setting";
document.getElementById("contactHeader").innerText="Contact Page";

document.getElementById("profileRole").innerText=
"BSIT Student | Nais Maging Web Developer";

document.getElementById("profileName").innerText =
"Jhedrick I. Palaganas";

document.getElementById("availabilityBadge").innerText=
"Available tuwing Sabado at Linggo";

document.getElementById("contactTitle").innerText="Makipag-ugnayan";

document.getElementById("contactDesc").innerText=
"Ako ay available para sa mga proyekto, collaboration, at consultation tuwing Sabado at Linggo. Maaari ninyo akong kontakin sa mga platform sa ibaba.";

document.getElementById("emailTitle").innerText="Email";
document.getElementById("phoneTitle").innerText="Telepono";
document.getElementById("githubTitle").innerText="Github";
document.getElementById("facebookTitle").innerText="Facebook";
document.getElementById("instagramTitle").innerText="Instagram";
document.getElementById("discordTitle").innerText="Discord";

document.getElementById("contactBtn").innerText="Magpadala ng Mensahe";
document.getElementById("msgTitle").innerText="Naipadala na ang Mensahe!";
document.getElementById("msgDesc").innerText="Matagumpay na naipadala ang iyong mensahe.";
document.getElementById("msgBtn").innerText="OK";
}

/* KOREAN */

if(lang==="kr"){
document.getElementById("phoneNum").innerText =
"영구구팔칠육오사삼이일";
document.getElementById("navHome").innerText="홈";
document.getElementById("navAbout").innerText="소개";
document.getElementById("navContact").innerText="연락처";
document.getElementById("navSample").innerText="샘플";
document.getElementById("navSettings").innerText="설정";

document.getElementById("contactHeader").innerText="연락처 페이지";

document.getElementById("profileRole").innerText=
"BSIT 학생 | 웹 개발자 지망생";

document.getElementById("availabilityBadge").innerText=
"토요일과 일요일에 가능";

document.getElementById("profileName").innerText =
"제드릭 팔라가나스";

document.getElementById("contactTitle").innerText="연락하기";

document.getElementById("contactDesc").innerText=
"저는 토요일과 일요일에 프로젝트, 협업 및 상담이 가능합니다. 아래 플랫폼을 통해 언제든지 연락해 주세요.";

document.getElementById("emailTitle").innerText="이메일";
document.getElementById("phoneTitle").innerText="전화번호";
document.getElementById("githubTitle").innerText="깃허브";
document.getElementById("facebookTitle").innerText="페이스북";
document.getElementById("instagramTitle").innerText="인스타그램";
document.getElementById("discordTitle").innerText="디스코드";

document.getElementById("contactBtn").innerText="메시지 보내기";
document.getElementById("msgTitle").innerText="메시지 전송 완료!";
document.getElementById("msgDesc").innerText="메시지가 성공적으로 전송되었습니다.";
document.getElementById("msgBtn").innerText="확인";
}

}

/* LOAD PAGE SETTINGS */

window.addEventListener("load",function(){

applyLanguage();

if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}

});

</script>

</body>
</html>