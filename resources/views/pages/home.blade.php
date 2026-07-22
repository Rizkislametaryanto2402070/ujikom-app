@extends('layouts.app')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Dashboard Admin</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row">
      {{-- Kartu statistik 1: Total Produk --}}
      <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalProduk }}</h3>
            <p>Total Produk</p>
          </div>
          <div class="icon"><i class="fas fa-box"></i></div>
        </div>
      </div>

      {{-- Kartu statistik 2: Total Kategori --}}
      <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $totalKategori }}</h3>
            <p>Total Kategori</p>
          </div>
          <div class="icon"><i class="fas fa-tags"></i></div>
        </div>
      </div>

      {{-- Kartu statistik 3: Total Pesanan --}}
      <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $totalPesanan }}</h3>
            <p>Total Pesanan</p>
          </div>
          <div class="icon"><i class="fas fa-shopping-cart"></i></div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection