@extends('layouts.app')

@section('content')
<div class="content-header">
  <div class="container-fluid"><h1 class="m-0">Manajemen Stok</h1></div>
</div>

<section class="content">
  <div class="container-fluid">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr><th>No</th><th>Nama Produk</th><th>Stok Saat Ini</th><th>Tambah Stok</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            @foreach($products as $key => $product)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->stock }}</td>
                <form action="{{ route('admin.stock.update', $product->id) }}" method="POST">
                  @csrf
                  <td>
                    <input type="number" name="penambahan" class="form-control" placeholder="0" required min="1">
                  </td>
                  <td>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                  </td>
                </form>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection