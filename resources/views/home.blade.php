@extends('layout')

@section('content')

{{-- ================= HERO PREMIUM (FINAL) ================= --}}
<section class="hero-premium position-relative overflow-hidden">

<div class="container">
<div class="row align-items-center min-vh-100 pt-5">

    {{-- TEXT --}}
    <div class="col-lg-6 text-white">

        <span class="badge bg-light text-dark px-3 py-2 mb-4 fw-semibold">
            ⭐ Rating 4.9 • Servis Apple Pekanbaru
        </span>

        <h1 class="hero-main-title mb-4">
            Servis iPhone & MacBook
            <span class="gradient-text d-block">
                Cepat, Aman & Bergaransi
            </span>
        </h1>

        <p class="hero-desc mb-4">
            Teknisi berpengalaman, sparepart berkualitas,
            dan harga transparan tanpa biaya tersembunyi.
        </p>

        <div class="d-flex flex-wrap gap-3">

            <a href="#contact"
               class="btn btn-gradient btn-lg px-4">
                <i class="bi bi-whatsapp me-2"></i>
                Booking Sekarang
            </a>

            <a href="#services"
               class="btn btn-outline-light btn-lg px-4">
                Lihat Layanan
            </a>

        </div>

        <small class="d-block mt-4 opacity-50">
            Respon cepat • Konsultasi gratis • Estimasi transparan
        </small>

    </div>

    {{-- IMAGE --}}
    <div class="col-lg-6 text-center mt-5 mt-lg-0" data-aos="fade-left">
        <img
            src="https://images.unsplash.com/photo-1580910051074-3eb694886505?q=80&w=1200"
            loading="lazy"
            class="img-fluid hero-img"
            alt="Teknisi servis iPhone dan MacBook di Pekanbaru"
        >
    </div>

</div>
</div>
</section>


{{-- subtle glow --}}
<div class="position-absolute top-50 start-50 translate-middle"
     style="width:450px;height:450px;
            background: radial-gradient(circle, #0d6efd33 0%, transparent 70%);
            filter: blur(120px);
            z-index:-1;">
</div>

</section>





{{-- ================= TRUST BAR ================= --}}
<section class="py-5 bg-light">
<div class="container text-center">

<div class="row g-4">

@foreach([
    ['1000+','Pelanggan Puas'],
    ['5+','Tahun Pengalaman'],
    ['24 Jam','Fast Response'],
    ['100%','Garansi'],
] as $item)

<div class="col-md-3" data-aos="fade-up">
    <div class="p-3">
        <h2 class="fw-bold text-primary">{{ $item[0] }}</h2>
        <p class="mb-0 text-muted">{{ $item[1] }}</p>
    </div>
</div>

@endforeach

</div>
</div>
</section>

{{-- ================= GOOGLE REVIEW ================= --}}
<section class="section bg-white text-center">
<div class="container">

<h2 class="fw-bold mb-3">⭐ Rating Google</h2>

<p class="text-muted mb-4">
Dipercaya ratusan pelanggan dengan rating tinggi di Google Maps
</p>

<div class="mb-4">

    <div class="d-flex justify-content-center align-items-center gap-3">

        <h1 class="fw-bold text-warning mb-0">4.9</h1>

        <div class="text-start">
            <div class="text-warning fs-5">
                ★★★★★
            </div>
            <small class="text-muted">Berdasarkan 187+ review</small>
        </div>

    </div>

</div>

<div class="row g-4">

    {{-- Review 1 --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-muted">
                Servis cepat dan transparan. iPhone saya normal kembali!
            </p>
            <strong>– Andi</strong>
        </div>
    </div>

    {{-- Review 2 --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-muted">
                Harga masuk akal dan teknisinya profesional.
            </p>
            <strong>– Rina</strong>
        </div>
    </div>

    {{-- Review 3 --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-muted">
                Recommended banget di Pekanbaru!
            </p>
            <strong>– Budi</strong>
        </div>
    </div>

</div>

<a href="https://www.google.com/search?q=dokter+apple+id+pekanbaru&sca_esv=2b85a2c740a01bf3&sxsrf=ANbL-n4EesQ9oI4lntllitnARlD1qQp9OA%3A1771250174123&ei=_iGTaYyjB6mX4-EPgIvZkA0&biw=1718&bih=1304&gs_ssp=eJzj4tVP1zc0LEpOSy4qybI0YLRSNagwNkwxTbQ0MbRMNDSwtDQ2tTKoMDQ3TjYzM7cwTDJPSjM0SvOSTMnPLkktUkgsKMhJVchMUShIzU7MS0osKgUAqB0YaQ&oq=dokterappleid&gs_lp=Egxnd3Mtd2l6LXNlcnAiDWRva3RlcmFwcGxlaWQqAggAMg0QLhiABBjHARgNGK8BMgcQABiABBgNMg0QLhiABBjHARgNGK8BMgYQABgKGB4yCBAAGIAEGKIEMggQABiABBiiBDIIEAAYgAQYogQyHBAuGIAEGMcBGA0YrwEYlwUY3AQY3gQY4ATYAQFIrh1QAFitD3AAeAGQAQCYAY4BoAHDDKoBBDAuMTO4AQPIAQD4AQGYAg2gAugMwgIREC4YgAQYsQMY0QMYgwEYxwHCAgsQABiABBixAxiDAcICCBAAGIAEGLEDwgIFEAAYgATCAgsQLhiABBjRAxjHAcICDhAAGIAEGLEDGIMBGIoFwgIgEC4YgAQYsQMY0QMYgwEYxwEYlwUY3AQY3gQY4ATYAQHCAgoQABiABBhDGIoFwgIQEC4YgAQY0QMYQxjHARiKBcICCxAAGIAEGLEDGMkDwgINEAAYgAQYsQMYQxiKBcICCxAAGIAEGJIDGIoFwgIKEC4YgAQYQxiKBcICCRAAGIAEGAoYC8ICBxAAGIAEGArCAgoQABiABBjJAxgKwgILEC4YgAQYxwEYrwHCAgYQABgFGB7CAhoQLhiABBjHARivARiXBRjcBBjeBBjgBNgBAcICBhAAGA0YHsICCBAAGAoYDRgewgIIEAAYCBgNGB7CAgoQABgIGAoYDRgemAMAugYGCAEQARgUkgcEMC4xM6AH3mWyBwQwLjEzuAfoDMIHBDAuMTPIBxqACAA&sclient=gws-wiz-serp#lrd=0x31d5a9419a109935:0x173c66781b7bf12f,1,,,,"
   target="_blank"
   class="btn btn-outline-dark mt-4">
   Lihat Semua Review di Google
</a>

</div>
</section>

{{-- ================= SERVICES ================= --}}
<section id="services" class="section text-center">
<div class="container">

<h2 class="fw-bold mb-5">Layanan Unggulan</h2>

<div class="row g-4">

@php
$services = [
    ['img'=>'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9','title'=>'Servis Iphone'],
    ['img'=>'https://images.unsplash.com/photo-1517336714731-489689fd1ca8','title'=>'Servis Macbook'],
    ['img'=>'https://images.unsplash.com/photo-1607082350899-7e105aa886ae','title'=>'Sparepart & Aksesoris'],
];
@endphp

@foreach($services as $s)
<div class="col-md-4" data-aos="zoom-in">

<div class="card border-0 shadow card-hover h-100">

<img src="{{ $s['img'] }}" loading="lazy" class="card-img-top"
 style="height:220px;object-fit:cover">

<div class="card-body">
<h5 class="fw-bold">{{ $s['title'] }}</h5>
<p class="text-muted">Layanan profesional & bergaransi.</p>
</div>

</div>

</div>
@endforeach

</div>
</div>
</section>



{{-- ================= ABOUT ================= --}}
<section class="section bg-light">
<div class="container">

<div class="row align-items-center g-5">

{{-- IMAGE --}}
<div class="col-md-6" data-aos="fade-right">
    <img
        src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1200"
        alt="Teknisi servis smartphone profesional"
        loading="lazy"
        class="img-fluid rounded-4 shadow about-img">
</div>



{{-- TEXT --}}
<div class="col-md-6" data-aos="fade-left">

<h2 class="fw-bold mb-4">Kenapa Pilih Dokterappleid?</h2>

<div class="row g-3">

<div class="col-12">
    <div class="about-item">
        <i class="bi bi-person-check-fill text-primary"></i>
        <span>Teknisi profesional & berpengalaman</span>
    </div>
</div>

<div class="col-12">
    <div class="about-item">
        <i class="bi bi-cash-coin text-primary"></i>
        <span>Harga transparan tanpa biaya tersembunyi</span>
    </div>
</div>

<div class="col-12">
    <div class="about-item">
        <i class="bi bi-lightning-charge-fill text-primary"></i>
        <span>Proses cepat & booking online mudah</span>
    </div>
</div>

<div class="col-12">
    <div class="about-item">
        <i class="bi bi-shield-check text-primary"></i>
        <span>Garansi layanan resmi</span>
    </div>
</div>

</div>

</div>

</div>
</div>
</section>












{{-- ================= AI DIAGNOSA ================= --}}
<section class="section bg-white text-center">

<div class="container">

<h2 class="fw-bold mb-4">🤖 Diagnosa Cepat (AI Assistant)</h2>
<p class="text-muted">Pilih keluhan, kami rekomendasikan solusi terbaik</p>

<div class="col-md-6 mx-auto">

<select id="aiProblem" class="form-select mb-3">
    <option value="">-- Pilih Keluhan --</option>
    <option value="lcd">Layar retak / blank</option>
    <option value="baterai">Baterai cepat habis</option>
    <option value="mati">HP mati total</option>
    <option value="lemot">Lemot / banyak iklan</option>
</select>

<div id="aiResult" class="alert d-none"></div>

<a id="aiWA" target="_blank" class="btn btn-gradient w-100 d-none">
    Booking via WhatsApp
</a>

</div>

</div>
</section>

{{-- ================= CTA PREMIUM ================= --}}
<section class="cta-premium text-black text-center position-relative overflow-hidden">

<div class="container py-5 position-relative z-2">

<h2 class="fw-bold display-6">Butuh Servis Hari Ini?</h2>
<p class="opacity-75">Chat langsung dengan teknisi kami sekarang juga</p>

<a href="https://wa.me/6282327702474?text=Halo%20saya%20ingin%20booking%20servis"
target="_blank"
class="btn btn-glow btn-lg mt-3">
<i class="bi bi-whatsapp"></i> Booking via WhatsApp
</a>

</div>

<div class="cta-glow"></div>

</section>

{{-- ================= CONTACT PREMIUM ================= --}}
<section id="contact" class="section bg-light position-relative">


<div class="container">

<div class="row align-items-center g-5">

{{-- LEFT INFO --}}
<div class="col-md-5">

<h2 class="fw-bold">Hubungi Kami</h2>
<p class="text-muted">
Kirim pesan atau langsung booking servis.
Tim kami siap membantu 24 jam.
</p>

<ul class="list-unstyled mt-4">
<li><i class="bi bi-telephone text-primary"></i> 0823-2770-2474</li>
<li><i class="bi bi-geo-alt text-primary"></i> Pekanbaru</li>
<li><i class="bi bi-clock text-primary"></i> 24 Jam</li>
</ul>

</div>


{{-- RIGHT FORM --}}
<div class="col-md-7">

<form id="waForm" method="POST" action="{{ url('/contact') }}" class="shadow p-4 rounded-4 bg-white">
    @csrf

    <input id="name" name="name" class="form-control mb-3" placeholder="Nama" required>
    <input id="phone" name="phone" class="form-control mb-3" placeholder="No HP" required>
    <textarea id="message" name="message" class="form-control mb-3" placeholder="Keluhan / Pesan" required></textarea>

    <button type="submit" class="btn btn-gradient w-100">
        <i class="bi bi-whatsapp"></i> Kirim ke WhatsApp
    </button>
</form>


</div>

</div>
</div>

</section>




<script>
document.addEventListener("DOMContentLoaded", function(){

    // ================= TOAST =================
    function showToast(message){
        let toast = document.createElement("div");
        toast.innerText = message;
        toast.style.cssText = `
            position:fixed;
            bottom:60px;
            left:50%;
            transform:translateX(-50%);
            background:#0d6efd;
            color:#fff;
            padding:10px 18px;
            border-radius:20px;
            z-index:9999;
            font-size:14px;
        `;
        document.body.appendChild(toast);
        setTimeout(()=> toast.remove(), 2000);
    }


// ================= WA FORM (NO RELOAD - BEST UX) =================
let form = document.getElementById("waForm");

if(form){
    form.addEventListener("submit", function(e){
        e.preventDefault(); // cegah reload

        const name = document.getElementById("name").value;
        const phone = document.getElementById("phone").value;
        const message = document.getElementById("message").value;

        let text = `Halo Dokterappleid,
Nama: ${name}
No HP: ${phone}
Keluhan: ${message}`;

        window.open(
            "https://wa.me/6282327702474?text=" + encodeURIComponent(text),
            "_blank"
        );

        showToast("Menghubungi WhatsApp 🚀");

        form.reset();
    });
}



// ================= SMOOTH SCROLL =================
document.querySelectorAll(".scroll-link").forEach(link => {
    link.addEventListener("click", function(e){
        e.preventDefault();
        document.querySelector(this.getAttribute("href"))
            .scrollIntoView({ behavior: "smooth" });
    });
});


    // ================= AI SMART DIAGNOSA =================
    const solutions = {
        lcd: { text:"Ganti LCD baru", price:"Rp 350k–750k" },
        baterai: { text:"Ganti baterai original", price:"Rp 150k–350k" },
        mati: { text:"Cek mesin / IC power", price:"Estimasi teknisi" },
        lemot: { text:"Instal ulang software", price:"Rp 75k–150k" }
    };

    let aiProblem = document.getElementById("aiProblem");
    let result = document.getElementById("aiResult");
    let waBtn = document.getElementById("aiWA");

    if(aiProblem){

        aiProblem.addEventListener("change", function(){

            if(!this.value){
                result.classList.add("d-none");
                waBtn.classList.add("d-none");
                return;
            }

            result.className = "alert alert-info";
            result.innerHTML = "🤖 Menganalisa...";
            result.classList.remove("d-none");

            setTimeout(()=>{

                let data = solutions[this.value];

                result.className = "alert alert-success";
                result.innerHTML = `
                    ✅ ${data.text}<br>
                    💰 ${data.price}
                `;

                waBtn.href =
                    "https://wa.me/6282327702474?text=" +
                    encodeURIComponent(`Keluhan: ${data.text} | Estimasi: ${data.price}`);

                waBtn.classList.remove("d-none");

                showToast("AI selesai menganalisa 🤖");

            }, 1000);
        });
    }

});
</script>

@endsection

