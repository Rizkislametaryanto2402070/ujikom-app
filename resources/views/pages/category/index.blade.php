@extends('layouts.app')
{{-- Memakai kerangka tampilan admin (sidebar+navbar) yang sudah ada di template --}}

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Kategori Produk</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">

    {{-- Menampilkan pesan sukses jika ada, misal setelah tambah/hapus --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        {{-- Tombol ini membuka modal (popup) tambah kategori, tidak pindah halaman --}}
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
          + Tambah Kategori
        </button>
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Kategori</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {{-- $key dimulai dari 0, makanya ditambah 1 supaya nomor tampil dari 1 --}}
            @foreach($categories as $key => $item)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->category_name }}</td>
                <td>
                  <form action="{{ route('category.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Yakin hapus kategori ini?')">
                    @csrf
                    {{-- @csrf -> token keamanan wajib ada di SETIAP form POST Laravel --}}
                    @method('DELETE')
                    {{-- @method('DELETE') -> HTML form asli cuma bisa GET/POST,
                         baris ini "menyamar" jadi request DELETE sesuai standar REST Laravel --}}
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

{{-- Modal (popup) form tambah kategori --}}
<div class="modal fade" id="modalTambah">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('category.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Kategori</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <label>Nama Kategori</label>
          <input type="text" name="category_name" class="form-control" required
                 placeholder="Contoh: Elektronik">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection