@extends('layout.template')

@section('title', 'Beranda')

@section('content')
  {{-- Carousel Gambar Utama --}}
  <div id="ekstraCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#ekstraCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#ekstraCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#ekstraCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('images/slide1.jpg') }}" class="d-block w-100" alt="Slide 1">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/slide2.jpg') }}" class="d-block w-100" alt="Slide 2">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/slide3.jpg') }}" class="d-block w-100" alt="Slide 3">
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#ekstraCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#ekstraCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  {{-- Card Pengumuman / Acara --}}
  <section class="container my-5">
    <h3 class="text-center mb-4 fw-bold">Pengumuman & Acara Sekolah</h3>
    <div class="row g-4">
      @for ($i = 1; $i <= 6; $i++)
        <div class="col-md-4">
          <div class="card shadow-sm h-100">
            <img src="{{ asset('images/card' . $i . '.jpg') }}" class="card-img-top" alt="Event {{ $i }}">
            <div class="card-body">
              <h5 class="card-title">Judul Pengumuman {{ $i }}</h5>
              <p class="card-text">Deskripsi singkat pengumuman atau acara sekolah yang menarik dan informatif.</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Lihat Selengkapnya</a>
            </div>
          </div>
        </div>
      @endfor
    </div>
  </section>
@endsection