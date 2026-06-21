<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Warmindo Sustainable</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
        }

        .kpi-card{
            border:none;
            border-radius:16px;
        }

        .table td, .table th{
            vertical-align: middle;
        }

        .badge-soft{
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .eco-box{
            background: linear-gradient(135deg, #198754, #157347);
            color: white;
            border-radius: 18px;
        }
    </style>
</head>
<body>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="mb-1">🍜 Dashboard Admin Warmindo</h2>
            <p class="text-muted mb-0">
                Monitoring pesanan, pembayaran, menu, dan fitur sustainable Warmindo
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                Halaman Utama
            </a>

            <a href="{{ url('/report') }}" class="btn btn-dark">
                📊 Laporan Warmindo
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @php
        $totalPorsi = $orders->flatMap->orderItems->sum('jumlah_porsi');
        $pendapatan = $orders->sum('total_harga');
        $belumBayar = $orders->where('status_pembayaran', 'belum_bayar')->count();
        $sudahBayar = $orders->where('status_pembayaran', 'sudah_bayar')->count();
        $bawaWadah = $orders->where('tipe_pesanan', 'bawa_wadah_sendiri')->count();
        $plastik = $orders->where('tipe_pesanan', 'bungkus_plastik')->count();
        $makanSini = $orders->where('tipe_pesanan', 'makan_di_sini')->count();
        $menuDiskon = $menus->where('is_diskon_sustainable', 1)->count();
        $estimasiHematPlastik = $bawaWadah * 1;
    @endphp

    {{-- KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow kpi-card">
                <div class="card-body text-center">
                    <h6>Total Order</h6>
                    <h2>{{ $orders->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow kpi-card">
                <div class="card-body text-center">
                    <h6>Total Porsi Terjual</h6>
                    <h2>{{ $totalPorsi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning shadow kpi-card">
                <div class="card-body text-center">
                    <h6>Total Pendapatan</h6>
                    <h4>Rp {{ number_format($pendapatan, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white shadow kpi-card">
                <div class="card-body text-center">
                    <h6>Menu Diskon Sustainable</h6>
                    <h2>{{ $menuDiskon }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Pembayaran --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-3">💳 Status Pembayaran</h5>

                    <div class="row text-center g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light">
                                <h6>Belum Bayar</h6>
                                <h3 class="text-danger">{{ $belumBayar }}</h3>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light">
                                <h6>Sudah Bayar</h6>
                                <h3 class="text-success">{{ $sudahBayar }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sustainable Summary --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 eco-box h-100">
                <div class="card-body">
                    <h5 class="mb-3">🌱 Ringkasan Sustainable</h5>

                    <div class="row g-3 text-center">
                        <div class="col-md-4">
                            <div class="bg-white text-dark rounded p-3 h-100">
                                <small>Pelanggan bawa wadah</small>
                                <h3 class="mt-2">{{ $bawaWadah }}</h3>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-white text-dark rounded p-3 h-100">
                                <small>Makan di tempat</small>
                                <h3 class="mt-2">{{ $makanSini }}</h3>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-white text-dark rounded p-3 h-100">
                                <small>Estimasi plastik dihemat</small>
                                <h3 class="mt-2">{{ $estimasiHematPlastik }}</h3>
                            </div>
                        </div>
                    </div>

                    <p class="mt-3 mb-0">
                        Sistem ini mendukung pengurangan sampah plastik melalui opsi bawa wadah sendiri dan pemantauan diskon makanan sisa harian.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Pesanan --}}
    <div class="card shadow border-0 mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">📋 Data Pesanan Warmindo</h5>
        </div>

        <div class="card-body table-responsive">
            @if($orders->count() > 0)
                <table class="table table-bordered table-hover align-middle">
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
                            <th width="220">Aksi</th>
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

                                <td>
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($order->status_pembayaran == 'sudah_bayar')
                                        <span class="badge text-bg-success">Sudah Bayar</span>
                                    @else
                                        <span class="badge text-bg-danger">Belum Bayar</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ url('/admin/order/' . $order->id . '/status-pembayaran') }}" method="POST" class="d-flex gap-2">
                                        @csrf

                                        <select name="status_pembayaran" class="form-select form-select-sm" required>
                                            <option value="belum_bayar" {{ $order->status_pembayaran == 'belum_bayar' ? 'selected' : '' }}>
                                                Belum Bayar
                                            </option>
                                            <option value="sudah_bayar" {{ $order->status_pembayaran == 'sudah_bayar' ? 'selected' : '' }}>
                                                Sudah Bayar
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info mb-0">
                    Belum ada data pesanan.
                </div>
            @endif
        </div>
    </div>

    {{-- Data Menu --}}
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">🍽️ Daftar Menu Warmindo</h5>
        </div>

        <div class="card-body table-responsive">
            @if($menus->count() > 0)
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Stok Harian</th>
                            <th>Sisa Porsi</th>
                            <th>Status Diskon Sustainable</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $menu->nama_menu }}</td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td>{{ $menu->stok_harian }}</td>
                                <td>{{ $menu->sisa_porsi }}</td>
                                <td>
                                    @if($menu->is_diskon_sustainable)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning mb-0">
                    Belum ada data menu.
                </div>
            @endif
        </div>
    </div>

</div>

</body>
</html>