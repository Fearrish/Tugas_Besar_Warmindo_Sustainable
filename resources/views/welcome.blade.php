<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warmindo Sustainable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background: #f8f9fa;
        }
        .hero{
            background: linear-gradient(135deg, #ff8c42, #ff6b35);
            color: white;
            border-radius: 20px;
            padding: 40px;
        }
        .card-box{
            border: none;
            border-radius: 16px;
        }
        .eco-badge{
            background: #198754;
            color: white;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container py-4">

    {{-- Header --}}
    <div class="hero shadow mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-3">🍜 Warmindo Sustainable</h1>
                <p class="mb-3">
                    Aplikasi pengelolaan pemesanan Warmindo berbasis konsep sustainable development.
                    Sistem ini membantu pengelolaan pesanan makanan, pencatatan pelanggan, pemantauan pembayaran,
                    serta mendukung pengurangan sampah plastik melalui opsi <strong>bawa wadah sendiri</strong>
                    dan <strong>makan di tempat</strong>.
                </p>
                <span class="eco-badge">🌱 Ramah Lingkungan & Efisien</span>
            </div>
            <div class="col-md-4 text-center mt-3 mt-md-0">
                <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                    <h5 class="mb-2">Akses Cepat</h5>
                    <a href="{{ url('/admin') }}" class="btn btn-dark w-100 mb-2">Dashboard Admin</a>
                    <a href="{{ url('/report') }}" class="btn btn-success w-100">Laporan Warmindo</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tentang Sistem --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm card-box h-100">
                <div class="card-body">
                    <h5>📋 Manajemen Pesanan</h5>
                    <p class="text-muted mb-0">
                        Sistem mempermudah pencatatan pesanan pelanggan, nomor antrian,
                        tipe pesanan, dan daftar menu yang dipilih.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm card-box h-100">
                <div class="card-body">
                    <h5>💳 Monitoring Pembayaran</h5>
                    <p class="text-muted mb-0">
                        Admin dapat memantau status pembayaran pelanggan
                        sehingga transaksi lebih rapi dan terkontrol.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm card-box h-100">
                <div class="card-body">
                    <h5>🌱 Fitur Sustainable</h5>
                    <p class="text-muted mb-0">
                        Mendukung pengurangan sampah plastik dengan pilihan
                        makan di tempat atau membawa wadah sendiri.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi konsep --}}
    <div class="card shadow border-0 card-box mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Konsep Sustainable pada Warmindo</h5>
        </div>
        <div class="card-body">
            <p>
                Warmindo Sustainable merupakan pengembangan aplikasi pemesanan makanan untuk UMKM Warmindo
                dengan fokus pada efisiensi operasional dan kepedulian lingkungan. Sistem ini tidak hanya
                membantu pengelolaan data menu, pesanan, dan pembayaran, tetapi juga mendorong perilaku konsumsi
                yang lebih ramah lingkungan.
            </p>
            <ul class="mb-0">
                <li>Pelanggan dapat memilih tipe pesanan: makan di tempat, bungkus plastik, atau bawa wadah sendiri.</li>
                <li>Admin dapat memonitor pesanan dan pembayaran melalui dashboard.</li>
                <li>Laporan penjualan dan aktivitas sustainable dapat dilihat dengan lebih mudah.</li>
                <li>Konsep ini cocok diterapkan pada UMKM kuliner sebagai bagian dari transformasi digital yang berkelanjutan.</li>
            </ul>
        </div>
    </div>

    {{-- Footer mini --}}
    <div class="text-center text-muted">
        <small>Warmindo Sustainable Application Development Project</small>
    </div>

</div>

</body>
</html>