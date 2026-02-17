@extends('layout')

@section('content')

@php
    $waNumber = "6282327702474";

    $services = [
        [
            'title'   => 'Servis iPhone',
            'price'   => 'Mulai 50K',
            'img'     => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=800',
            'popular' => true
        ],
        [
            'title'   => 'Servis MacBook',
            'price'   => 'Mulai 100K',
            'img'     => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800',
            'popular' => false
        ],
        [
            'title'   => 'Ganti LCD / Baterai',
            'price'   => 'Mulai 150K',
            'img'     => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=800',
            'popular' => false
        ],
        [
            'title'   => 'Instal Ulang / Software',
            'price'   => 'Mulai 75K',
            'img'     => 'https://images.unsplash.com/photo-1588702547919-26089e690ecc?q=80&w=800',
            'popular' => false
        ],
        [
            'title'   => 'Sparepart & Aksesoris',
            'price'   => 'Mulai 20K',
            'img'     => 'https://images.unsplash.com/photo-1607082350899-7e105aa886ae?q=80&w=800',
            'popular' => false
        ],
        [
            'title'   => 'Konsultasi Gratis',
            'price'   => 'FREE',
            'img'     => 'https://images.unsplash.com/photo-1556745757-8d76bdb6984b?q=80&w=800',
            'popular' => false
        ]
    ];
@endphp





{{-- =========================================================
   SERVICES LIST
========================================================= --}}
<section id="list" class="section bg-light">
    <div class="container">

        <h2 class="text-center fw-bold mb-5">
            Pilih Layanan Sesuai Kebutuhan Anda
        </h2>

        <div class="row g-4">

            @foreach($services as $service)

                <div class="col-md-4">

                    <div class="card service-card border-0 shadow-sm h-100">

                        {{-- IMAGE --}}
                        <div class="position-relative overflow-hidden">

                            <img src="{{ $service['img'] }}"
                                 class="card-img-top service-img"
                                 loading="lazy"
                                 alt="{{ $service['title'] }} Pekanbaru">

                            @if($service['popular'])
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2">
                                    ⭐ POPULER
                                </span>
                            @endif

                        </div>

                        {{-- BODY --}}
                        <div class="card-body text-center p-4">

                            <h5 class="fw-bold mb-2">
                                {{ $service['title'] }}
                            </h5>

                            <p class="text-muted small mb-3">
                                Teknisi profesional • Garansi servis
                            </p>

                            <h4 class="fw-bold text-primary mb-3">
                                {{ $service['price'] }}
                            </h4>

                            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Saya ingin booking ' . $service['title']) }}"
                               target="_blank"
                               class="btn btn-gradient w-100">

                                <i class="bi bi-whatsapp me-2"></i>
                                Booking Sekarang
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>
    </div>
</section>



{{-- =========================================================
   CTA SECTION
========================================================= --}}
<section class="cta-simple text-center py-5">
    <div class="container">

        <h3 class="fw-bold mb-3">
            Butuh Bantuan Lebih Lanjut?
        </h3>

        <p class="opacity-75 mb-4">
            Konsultasikan masalah perangkat Anda secara gratis sekarang juga
        </p>

        <a href="https://wa.me/{{ $waNumber }}"
           target="_blank"
           class="btn btn-gradient btn-lg px-4">

            <i class="bi bi-whatsapp me-2"></i>
            Chat WhatsApp
        </a>

    </div>
</section>

@endsection
