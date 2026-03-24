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
<title>About - Jhed Strings PH</title>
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
<i class="fa-solid fa-house"></i> <span id="navHome">Home</span>
</a>

   <a href="about.php" class="active">
<i class="fa-solid fa-circle-info"></i> <span id="navAbout">About</span>
</a>

    <a href="contact.php">
<i class="fa-solid fa-envelope"></i> <span id="navContact">Contact</span>
</a>

    <a href="sample.php">
<i class="fa-solid fa-file"></i> <span id="navSample">Sample</span>
</a>

   <a href="settings.php">
<i class="fa-solid fa-gear"></i> <span id="navSettings">Settings</span>
</a>
</div>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOP HEADER -->
    <div class="top-header">
       <h3 id="aboutHeader">About Our System Page</h3>
       
    </div>

    <!-- ABOUT CONTENT -->
    <div class="about-container">

    <div class="about-hero">
       <h1 id="aboutTitle">About Jhed Strings PH</h1>
     <p id="aboutDesc">
Jhed Strings PH is a web-based dashboard system developed using 
HTML, CSS, PHP, and MySQL. The system provides users with a secure 
authentication process, structured navigation, and organized access 
to different system pages including Home, About, Contact, Resume, 
and Settings.
</p>
    </div>

    <div class="about-grid">

        <!-- SYSTEM OVERVIEW -->
        <div class="about-card">
           <h2 id="overviewTitle">📌 System Overview</h2>
<p id="overviewDesc">
Jhed Strings PH is a personal web-based dashboard system developed using HTML, CSS, PHP, JS, and MySQL. It serves as a digital resume where personal information, profile details, and system pages such as About, Contact, and Settings are organized and easily accessible.
</p>
        </div>

        <!-- PURPOSE -->
        <div class="about-card">
            <h2 id="purposeTitle">🎯 Purpose of the System</h2>
<ul id="purposeList">
    <li>To provide secure user authentication using PHP sessions</li>
    <li>To create a structured and professional dashboard layout</li>
    <li>To improve navigation experience through organized sidebar menus</li>
    <li>To demonstrate integration of frontend and backend technologies</li>
</ul>
        </div>

        <!-- FEATURES -->
        <div class="about-card">
            <h2 id="featuresTitle">⚙️ Key Features</h2>
<ul id="featuresList">
    <li>Secure Login and Session Authentication</li>
    <li>Responsive Dashboard User Interface</li>
    <li>Fixed Sidebar Navigation</li>
    <li>Resume (Sample Output) Page</li>
    <li>Contact Page with Profile Information</li>
    <li>Settings Page with Logout Confirmation Modal</li>
</ul>
        </div>

        <!-- USER ROLES -->
        <div class="about-card">
           <h2 id="accessTitle">👤 User Access</h2>
<p id="accessDesc">
               The system allows secure login and provides access to personal information, including pages such as About, Contact, and Settings, where account details can be managed.
            </p>
        </div>

        <!-- SYSTEM WORKFLOW -->
        <div class="about-card">
            <h2 id="workflowTitle">🔄 System Workflow</h2>
<ul id="workflowList">
                <li>User logs in securely</li>
                <li>User accesses dashboard</li>
                <li>User views personal information</li>
                <li>User manages account settings</li>
                <li>User logs out securely</li>
            </ul>
        </div>

        <!-- SECURITY -->
        <div class="about-card">
           <h2 id="securityTitle">🔐 Security Measures</h2>
<ul id="securityList">
    <li>PHP Session-based authentication</li>
    <li>Restricted access to dashboard pages without login</li>
    <li>Logout confirmation modal for secure sign-out</li>
    <li>Protected direct URL access</li>
</ul>
        </div>

        <!-- TECHNOLOGIES -->
        <div class="about-card">
          <h2 id="techTitle">💻 Programming Languages Used</h2>
<ul id="techList">
    <li>HTML – Used for structuring the web pages</li>
    <li>CSS – Used for styling and creating a premium user interface</li>
    <li>PHP – Used for backend development and session management</li>
    <li>MySQL– Used for database storage and user authentication</li>
</ul>
        </div>

        
        <div class="about-card">
           <h2 id="futureTitle">🚀 Future Improvements</h2>
<ul id="futureList">
                <li>Add shopping cart functionality</li>
                <li>Online payment integration</li>
                <li>Admin dashboard management</li>
                <li>Product search & filtering system</li>
                <li>& More</li>
            </ul>
        </div>
        <div class="about-card">
    <h2 id="skillsTitle">🧠 Skills Demonstrated</h2>
<ul id="skillsList">
        <li>Frontend Development</li>
        <li>Backend Integration</li>
        <li>Database Management</li>
        <li>User Interface Design</li>
    </ul>
</div>

    </div>
</div>
</div>
<script>

function toggleDarkMode(){

    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    }else{
        localStorage.setItem("theme","light");
    }

}

window.addEventListener("load", function(){

applyLanguage();

if(localStorage.getItem("theme") === "dark"){
document.body.classList.add("dark-mode");
}

});
</script>

<script>
    function applyLanguage(){

let lang = (localStorage.getItem("language") || "en").toLowerCase();

/* ENGLISH */

if(lang === "en"){
document.getElementById("navHome").innerText="Home";
document.getElementById("navAbout").innerText="About";
document.getElementById("navContact").innerText="Contact";
document.getElementById("navSample").innerText="Sample";
document.getElementById("navSettings").innerText="Settings";

document.getElementById("aboutHeader").innerText="About Our System Page";
document.getElementById("aboutTitle").innerText="About Jhed Strings PH";

document.getElementById("aboutDesc").innerText=
"Jhed Strings PH is a web-based dashboard system developed using HTML, CSS, PHP, and MySQL.";

document.getElementById("overviewTitle").innerText="📌 System Overview";

document.getElementById("overviewDesc").innerText=
"Jhed Strings PH is a web-based dashboard system developed using HTML, CSS, PHP, JS, and MySQL. The system provides users with a secure authentication process, structured navigation, and organized access to different system pages including Home, About, Contact, Resume, and Settings.";

document.getElementById("purposeTitle").innerText="🎯 Purpose of the System";

document.getElementById("purposeList").innerHTML=
`
<li>To provide secure user authentication using PHP sessions</li>
<li>To create a structured and professional dashboard layout</li>
<li>To improve navigation experience through organized sidebar menus</li>
<li>To demonstrate integration of frontend and backend technologies</li>
`;
document.getElementById("skillsTitle").innerText="🧠 Skills Demonstrated";

document.getElementById("skillsList").innerHTML=
`
<li>Frontend Development</li>
<li>Backend Integration</li>
<li>Database Management</li>
<li>User Interface Design</li>
`;
document.getElementById("featuresTitle").innerText="⚙️ Key Features";

document.getElementById("featuresList").innerHTML=
`
<li>Secure Login and Session Authentication</li>
<li>Responsive Dashboard User Interface</li>
<li>Fixed Sidebar Navigation</li>
<li>Resume (Sample Output) Page</li>
<li>Contact Page with Profile Information</li>
<li>Settings Page with Logout Confirmation Modal</li>
`;

document.getElementById("accessTitle").innerText="👤 User Access";

document.getElementById("accessDesc").innerText=
"The system allows secure login and provides access to personal information. Users can navigate system pages such as About, Contact, and Settings, and manage their account details.";

document.getElementById("workflowTitle").innerText="🔄 System Workflow";

document.getElementById("workflowList").innerHTML=
`
<li>User logs in securely</li>
<li>User accesses dashboard</li>
<li>User views personal information</li>
<li>User manages account settings</li>
<li>User logs out securely</li>
`;

document.getElementById("securityTitle").innerText="🔐 Security Measures";

document.getElementById("securityList").innerHTML=
`
<li>PHP Session-based authentication</li>
<li>Restricted access to dashboard pages without login</li>
<li>Logout confirmation modal for secure sign-out</li>
<li>Protected direct URL access</li>
`;

document.getElementById("techTitle").innerText="💻 Programming Languages Used";

document.getElementById("techList").innerHTML=
`
<li>HTML – Used for structuring the web pages</li>
<li>CSS – Used for styling and creating a premium user interface</li>
<li>PHP – Used for backend development and session management</li>
<li>MySQL – Used for database storage and user authentication</li>
`;

document.getElementById("futureTitle").innerText="🚀 Future Improvements";

document.getElementById("futureList").innerHTML=
`
<li>Profile picture upload functionality</li>
<li>Editable resume or profile section</li>
<li>Dark mode customization</li>
<li>Multi-user support</li>
<li>& More</li>
`;

}

/* FILIPINO */

if(lang==="ph"){
document.getElementById("navHome").innerText="Tahanan";
document.getElementById("navAbout").innerText="Tungkol";
document.getElementById("navContact").innerText="Kontak";
document.getElementById("navSample").innerText="Halimbawa";
document.getElementById("navSettings").innerText="Mga Setting";

document.getElementById("aboutHeader").innerText="Tungkol sa System Page";
document.getElementById("aboutTitle").innerText="Tungkol sa Jhed Strings PH";

document.getElementById("aboutDesc").innerText=
"Ang Jhed Strings PH ay isang web-based dashboard system na ginawa gamit ang HTML, CSS, PHP, at MySQL.";

document.getElementById("overviewTitle").innerText="📌 Pangkalahatang Impormasyon";

document.getElementById("accessDesc").innerText=
"Pinapayagan ng system ang secure login at nagbibigay ng access sa personal na impormasyon. Maaaring i-navigate ang mga pahina tulad ng About, Contact, at Settings at pamahalaan ang account.";

document.getElementById("purposeTitle").innerText="🎯 Layunin ng System";

document.getElementById("purposeList").innerHTML=
`
<li>Magbigay ng secure user authentication gamit ang PHP sessions</li>
<li>Lumikha ng maayos at professional dashboard layout</li>
<li>Pahusayin ang navigation gamit ang organized sidebar</li>
<li>Ipakita ang integration ng frontend at backend technologies</li>
`;
document.getElementById("skillsTitle").innerText="🧠 Mga Kakayahang Ipinakita";

document.getElementById("skillsList").innerHTML=
`
<li>Frontend Development</li>
<li>Backend Integration</li>
<li>Pamamahala ng Database</li>
<li>Disenyo ng User Interface</li>
`;
document.getElementById("featuresTitle").innerText="⚙️ Mga Pangunahing Feature";

document.getElementById("featuresList").innerHTML=
`
<li>Secure Login at Session Authentication</li>
<li>Responsive Dashboard User Interface</li>
<li>Fixed Sidebar Navigation</li>
<li>Resume (Sample Output) Page</li>
<li>Contact Page na may Profile Information</li>
<li>Settings Page na may Logout Confirmation</li>
`;

document.getElementById("accessTitle").innerText="👤 Access ng User";

document.getElementById("accessDesc").innerText=
"Pinapayagan ng system ang mga registered users na mag login nang secure at pamahalaan ang kanilang account.";

document.getElementById("workflowTitle").innerText="🔄 Proseso ng System";

document.getElementById("workflowList").innerHTML=
`
<li>Mag login ang user nang secure</li>
<li>Mag access ng dashboard</li>
<li>Tingnan ang personal na impormasyon</li>
<li>Pamahalaan ang account settings</li>
<li>Mag logout nang secure</li>
`;

document.getElementById("securityTitle").innerText="🔐 Mga Security Measures";

document.getElementById("securityList").innerHTML=
`
<li>PHP session-based authentication</li>
<li>Restricted access kapag hindi naka login</li>
<li>Logout confirmation modal</li>
<li>Proteksyon laban sa direct URL access</li>
`;

document.getElementById("techTitle").innerText="💻 Mga Programming Language na Ginamit";

document.getElementById("techList").innerHTML=
`
<li>HTML – Para sa structure ng web pages</li>
<li>CSS – Para sa styling at UI design</li>
<li>PHP – Para sa backend at session management</li>
<li>MySQL – Para sa database storage</li>
`;

document.getElementById("futureTitle").innerText="🚀 Mga Susunod na Improvement";

document.getElementById("futureList").innerHTML=
`
<li>Magdagdag ng shopping cart</li>
<li>Online payment integration</li>
<li>Admin dashboard management</li>
<li>Product search at filtering</li>
<li>At iba pa</li>
`;

}

/* KOREAN */

if(lang==="kr"){

document.getElementById("aboutTitle").innerText="Jhed Strings PH 소개";

document.getElementById("aboutDesc").innerText=
"Jhed Strings PH는 HTML, CSS, PHP, MySQL을 사용하여 개발된 웹 기반 대시보드 시스템입니다.";

document.getElementById("overviewTitle").innerText="📌 시스템 개요";

document.getElementById("overviewDesc").innerText=
"Jhed Strings PH는 HTML, CSS, PHP, JS, MySQL을 사용하여 개발된 웹 기반 대시보드 시스템입니다.";

document.getElementById("purposeTitle").innerText="🎯 시스템 목적";

document.getElementById("purposeList").innerHTML=
`
<li>PHP 세션을 이용한 안전한 사용자 인증 제공</li>
<li>전문적인 대시보드 레이아웃 구축</li>
<li>정리된 사이드바 메뉴를 통한 탐색 경험 향상</li>
<li>프론트엔드와 백엔드 기술 통합 시연</li>
`;
document.getElementById("skillsTitle").innerText="🧠 기술 역량";

document.getElementById("skillsList").innerHTML=
`
<li>프론트엔드 개발</li>
<li>백엔드 통합</li>
<li>데이터베이스 관리</li>
<li>사용자 인터페이스 디자인</li>
`;
document.getElementById("featuresTitle").innerText="⚙️ 주요 기능";

document.getElementById("featuresList").innerHTML=
`
<li>보안 로그인 및 세션 인증</li>
<li>반응형 대시보드 사용자 인터페이스</li>
<li>고정 사이드바 네비게이션</li>
<li>이력서 (샘플 출력) 페이지</li>
<li>프로필 정보가 포함된 연락처 페이지</li>
<li>로그아웃 확인 모달이 있는 설정 페이지</li>
`;

document.getElementById("accessTitle").innerText="👤 사용자 접근";

document.getElementById("accessDesc").innerText=
"등록된 사용자는 안전하게 로그인하여 대시보드에 접근하고 계정 설정을 관리할 수 있습니다.";

document.getElementById("workflowTitle").innerText="🔄 시스템 흐름";

document.getElementById("workflowList").innerHTML=
`
<li>사용자 로그인</li>
<li>대시보드 접근</li>
<li>시스템 페이지 탐색</li>
<li>계정 설정 관리</li>
<li>안전한 로그아웃</li>
`;

document.getElementById("securityTitle").innerText="🔐 보안 기능";

document.getElementById("securityList").innerHTML=
`
<li>PHP 세션 기반 인증</li>
<li>로그인 없이 대시보드 접근 제한</li>
<li>로그아웃 확인 모달</li>
<li>직접 URL 접근 보호</li>
`;

document.getElementById("techTitle").innerText="💻 사용된 프로그래밍 언어";

document.getElementById("techList").innerHTML=
`
<li>HTML – 웹 페이지 구조</li>
<li>CSS – 스타일 및 UI 디자인</li>
<li>PHP – 백엔드 및 세션 관리</li>
<li>MySQL – 데이터베이스 저장</li>
`;

document.getElementById("futureTitle").innerText="🚀 향후 개선 사항";

document.getElementById("futureList").innerHTML=
`
<li>쇼핑 카트 기능 추가</li>
<li>온라인 결제 시스템</li>
<li>관리자 대시보드</li>
<li>제품 검색 및 필터 시스템</li>
<li>추가 기능 예정</li>
`;
document.getElementById("navHome").innerText="홈";
document.getElementById("navAbout").innerText="소개";
document.getElementById("navContact").innerText="연락처";
document.getElementById("navSample").innerText="샘플";
document.getElementById("navSettings").innerText="설정";

document.getElementById("aboutHeader").innerText="시스템 소개 페이지";
}

}
</script>
</body>
</html>