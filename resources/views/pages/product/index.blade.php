@extends('layouts.app')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Produk</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
          + Tambah Produk
        </button>
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th>
              <th>Stok</th><th>Gambar</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $key => $product)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->category->category_name }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                {{-- number_format(angka, 0 desimal, koma desimal, titik ribuan) -> format Rupiah --}}
                <td>{{ $product->stock }}</td>
                <td>
                  {{-- asset('storage/...') -> membaca file lewat symlink hasil storage:link tadi --}}
                  <img src="{{ asset('storage/' . $product->product_image) }}" width="80">
                </td>
                <td>
                  <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                        class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<div class="modal fade" id="modalTambah">
  <div class="modal-dialog">
    {{-- enctype="multipart/form-data" WAJIB ada setiap kali form punya input type="file" --}}
    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Produk</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <label>Nama Produk</label>
          <input type="text" name="product_name" class="form-control mb-2" required>

          <label>Kategori</label>
          <select name="category_id" class="form-control mb-2" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
            @endforeach
          </select>

          <label>Harga</label>
          <input type="number" name="price" class="form-control mb-2" required>

          <label>Stok</label>
          <input type="number" name="stock" class="form-control mb-2" required>

          <label>Gambar Produk</label>
          <input type="file" name="product_image" class="form-control mb-2" required>

          <label>Deskripsi</label>
          <textarea name="product_description" class="form-control mb-2" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection