@extends('layout')

@section('content')

<section class="section">
<div class="container">

<h2 class="text-center fw-bold mb-4">Booking Servis Online</h2>

<form id="bookingForm" class="col-md-6 mx-auto shadow p-4 rounded bg-white position-relative" style="z-index:10;">


<input id="name" class="form-control mb-2" placeholder="Nama" required>

<input id="phone" class="form-control mb-2" placeholder="No HP" required>

<input id="device" class="form-control mb-2" placeholder="Jenis Device" required>

<textarea id="problem" class="form-control mb-3" placeholder="Keluhan Kerusakan" required></textarea>

<button type="submit" class="btn btn-primary w-100">

Booking Sekarang via WhatsApp
</button>

</form>

</div>
</section>


<script>
document.getElementById("bookingForm").addEventListener("submit", function(e){

    e.preventDefault();

    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;
    let device = document.getElementById("device").value;
    let problem = document.getElementById("problem").value;

    let message =
`Halo Dokterappleid,
Saya ingin booking servis

Nama: ${name}
HP: ${phone}
Device: ${device}
Keluhan: ${problem}`;

    let url = "https://wa.me/6282327702474?text=" + encodeURIComponent(message);

    window.open(url, "_blank");

});
</script>

@endsection
