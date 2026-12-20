@extends('layouts.admin.app')

@section('title', 'Kelola Pesanan - Admin LaFemme Florist')

@section('content')
<div class="container-fluid py-4">
  <h3 class="fw-bold mb-4">Daftar Pesanan Masuk</h3>

  @if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
  @endif

  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle table-hover">
          <thead>
            <tr>
              <th>#ID</th>
              <th>Penerima</th>
              <th>Detail Bunga</th>
              <th>Total</th>
              <th>Status</th>
              <th>Ubah Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr>
                <td class="fw-bold">#{{ $order->order_id }}</td>
                <td>
                  <div class="fw-semibold">{{ $order->nama_penerima }}</div>
                  <div class="small text-muted">{{ $order->no_hp }}</div>
                  <div class="small text-muted">{{ $order->alamat }}</div>
                </td>
                <td>
                  <ul class="list-unstyled mb-0 small">
                    @foreach($order->items as $item)
                      <li>• {{ $item->bunga?->nama_bunga ?? 'Produk dihapus' }} (x{{ $item->qty }})</li>
                    @endforeach
                  </ul>
                  @if($order->catatan)
                    <div class="small fst-italic text-muted mt-1">"{{ $order->catatan }}"</div>
                  @endif
                </td>
                <td class="fw-semibold" style="color: #b54865;">
                  Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </td>
                <td>
                  @php
                    $badgeColor = match($order->status) {
                        'Pending'   => 'bg-secondary',
                        'Dirangkai' => 'bg-warning text-dark',
                        'Dikirim'   => 'bg-info text-dark',
                        'Selesai'   => 'bg-success',
                        default     => 'bg-secondary',
                    };
                  @endphp
                  <span class="badge rounded-pill px-3 py-2 {{ $badgeColor }}">
                    {{ $order->status }}
                  </span>
                </td>
                <td>
                  <form action="{{ route('admin.orders.updateStatus', $order->order_id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="form-select form-select-sm" style="width: 130px;">
                      @foreach(['Pending', 'Dirangkai', 'Dikirim', 'Selesai'] as $st)
                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm text-white" style="background-color: #b54865;">
                      Simpan
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection