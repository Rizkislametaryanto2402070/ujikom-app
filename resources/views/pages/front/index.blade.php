@extends('layouts.front')

@section('content')
<div class="container mt-4">
  <h3>Katalog Produk</h3>

  {{-- Menampilkan pesan sukses setelah pesan berhasil dikirim --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- FORM PENCARIAN + FILTER KATEGORI --}}
  {{-- method GET (bukan POST) supaya kata kunci pencarian muncul di URL, bisa di-refresh/dibagikan --}}
  <form method="GET" action="{{ route('home-page') }}" class="row g-2 mb-4">
    <div class="col-md-6">
      <input type="text" name="search" class="form-control" placeholder="Cari nama produk..."
             value="{{ request('search') }}">
      {{-- request('search') -> menampilkan kembali kata kunci terakhir yang diketik, supaya tidak hilang saat refresh --}}
    </div>
    <div class="col-md-4">
      <select name="category_id" class="form-control">
        <option value="">-- Semua Kategori --</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
            {{ $cat->category_name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Cari</button>
    </div>
  </form>

  <div class="row">
    @forelse($products as $product)
      <div class="col-md-3 mb-4">
        <div class="card h-100">
          <img src="{{ asset('storage/'.$product->product_image) }}" class="card-img-top" alt="{{ $product->product_name }}">
          <div class="card-body">
            <h5 class="card-title">{{ $product->product_name }}</h5>
            <p class="text-muted">{{ $product->category->category_name }}</p>
            <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p>Stok: {{ $product->stock }}</p>
            <button class="btn btn-sm btn-success w-100" data-bs-toggle="modal"
                    data-bs-target="#modalDetail{{ $product->id }}">
              Detail & Pesan
            </button>
          </div>
        </div>
      </div>

      {{-- MODAL DETAIL PRODUK + FORM PEMESANAN (berfungsi sebagai "Halaman Detail Produk") --}}
      <div class="modal fade" id="modalDetail{{ $product->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ $product->product_name }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <img src="{{ asset('storage/'.$product->product_image) }}" class="img-fluid rounded">
                </div>
                <div class="col-md-6">
                  <p><strong>Kategori:</strong> {{ $product->category->category_name }}</p>
                  <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                  <p><strong>Sisa Stok:</strong> {{ $product->stock }}</p>
                  <p>{{ $product->product_description }}</p>
                  <hr>
                  {{-- FORM PEMESANAN -- tanpa login, isi nama & nomor HP manual sesuai soal --}}
                  <form action="{{ route('marketplace.order.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <label>Nama Pembeli</label>
                    <input type="text" name="name" class="form-control mb-2" required>

                    <label>Nomor HP</label>
                    <input type="text" name="phone" class="form-control mb-2" required
                           placeholder="Contoh: 081234567890">

                    <label>Jumlah Pesan</label>
                    <input type="number" name="total_item" class="form-control mb-2"
                           value="1" min="1" max="{{ $product->stock }}" required>

                    <button type="submit" class="btn btn-primary w-100"
                            {{ $product->stock < 1 ? 'disabled' : '' }}>
                      {{ $product->stock < 1 ? 'Stok Habis' : 'Pesan Sekarang' }}
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">Produk tidak ditemukan.</p>
    @endforelse
  </div>
</div>
@endsection