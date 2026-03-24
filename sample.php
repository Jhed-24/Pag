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
<title>Resume - Jhed Strings PH</title>
<link rel="stylesheet" href="styled.css">
<link rel="icon" type="image/x-icon" href="images/Gemini_Generated_Image_15zxc815zxc815zx.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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

<a href="sample.php" class="active">
<i class="fa-solid fa-file"></i>
<span id="navSample">Sample</span>
</a>

<a href="settings.php">
<i class="fa-solid fa-gear"></i>
<span id="navSettings">Settings</span>
</a>

</div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<!-- TOP HEADER -->
<div class="top-header">
   <h3 id="resumeHeader">Resume Page</h3>
    
</div>

<!-- HERO TITLE -->
<div class="products-hero">
  <h1 id="resumeTitle">My Resume</h1>
<p id="resumeDesc">
A detailed overview of my education, technical skills, and projects.
</p>
</div>

<!-- RESUME CONTAINER -->
<div class="resume-modern">

    <!-- LEFT SIDE -->
    <div class="resume-left">

        <div class="resume-profile">
            <img src="images/72516afe-2ff6-4741-a9c1-ab9cfadd6890.jpg" alt="Profile Photo">
            <h1 id="profileName">Jhedrick I. Palaganas</h1>
          <p id="resumeRole">BSIT Student | Aspiring Web Developer</p>
        </div>

        <div class="resume-block">
           <h3 id="contactTitle">Contact</h3>
           <p><i class="fa-solid fa-envelope"></i> <span id="emailLabel">Email</span>: palaganasexample@gmail.com</p>
<p>
<i class="fa-solid fa-phone"></i> 
<span id="phoneLabel">Phone</span>: 
<span id="phoneNumber">09987654321</span>
</p>
            <p><i class="fa-solid fa-location-dot"></i> Malasiqui, Philippines</p>
        </div>

        <div class="resume-block">
            <h3 id="skillsTitle">Technical Skills</h3>
            <ul>
                <li>HTML5 & CSS3</li>
                <li>PHP</li>
                <li>MySQL</li>
                <li>JavaScript</li>
                <li>Responsive Web Design</li>
            </ul>
        </div>

        <div class="resume-block">
            <h3 id="toolsTitle">Tools & Technologies</h3>
            <ul>
                <li>Visual Studio Code</li>
                <li>Visual Studio</li>
                <li>Sublime</li>
                <li>XAMPP</li>
                <li>Git & GitHub</li>
                <li>Bootstrap</li>
            </ul>
        </div>

        <div class="resume-block">
        <h3 id="certTitle">Certifications</h3>
            <ul>
                <li>Web Development Fundamentals</li>
                <li>Database Management Basics</li>
            </ul>
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="resume-right">

        <div class="resume-section">
           <h2 id="summaryTitle">Profile Summary</h2>
           <p id="summaryText">
Passionate BSIT student dedicated to developing secure, responsive, and modern web applications. Experienced in building dashboard systems with authentication, product management, and user account features.
</p>
        </div>

     <div class="resume-section" id="educationContent">
    <h2 id="educationTitle">Education</h2>

    <p><strong>Bachelor of Science in Information Technology</strong></p>
    <p>University of Eastern Pangasinan</p>
    <p>2024 - Present</p>
    <br>

    <p><strong>Senior High School</strong></p>
    <p>Tobor National High School</p>
    <p>TVL Strand</p>
    <p>With Honor</p>
    <p>2021 - 2023</p>
    <br>

    <p><strong>Junior High School</strong></p>
    <p>Tobor National High School</p>
     <p>With Honor</p>
    <p>2017 - 2021</p>
    <br>

    <p><strong>Elementary</strong></p>
    <p>Tobor Elementary School</p>
    <p>2010 - 2017</p>

</div>

      <div class="resume-section">
<h2 id="projectTitle">Major Project</h2>
<p><strong>Jhed Strings PH</strong></p>

<ul id="projectList">
                <li>Developed secure login & session authentication</li>
                <li>Designed modern and responsive dashboard UI</li>
                <li>Implemented logout confirmation modal</li>
                <li>Integrated product display system</li>
                <li>Applied structured CSS layout design</li>
            </ul>
        </div>

    <div class="resume-section">

<h2 id="trainingTitle">Training & Learning</h2>

<ul id="trainingList">
<li>Self-study in Web Development</li>
<li>Practice in PHP and MySQL database systems</li>
<li>Experience in building dashboard UI</li>
<li>Continuous learning in modern web technologies</li>
</ul>
</div>

       <div class="resume-section">

<h2 id="strengthTitle">Key Strengths</h2>

<ul id="strengthList">
                <li>Strong attention to UI/UX design</li>
                <li>Clean and organized code structure</li>
                <li>Fast learner and adaptable</li>
                <li>Team collaboration skills</li>
            </ul>
        </div>

    <div class="resume-section" id="referenceContent">
<h2 id="referenceTitle">Character References</h2>

<p><strong>Cliford Cabreros</strong></p>
<p>BSCE Student</p>
<p>University of Eastern Pangasinan</p>
<p>Contact: 09123456789</p>

<br>

<p><strong>Jonathan Jimenez</strong></p>
<p>BSCRIM Student</p>
<p>University of Eastern Pangasinan</p>
<p>Contact: 09234567890</p>

</div>

        <div class="resume-section">
         <h2 id="careerTitle">Career Objective</h2>
           <p id="careerText">
To become a professional full-stack web developer capable of creating scalable, secure, and enterprise-level applications.
</p>
        </div>

    </div>

</div>

</div>
<script>

function applyLanguage(){

let lang=(localStorage.getItem("language")||"en").toLowerCase();

/* ENGLISH */

if(lang==="en"){
document.getElementById("educationContent").innerHTML = `
<h2 id="educationTitle">Education</h2>

<p><strong>Bachelor of Science in Information Technology</strong></p>
<p>University of Eastern Pangasinan</p>
<p>2024 - Present</p><br>

<p><strong>Senior High School</strong></p>
<p>Tobor National High School</p>
<p>TVL Strand</p>
<p>With Honor</p>
<p>2021 - 2023</p><br>

<p><strong>Junior High School</strong></p>
<p>Tobor National High School</p>
<p>With Honor</p>
<p>2017 - 2021</p><br>

<p><strong>Elementary</strong></p>
<p>Tobor Elementary School</p>
<p>2010 - 2017</p>
`;

document.getElementById("projectList").innerHTML = `
<li>Developed secure login & session authentication</li>
<li>Designed modern and responsive dashboard UI</li>
<li>Implemented logout confirmation modal</li>
<li>Integrated product display system</li>
<li>Applied structured CSS layout design</li>
`;

document.getElementById("trainingList").innerHTML = `
<li>Self-study in Web Development</li>
<li>Practice in PHP and MySQL database systems</li>
<li>Experience in building dashboard UI</li>
<li>Continuous learning in modern web technologies</li>
`;

document.getElementById("strengthList").innerHTML = `
<li>Strong attention to UI/UX design</li>
<li>Clean and organized code structure</li>
<li>Fast learner and adaptable</li>
<li>Team collaboration skills</li>
`;

document.getElementById("referenceContent").innerHTML = `
<h2 id="referenceTitle">Character References</h2>

<p><strong>Cliford Cabreros</strong></p>
<p>BSCE Student</p>
<p>University of Eastern Pangasinan</p>
<p>Contact: 09123456789</p><br>

<p><strong>Jonathan Jimenez</strong></p>
<p>BSCRIM Student</p>
<p>University of Eastern Pangasinan</p>
<p>Contact: 09234567890</p>
`;
document.getElementById("resumeHeader").innerText="Resume Page";

document.getElementById("resumeTitle").innerText="My Resume";

document.getElementById("resumeDesc").innerText=
"A detailed overview of my education, technical skills, and projects.";

document.getElementById("resumeRole").innerText=
"BSIT Student | Aspiring Web Developer";

document.getElementById("contactTitle").innerText="Contact";

document.getElementById("skillsTitle").innerText="Technical Skills";

document.getElementById("toolsTitle").innerText="Tools & Technologies";

document.getElementById("certTitle").innerText="Certifications";

document.getElementById("summaryTitle").innerText="Profile Summary";

document.getElementById("educationTitle").innerText="Education";

document.getElementById("projectTitle").innerText="Major Project";

document.getElementById("trainingTitle").innerText="Training & Learning";

document.getElementById("strengthTitle").innerText="Key Strengths";

document.getElementById("referenceTitle").innerText="Character References";

document.getElementById("careerTitle").innerText="Career Objective";
document.getElementById("navHome").innerText="Home";
document.getElementById("navAbout").innerText="About";
document.getElementById("navContact").innerText="Contact";
document.getElementById("navSample").innerText="Sample";
document.getElementById("navSettings").innerText="Settings";
}

/* FILIPINO */

if(lang==="ph"){
document.getElementById("summaryText").innerText =
"Isang masigasig na BSIT student na nakatuon sa pagbuo ng secure, responsive, at modern web applications.";

document.getElementById("navHome").innerText="Tahanan";
document.getElementById("navAbout").innerText="Tungkol";
document.getElementById("navContact").innerText="Kontak";
document.getElementById("navSample").innerText="Halibawa";
document.getElementById("navSettings").innerText="Mga Setting";
document.getElementById("referenceContent").innerHTML = `
<h2 id="referenceTitle">Mga Character Reference</h2>

<p><strong>Cliford Cabreros</strong></p>
<p>BSCE Student</p>
<p>University of Eastern Pangasinan</p>
<p>Kontak: 09123456789</p><br>

<p><strong>Jonathan Jimenez</strong></p>
<p>BSCRIM Student</p>
<p>University of Eastern Pangasinan</p>
<p>Kontak: 09234567890</p>
`;
document.getElementById("careerText").innerText =
"Maging isang professional full-stack web developer na kayang gumawa ng scalable at secure na applications.";
document.getElementById("resumeHeader").innerText="Resume Page";

document.getElementById("resumeTitle").innerText="Aking Resume";

document.getElementById("resumeDesc").innerText=
"Isang detalyadong paglalarawan ng aking edukasyon, kasanayan, at mga proyekto.";

document.getElementById("resumeRole").innerText=
"BSIT Student | Nais Maging Web Developer";

document.getElementById("contactTitle").innerText="Kontak";

document.getElementById("skillsTitle").innerText="Mga Technical Skills";

document.getElementById("toolsTitle").innerText="Mga Tools at Teknolohiya";

document.getElementById("certTitle").innerText="Mga Sertipikasyon";

document.getElementById("summaryTitle").innerText="Buod ng Profile";

document.getElementById("educationTitle").innerText="Edukasyon";

document.getElementById("projectTitle").innerText="Pangunahing Proyekto";

document.getElementById("trainingTitle").innerText="Training at Pag-aaral";

document.getElementById("strengthTitle").innerText="Mga Lakas";

document.getElementById("referenceTitle").innerText="Character References";

document.getElementById("careerTitle").innerText="Layunin sa Karera";
document.getElementById("educationContent").innerHTML = `
<h2 id="educationTitle">Edukasyon</h2>

<p><strong>Bachelor of Science in Information Technology</strong></p>
<p>University of Eastern Pangasinan</p>
<p>2024 - Present</p><br>

<p><strong>Senior High School</strong></p>
<p>Tobor National High School</p>
<p>TVL Strand</p>
<p>With Honor</p>
<p>2021 - 2023</p><br>

<p><strong>Junior High School</strong></p>
<p>Tobor National High School</p>
<p>With Honor</p>
<p>2017 - 2021</p><br>

<p><strong>Elementary</strong></p>
<p>Tobor Elementary School</p>
<p>2010 - 2017</p>
`;

document.getElementById("projectList").innerHTML = `
<li>Nag-develop ng secure login at session authentication</li>
<li>Nagdisenyo ng modern at responsive dashboard UI</li>
<li>Nag-implement ng logout confirmation modal</li>
<li>Nag-integrate ng product display system</li>
<li>Nag-apply ng structured CSS layout</li>
`;
}

/* KOREAN */

if(lang==="kr"){
document.getElementById("phoneNumber").innerText="공구구팔칠육오사삼이일";
    document.getElementById("referenceContent").innerHTML = `
<h2 id="referenceTitle">추천인</h2>

<p><strong>클리포드 카브레로스</strong></p>
<p>토목공학 학생</p>
<p>실랑안 팡가시난 대학</p>
<p>연락처: 영 구 백 일 이 삼 사 오 육 칠 팔 구</p><br>

<p><strong>조나단 히메네즈</strong></p>
<p>범죄학 학생</p>
<p>실랑안 팡가시난 대학</p>
<p>연락처: 영 구 백 일 이 삼 사 오 육 칠 팔 구</p>
`;
document.getElementById("profileName").innerText =
"제드릭 팔라가나스";
document.getElementById("navHome").innerText="홈";
document.getElementById("navAbout").innerText="소개";
document.getElementById("navContact").innerText="연락처";
document.getElementById("navSample").innerText="이력서";
document.getElementById("navSettings").innerText="설정";    
document.getElementById("educationContent").innerHTML = `


<h2 id="educationTitle">교육</h2>

<p><strong>정보기술 학사</strong></p>
<p>실랑안 팡가시난 대학</p>
<p>이천이십사- 현재</p><br>

<p><strong>고등학교</strong></p>
<p>토보르 국립고등학교</p>
<p>TVL 과정</p>
<p>우등 졸업</p>
<p>이천이십일 - 이천이십삼</p><br>

<p><strong>중학교</strong></p>
<p>토보르 국립고등학교</p>
<p>우등 졸업</p>
<p>이천십칠 - 이천이십일</p><br>

<p><strong>초등학교</strong></p>
<p>토보르 초등학교</p>
<p>이천십 - 이천십칠</p>
`;
document.getElementById("emailLabel").innerText="이메일";
document.getElementById("phoneLabel").innerText="전화번호";
document.getElementById("projectList").innerHTML = `
<li>보안 로그인 및 세션 인증 개발</li>
<li>현대적이고 반응형 대시보드 UI 설계</li>
<li>로그아웃 확인 모달 구현</li>
<li>제품 표시 시스템 통합</li>
<li>구조화된 CSS 레이아웃 적용</li>
`;

document.getElementById("summaryText").innerText =
"보안이 뛰어나고 반응형이며 현대적인 웹 애플리케이션을 개발하는 데 열정을 가진 BSIT 학생입니다.";

document.getElementById("careerText").innerText =
"확장 가능하고 안전한 엔터프라이즈 수준의 애플리케이션을 개발할 수 있는 전문 풀스택 웹 개발자가 되는 것입니다.";
document.getElementById("resumeHeader").innerText="이력서 페이지";

document.getElementById("resumeTitle").innerText="나의 이력서";

document.getElementById("resumeDesc").innerText=
"저의 교육, 기술 및 프로젝트에 대한 자세한 개요입니다.";

document.getElementById("resumeRole").innerText=
"BSIT 학생 | 웹 개발자 지망생";

document.getElementById("contactTitle").innerText="연락처";

document.getElementById("skillsTitle").innerText="기술 능력";

document.getElementById("toolsTitle").innerText="도구 및 기술";

document.getElementById("certTitle").innerText="자격증";

document.getElementById("summaryTitle").innerText="프로필 요약";

document.getElementById("educationTitle").innerText="교육";

document.getElementById("projectTitle").innerText="주요 프로젝트";

document.getElementById("trainingTitle").innerText="교육 및 학습";

document.getElementById("strengthTitle").innerText="강점";

document.getElementById("referenceTitle").innerText="추천인";

document.getElementById("careerTitle").innerText="경력 목표";
document.getElementById("trainingList").innerHTML=`
<li>웹 개발 독학</li>
<li>PHP 및 MySQL 데이터베이스 연습</li>
<li>대시보드 UI 개발 경험</li>
<li>현대 웹 기술 지속 학습</li>
`;

document.getElementById("strengthList").innerHTML=`
<li>UI/UX 디자인에 대한 높은 관심</li>
<li>깔끔하고 체계적인 코드 구조</li>
<li>빠른 학습 능력과 적응력</li>
<li>팀 협업 능력</li>
`;
}

}

window.addEventListener("load",function(){

applyLanguage();

if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}

});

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
</body>
</html>