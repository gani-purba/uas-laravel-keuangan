<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Keuangan Organisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="text-center mb-5">Dashboard Keuangan Organisasi</h1>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body">
                        <h5 class="card-title">Saldo Saat Ini</h5>
                        <h2 class="card-text">Rp {{ number_format($currentBalance) }}</h2>
                        <small>*Dihitung otomatis dari pemasukan - pengeluaran</small>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">Filter Laporan (Range Tanggal)</h5>
                        <form action="" method="GET" class="row g-3">
                            <div class="col-md-5">
                                <input type="date" name="start_date" class="form-control" placeholder="Start Date">
                            </div>
                            <div class="col-md-5">
                                <input type="date" name="end_date" class="form-control" placeholder="End Date">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="card shadow p-3">
                    <h5 class="mb-3">Tren Transaksi</h5>
                    <canvas id="financeChart"></canvas>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow p-3">
                    <h5 class="mb-3">Tambah Transaksi</h5>
                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->type }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Nominal</label>
                            <input type="number" name="amount" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="transaction_date" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    label: 'IDR',
                    data: [{{ $currentBalance + 100000 }}, 100000], // Ganti dengan data asli dari Controller
                    backgroundColor: ['#198754', '#dc3545']
                }]
            }
        });
    </script>
</body>
</html>