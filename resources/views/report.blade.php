<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Warmindo Sustainable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background-color: #f8f9fa;
        }
        .report-card{
            border: none;
            border-radius: 16px;
        }
        .table th, .table td{
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="mb-1">📊 Laporan Warmindo Sustainable</h2>
            <p class="text-muted mb-0">
                Rekap data pesanan, pembayaran, penjualan, dan penerapan konsep sustainable pada Warmindo
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ url('/admin') }}" class="btn btn-dark">Kembali ke Admin</a>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary">Halaman Utama</a>
        </div>
    </div>

    @php
        $totalOrder = $orders->count();
        $totalPendapatan = $orders->sum('total_harga');
        $sudahBayar = $orders->where('status_pembayaran', 'sudah_bayar')->count();
        $belumBayar = $orders->where('status_pembayaran', 'belum_bayar')->count();
        $makanSini = $orders->where('tipe_pesanan', 'makan_di_sini')->count();
        $bawaWadah = $orders->where('tipe_pesanan', 'bawa_wadah_sendiri')->count();
        $bungkusPlastik = $orders->where('tipe_pesanan', 'bungkus_plastik')->count();
        $totalPorsi = $orders->flatMap->orderItems->sum('jumlah_porsi');
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow report-card">
                <div class="card-body text-center">
                    <h6>Total Pesanan</h6>
                    <h2>{{ $totalOrder }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow report-card">
                <div class="card-body text-center">
                    <h6>Total Pendapatan</h6>
                    <h5>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning shadow report-card">
                <div class="card-body text-center">
                    <h6>Total Porsi Terjual</h6>
                    <h2>{{ $totalPorsi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-dark text-white shadow report-card">
                <div class="card-body text-center">
                    <h6>Order Sudah Bayar</h6>
                    <h2>{{ $sudahBayar }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm report-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">💳 Status Pembayaran</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Sudah Bayar</span>
                            <strong>{{ $sudahBayar }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Belum Bayar</span>
                            <strong>{{ $belumBayar }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm report-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">🍽️ Tipe Pesanan</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Makan di Tempat</span>
                            <strong>{{ $makanSini }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Bawa Wadah Sendiri</span>
                            <strong>{{ $bawaWadah }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Bungkus Plastik</span>
                            <strong>{{ $bungkusPlastik }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm report-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">🌱 Ringkasan Sustainable</h5>
                    <p class="mb-2">
                        Sistem Warmindo Sustainable mendorong pengurangan sampah plastik melalui opsi
                        <strong>bawa wadah sendiri</strong> dan <strong>makan di tempat</strong>.
                    </p>
                    <p class="mb-0">
                        Total pelanggan yang memilih opsi ramah lingkungan:
                        <strong>{{ $bawaWadah + $makanSini }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow border-0 report-card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Detail Pesanan Warmindo</h5>
        </div>

        <div class="card-body table-responsive">
            @if($orders->count() > 0)
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>No Antrian</th>
                            <th>Tipe Pesanan</th>
                            <th>Daftar Menu</th>
                            <th>Total Porsi</th>
                            <th>Total Harga</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $order->customer->nama ?? '-' }}</td>
                                <td>{{ $order->nomor_antrian }}</td>
                                <td>
                                    @if($order->tipe_pesanan == 'makan_di_sini')
                                        <span class="badge text-bg-primary">Makan di Tempat</span>
                                    @elseif($order->tipe_pesanan == 'bawa_wadah_sendiri')
                                        <span class="badge text-bg-success">Bawa Wadah Sendiri</span>
                                    @else
                                        <span class="badge text-bg-warning">Bungkus Plastik</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->orderItems->count())
                                        <ul class="mb-0 ps-3">
                                            @foreach($order->orderItems as $item)
                                                <li>
                                                    {{ $item->menu->nama_menu ?? 'Menu tidak ditemukan' }}
                                                    ({{ $item->jumlah_porsi }} porsi)
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">Belum ada item</span>
                                    @endif
                                </td>
                                <td>{{ $order->orderItems->sum('jumlah_porsi') }}</td>
                                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status_pembayaran == 'sudah_bayar')
                                        <span class="badge text-bg-success">Sudah Bayar</span>
                                    @else
                                        <span class="badge text-bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info mb-0">
                    Belum ada data pesanan Warmindo.
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>