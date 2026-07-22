@extends('layouts.app')

@section('content')
<div class="content-header">
  <div class="container-fluid"><h1 class="m-0">Edit Produk</h1></div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          {{-- @method('PUT') -> menyamar sebagai request PUT, sesuai standar route resource Laravel untuk update --}}

          <label>Nama Produk</label>
          <input type="text" name="product_name" class="form-control mb-2"
                 value="{{ old('product_name', $product->product_name) }}">
          {{-- old('field', default) -> kalau validasi gagal sebelumnya, isi lama tetap muncul;
               kalau belum pernah gagal, pakai data produk yang sedang diedit --}}

          <label>Kategori</label>
          <select name="category_id" class="form-control mb-2">
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->category_name }}
              </option>
            @endforeach
          </select>

          <label>Harga</label>
          <input type="number" name="price" class="form-control mb-2" value="{{ $product->price }}">

          <label>Stok</label>
          <input type="number" name="stock" class="form-control mb-2" value="{{ $product->stock }}">

          <label>Gambar Saat Ini</label><br>
          <img src="{{ asset('storage/' . $product->product_image) }}" width="120" class="mb-2"><br>
          <label>Ganti Gambar (kosongkan jika tidak ingin ganti)</label>
          <input type="file" name="product_image" class="form-control mb-2">

          <label>Deskripsi</label>
          <textarea name="product_description" class="form-control mb-2">{{ $product->product_description }}</textarea>

          <a href="{{ route('product.index') }}" class="btn btn-secondary">Batal</a>
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection