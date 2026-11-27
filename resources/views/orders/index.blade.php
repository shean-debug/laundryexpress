
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi | Laundry Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263445;
            padding: 35px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h1 {
            color: #173b63;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-add {
            background: #245b8f;
            color: white;
        }

        .btn-logout {
            background: #e9edf3;
            color: #526174;
        }

        .btn-filter {
            background: #245b8f;
            color: white;
        }

        .btn-reset {
            background: #edf1f6;
            color: #526174;
        }

        .btn-detail {
            background: #e8f1fa;
            color: #245b8f;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 21px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .summary-card p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #173b63;
            font-size: 24px;
        }

        .filter-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            margin-bottom: 25px;
        }

        .filter-card h3 {
            color: #173b63;
            font-size: 17px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 15px;
        }

        .form-group {
            flex: 1;
            min-width: 160px;
        }

        .form-group label {
            display: block;
            color: #526174;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce3ec;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            color: #263445;
            background: white;
        }

        input:focus, select:focus {
            border-color: #245b8f;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            overflow-x: auto;
        }

        .table-title {
            color: #173b63;
            font-size: 17px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f5f8fc;
            color: #526174;
            font-size: 13px;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .antrean {
            background: #fff4dc;
            color: #a66b00;
        }

        .dicuci {
            background: #e4f1ff;
            color: #2464a0;
        }

        .selesai {
            background: #e4f7eb;
            color: #25804b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #718096;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 14px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                text-align: center;
            }

            .filter-form {
                align-items: stretch;
                flex-direction: column;
            }

            .form-group {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Rekap Transaksi Laundry</h1>
            <p>Ringkasan dan laporan seluruh transaksi laundry.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('orders.create') }}" class="btn btn-add">
                + Tambah Transaksi
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Ringkasan Transaksi -->
    <div class="summary">

        <div class="summary-card">
            <p>Total Transaksi</p>
            <h2>{{ $totalTransaksi }}</h2>
        </div>

        <div class="summary-card">
            <p>Transaksi Antrean</p>
            <h2>{{ $totalAntrean }}</h2>
        </div>

        <div class="summary-card">
            <p>Transaksi Dicuci</p>
            <h2>{{ $totalDicuci }}</h2>
        </div>

        <div class="summary-card">
            <p>Transaksi Selesai</p>
            <h2>{{ $totalSelesai }}</h2>
        </div>

        <div class="summary-card">
            <p>Total Pendapatan</p>
            <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>

    </div>

    <!-- Filter Transaksi -->
    <div class="filter-card">

        <h3>Filter Transaksi</h3>

        <form action="{{ route('orders.index') }}" method="GET" class="filter-form">

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date"
                       name="tanggal_akhir"
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <div class="form-group">
                <label>Status Transaksi</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Antrean" {{ request('status') == 'Antrean' ? 'selected' : '' }}>Antrean</option>
                    <option value="Dicuci" {{ request('status') == 'Dicuci' ? 'selected' : '' }}>Dicuci</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('orders.index') }}" class="btn btn-reset">
                    Reset
                </a>
            </div>

        </form>

    </div>

    <!-- Tabel Transaksi -->
    <div class="table-card">

        <h3 class="table-title">Daftar Transaksi</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor HP</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->no_hp }}</td>

                        <td>
                            @foreach ($order->orderDetails as $detail)
                                {{ $detail->service->service_name }}
                                ({{ $detail->quantity }} {{ $detail->service->unit_type }})
                                @if (!$loop->last), @endif
                            @endforeach
                        </td>

                        <td>{{ $order->created_at->format('d-m-Y') }}</td>

                        <td>
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="status {{ strtolower($order->status) }}">
                                {{ $order->status }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('orders.show', $order->id) }}"
                               class="btn btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Tidak ada transaksi yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
