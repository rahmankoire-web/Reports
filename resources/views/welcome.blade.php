<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your School Name | Secondary School Portal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;color:#17243b;background:#f5f7fb;line-height:1.6}
header{background:#071b38;color:white;padding:18px 7%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px}
.brand{display:flex;align-items:center;gap:12px}
.logo{width:48px;height:48px;background:#d8ad48;color:#071b38;border-radius:50%;display:grid;place-items:center;font-weight:bold}
.brand h2{font-size:20px}.brand small{color:#e6bd5b;letter-spacing:2px}
nav{display:flex;gap:20px;flex-wrap:wrap}
nav a{color:white;text-decoration:none;font-size:14px}
nav a:hover{color:#e6bd5b}
.hero{min-height:500px;padding:85px 8%;display:flex;align-items:center;color:white;background:linear-gradient(90deg,rgba(5,22,48,.95),rgba(5,22,48,.62)),url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1800&q=85') center/cover}
.hero-content{max-width:700px}
.tag{color:#e6bd5b;font-weight:bold;letter-spacing:3px;font-size:13px}
.hero h1{font-size:clamp(36px,6vw,62px);line-height:1.12;margin:18px 0}
.hero p{font-size:17px;color:#e2e8f0;max-width:590px}
.actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:30px}
.btn{padding:14px 24px;border-radius:5px;text-decoration:none;font-weight:bold;display:inline-block}
.gold{background:#d8ad48;color:#071b38}
.outline{border:1px solid white;color:white}
section{padding:65px 8%}
.section-title{text-align:center;margin-bottom:35px}
.section-title h2{font-size:30px;color:#071b38}
.section-title p{color:#697589}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:22px}
.card{background:white;padding:28px;border-radius:10px;box-shadow:0 5px 22px #10234412;border-top:4px solid #d8ad48}
.symbol{font-size:30px;margin-bottom:12px}
.card h3{color:#071b38;margin-bottom:9px}
.card p{color:#697589;font-size:14px}
.card a{display:inline-block;margin-top:17px;color:#a77b1f;text-decoration:none;font-weight:bold}
.about{background:#eaf0f7}
.about-inner{max-width:850px;margin:auto;text-align:center}
.about h2{font-size:30px;color:#071b38;margin-bottom:15px}
.about p{color:#536176}
.notice{background:#071b38;color:white;text-align:center;padding:40px 8%}
.notice h2{color:#e6bd5b;margin-bottom:10px}
footer{background:#041329;color:#cbd5e1;padding:35px 8%;text-align:center}
footer strong{color:#e6bd5b}
@media(max-width:650px){header{padding:16px 5%}nav{gap:13px}.hero{padding:65px 6%;min-height:440px}section{padding:48px 6%}}
</style>
</head>
<body>
<header>
<div class="brand">
<div class="logo">SS</div>
<div><h2>Your School Name</h2><small>SECONDARY SCHOOL PORTAL</small></div>
</div>
<nav>
<a href="#home">Home</a>
<a href="#about">About</a>
<a href="#academics">Academics</a>
<a href="#portal">Portal</a>
<a href="#contact">Contact</a>
</nav>
</header>

<main>
<div class="hero" id="home">
<div class="hero-content">
<div class="tag">WELCOME TO YOUR SCHOOL</div>
<h1>Building Knowledge.<br>Inspiring Excellence.</h1>
<p>A modern digital platform connecting school administrators, teachers, students and parents for better academic management and communication.</p>
<div class="actions">
<a class="btn gold" href="#portal">Access School Portal</a>
<a class="btn outline" href="#about">Discover Our School</a>
</div>
</div>
</div>

<section id="portal">
<div class="section-title">
<h2>Portal Access</h2>
<p>Select your account type to access the school system.</p>
</div>
<div class="cards">
<div class="card"><div class="symbol">🎓</div><h3>Student Portal</h3><p>Access academic information, marks and published report cards.</p><a href="/login">Student Login →</a></div>
<div class="card"><div class="symbol">👨‍🏫</div><h3>Teacher Portal</h3><p>Manage assessments and submit student marks.</p><a href="/login">Teacher Login →</a></div>
<div class="card"><div class="symbol">🛡️</div><h3>Administrator</h3><p>Manage students, teachers, classes, subjects and school records.</p><a href="/login">Administrator Login →</a></div>
<div class="card"><div class="symbol">👨‍👩‍👧</div><h3>Parent Portal</h3><p>View published academic reports and follow student progress.</p><a href="/login">Parent Login →</a></div>
</div>
</section>

<section class="about" id="about">
<div class="about-inner">
<h2>Welcome to Our School</h2>
<p>Our school management platform supports effective administration, transparent academic assessment and communication between teachers, students and parents.</p>
</div>
</section>

<section id="academics">
<div class="section-title">
<h2>Academic Management</h2>
<p>Everything needed to organise secondary school academic records.</p>
</div>
<div class="cards">
<div class="card"><h3>Student Management</h3><p>Register students and organise class records.</p></div>
<div class="card"><h3>Teacher Management</h3><p>Organise staff accounts and teaching responsibilities.</p></div>
<div class="card"><h3>Academic Assessment</h3><p>Manage marks, grades and assessments.</p></div>
<div class="card"><h3>Report Cards</h3><p>Generate and publish student academic reports.</p></div>
</div>
</section>

<div class="notice">
<h2>Education. Discipline. Excellence.</h2>
<p>Working together for a brighter academic future.</p>
</div>
</main>

<footer id="contact">
<strong>Your School Name</strong>
<p>Secondary School Management and Academic Portal</p>
<p>© {{ date('Y') }} All rights reserved.</p>
</footer>
</body>
</html>
