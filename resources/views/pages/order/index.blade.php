@extends('layouts.app')

@section('content')
<div class="content-header">
  <div class="container-fluid"><h1 class="m-0">Daftar Pesanan</h1></div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th><th>Nama Pembeli</th><th>Nomor HP</th>
              <th>Produk</th><th>Jumlah</th><th>Total Harga</th><th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $key => $order)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->product->product_name }}</td>
                <td>{{ $order->total_item }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan masuk.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection