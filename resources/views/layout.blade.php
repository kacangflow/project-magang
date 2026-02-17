<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Servis iPhone & MacBook Pekanbaru | Dokterappleid</title>

<meta name="description" content="Servis iPhone & MacBook terpercaya di Pekanbaru. Booking cepat, harga transparan, teknisi profesional & bergaransi.">
<meta name="keywords" content="servis iphone pekanbaru, servis macbook pekanbaru, ganti lcd iphone pekanbaru, service apple pekanbaru">
<meta name="author" content="Dokterappleid">

<meta property="og:title" content="Dokterappleid - Servis Apple Pekanbaru">
<meta property="og:description" content="Servis iPhone & MacBook cepat, aman, dan bergaransi.">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ asset('images/hero.jpg') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">


{{-- Google Font Premium --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

{{-- Bootstrap --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

{{-- AOS --}}
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>

/* ================= GLOBAL ================= */
/* ================= GLOBAL ================= */
:root{
    --primary:#0d6efd;
    --dark:#0f172a;
    --light:#f8f9fa;
    --gradient:linear-gradient(135deg,#0d6efd,#6610f2);
}

body{
    font-family:'Poppins',sans-serif;
    scroll-behavior:smooth;
    background:var(--light);
}

/* ================= SECTION ================= */
.section{
    padding:100px 0;
}

/* ================= NAVBAR GOD MODE ================= */
.navbar-glass{
    position:fixed;
    top:0;
    width:100%;
    z-index:999;
    padding:18px 0;
    backdrop-filter:blur(25px);
    background:rgba(10,15,30,.55);
    border-bottom:1px solid rgba(255,255,255,.06);
    transition:all .4s cubic-bezier(.16,1,.3,1);
    overflow:hidden;
}

/* Aurora animated background */
.navbar-glass::before{
    content:"";
    position:absolute;
    inset:-200%;
    background:
        radial-gradient(circle at 30% 50%,rgba(99,102,241,.25),transparent 40%),
        radial-gradient(circle at 70% 50%,rgba(59,130,246,.25),transparent 40%);
    animation:auroraMove 15s linear infinite;
    z-index:-1;
}

@keyframes auroraMove{
    0%{transform:translateX(0);}
    100%{transform:translateX(-50%);}
}

/* Animated bottom beam */
.navbar-glass::after{
    content:"";
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    height:2px;
    background:linear-gradient(90deg,#6366f1,#3b82f6,#6366f1);
    background-size:200% 100%;
    animation:beam 4s linear infinite;
}

@keyframes beam{
    0%{background-position:0%;}
    100%{background-position:200%;}
}

/* Shrink on scroll */
.navbar-glass.scrolled{
    padding:10px 0;
    background:rgba(10,15,30,.85);
    box-shadow:0 20px 60px rgba(0,0,0,.5);
}

/* Hide on scroll */
.navbar-hidden{
    transform:translateY(-100%);
}

/* Brand gradient glow */
.brand-text{
    font-weight:700;
    font-size:20px;
    background:linear-gradient(90deg,#6366f1,#3b82f6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* Nav links */
.nav-link{
    position:relative;
    margin:0 16px;
    color:#cbd5e1 !important;
    transition:.3s ease;
    font-weight:500;
}

/* Floating glow on hover */
.nav-link::before{
    content:"";
    position:absolute;
    inset:-6px -10px;
    border-radius:10px;
    background:radial-gradient(circle,rgba(99,102,241,.3),transparent 70%);
    opacity:0;
    transition:.3s ease;
    z-index:-1;
}

.nav-link:hover::before{
    opacity:1;
}

/* Active link */
.nav-link.active{
    color:#fff !important;
}

/* Premium button */
.navbar .btn-primary{
    border-radius:50px;
    background:linear-gradient(135deg,#6366f1,#3b82f6);
    border:none;
    box-shadow:0 15px 35px rgba(59,130,246,.4);
    transition:.3s cubic-bezier(.16,1,.3,1);
}

.navbar .btn-primary:hover{
    transform:translateY(-4px) scale(1.05);
    box-shadow:0 25px 60px rgba(59,130,246,.6);
}






/* ==========================================
   HERO HOME PREMIUM FINAL
========================================== */
.hero-premium{
    padding-top:120px; /* aman dari navbar */
    background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);
    color:white;
}

/* TITLE */
.hero-main-title{
    font-size:clamp(36px,5vw,58px);
    font-weight:800;
    line-height:1.1;
}

/* DESC */
.hero-desc{
    font-size:18px;
    max-width:540px;
    opacity:.85;
}

/* IMAGE */
.hero-img{
    border-radius:20px;
    box-shadow:0 30px 70px rgba(0,0,0,.4);
    transition:.4s ease;
}

.hero-img:hover{
    transform:scale(1.03);
}

/* Gradient text */
.gradient-text{
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}


/* ================= BUTTON SYSTEM ================= */
.btn-gradient{
    background:var(--gradient);
    border:none;
    color:white;
    border-radius:12px;
    padding:12px 26px;
    font-weight:600;
    transition:.3s;
}

.btn-gradient:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(13,110,253,.3);
}

.btn-outline-light{
    border-radius:12px;
}

/* ================= IMAGE ================= */
.hero-img{
    border-radius:20px;
    box-shadow:0 30px 70px rgba(0,0,0,.5);
    transition:.4s ease;
}

.hero-img:hover{
    transform:scale(1.03);
}

/* ================= CARD ================= */
.card{
    border:none;
    border-radius:16px;
    transition:.3s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,.12);
}

/* ================= WHATSAPP FLOAT ================= */
.whatsapp{
    position:fixed;
    bottom:25px;
    right:25px;
    width:60px;
    height:60px;
    background:#25d366;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    transition:.3s;
    z-index:999;
}

.whatsapp:hover{
    transform:scale(1.1);
}

/* ================= FOOTER ================= */
.footer-premium{
    background:var(--dark);
    padding:80px 0 30px;
}

.footer-link a{
    color:#bbb;
    text-decoration:none;
    transition:.3s;
}

.footer-link a:hover{
    color:var(--primary);
    padding-left:4px;
}

.social-icons a{
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#222;
    border-radius:10px;
    color:white;
    transition:.3s;
}

.social-icons a:hover{
    background:var(--primary);
    transform:translateY(-3px);
}

/* ================= LOADER ================= */
#loader{
    position:fixed;
    width:100%;
    height:100%;
    background:white;
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

/* ================= MOBILE ================= */
@media(max-width:768px){

.hero-title{
    font-size:34px;
    text-align:center;
}

.hero-subtitle{
    font-size:16px;
    text-align:center;
}

.hero-img{
    margin-top:30px;
}

}


</style>

</head>



<body>

{{-- LOADER --}}
<div id="loader">
    <div class="spinner-border text-primary"></div>
</div>



{{-- NAVBAR PREMIUM --}}
<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
            <i class="bi bi-tools me-2"></i>
            <span class="brand-text">Dokterappleid</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

            <ul class="navbar-nav align-items-center">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">Home</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('services') }}">Layanan</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}#contact">Kontak</a>
    </li>

    <li class="nav-item ms-3">
        <a href="{{ route('booking') }}" class="btn btn-primary ms-3">
            Booking
        </a>
    </li>

</ul>

        </div>
    </div>
</nav>




{{-- CONTENT --}}
@yield('content')



{{-- WHATSAPP FLOAT --}}
<a href="https://wa.me/6281234567890" class="whatsapp" target="_blank">
<i class="bi bi-whatsapp"></i>
</a>



{{-- ================= FOOTER PREMIUM ================= --}}
<footer class="footer-premium text-white">

<div class="container">

<div class="row gy-5">

{{-- BRAND --}}
<div class="col-md-4">

<h4 class="fw-bold mb-3">
<i class="bi bi-tools text-primary"></i>
Dokterappleid
</h4>

<p class="text-light opacity-75">

Servis smartphone & laptop profesional dengan teknologi modern,
proses cepat, dan teknisi berpengalaman.
</p>

<a href="https://wa.me/6282327702474?text=Halo%20saya%20ingin%20booking%20servis"
target="_blank"
class="btn btn-success mt-2">
<i class="bi bi-whatsapp"></i> Chat WhatsApp
</a>

</div>


{{-- LAYANAN --}}
<div class="col-md-3">

<h5 class="fw-bold mb-3">Layanan</h5>

<ul class="list-unstyled footer-link">
<li><a href="/services">Servis Smartphone</a></li>
<li><a href="/services">Servis Laptop</a></li>
<li><a href="/booking">Booking Online</a></li>
<li><a href="{{ url('/') }}#contact"
>Konsultasi Gratis</a></li>
</ul>

</div>


{{-- KONTAK --}}
<div class="col-md-3">

<h5 class="fw-bold mb-3">Kontak</h5>

<ul class="list-unstyled footer-link">
<li><i class="bi bi-geo-alt"></i> Pekanbaru</li>
<li><i class="bi bi-telephone"></i> 0823-2770-2474</li>
<li><i class="bi bi-envelope"></i> dokterappleid@gmail.com</li>
<li><i class="bi bi-clock"></i> Buka 24 Jam</li>
</ul>

</div>


{{-- SOSIAL --}}
<div class="col-md-2">

<h5 class="fw-bold mb-3">Ikuti Kami</h5>

<div class="d-flex gap-3 social-icons">

<a href="#"><i class="bi bi-instagram"></i></a>
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-tiktok"></i></a>
<a href="#"><i class="bi bi-whatsapp"></i></a>

</div>

</div>

</div>


<hr class="border-secondary my-4">

<p class="text-center text-muted small mb-0">
© 2026 Dokterappleid. All Rights Reserved.
</p>

</div>
</footer>


<script>
/* Hide on scroll */
let lastScroll = 0;
const navbar = document.querySelector(".navbar-glass");

window.addEventListener("scroll", function(){
    let currentScroll = window.pageYOffset;

    if(currentScroll > 50){
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }

    if(currentScroll > lastScroll && currentScroll > 100){
        navbar.classList.add("navbar-hidden");
    } else {
        navbar.classList.remove("navbar-hidden");
    }

    lastScroll = currentScroll;
});

/* Magnetic hover */
document.querySelectorAll(".nav-link").forEach(link => {
    link.addEventListener("mousemove", e => {
        const rect = link.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width/2;
        const y = e.clientY - rect.top - rect.height/2;

        link.style.transform = `translate(${x*0.15}px, ${y*0.2}px)`;
    });

    link.addEventListener("mouseleave", () => {
        link.style.transform = "translate(0,0)";
    });
});

/* Auto active highlight */
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
    let current = "";

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        if(pageYOffset >= sectionTop){
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach(link => {
        link.classList.remove("active");
        if(link.getAttribute("href").includes(current)){
            link.classList.add("active");
        }
    });
});
</script>



{{-- SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    window.addEventListener("scroll", function(){
    let navbar = document.querySelector(".navbar-glass");
    if(window.scrollY > 50){
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

window.addEventListener("load",()=>{
    document.getElementById("loader").style.display="none";
});

AOS.init({duration:900,once:true});

function toggleDark(){
    document.body.classList.toggle("dark-mode");
}
</script>

</body>
</html>
