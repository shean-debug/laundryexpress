
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Laundry Express</title>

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
        }

        .navbar {
            background: #173b63;
            color: white;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 20px;
        }

        .navbar form button {
            background: white;
            color: #173b63;
            border: none;
            padding: 10px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: .2s;
        }

        .navbar form button:hover {
            background: #e4edf6;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 25px;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h2 {
            color: #173b63;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #718096;
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .card p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .card h2 {
            font-size: 25px;
            color: #173b63;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            margin-bottom: 25px;
        }

        .section h3 {
            color: #173b63;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .menu {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .menu a {
            display: inline-block;
            padding: 12px 18px;
            background: #245b8f;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .menu a:hover {
            background: #173b63;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5f8fc;
            color: #526174;
            font-size: 13px;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            color: #3d4b5c;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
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
            color: #718096;
            padding: 20px 0;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 17px 20px;
            }

            .navbar h2 {
                font-size: 18px;
            }

            .container {
                padding: 25px 15px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .cards {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .card {
                padding: 17px;
            }

            .card h2 {
                font-size: 21px;
            }

            .section {
                padding: 18px;
            }

            table {
                min-width: 550px;
            }
        }

        @media (max-width: 350px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>Laundry Express</h2>

        <!-- Form Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="container">

        <div class="welcome">
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, {{ Auth::user()->name }}!</p>
        </div>

        <div class="cards">

            <div class="card">
                <p>Total Layanan</p>
                <h2>{{ $totalLayanan }}</h2>
            </div>

            <div class="card">
                <p>Total Transaksi</p>
                <h2>{{ $totalTransaksi }}</h2>
            </div>

            <div class="card">
                <p>Transaksi Proses</p>
                <h2>{{ $totalProses }}</h2>
            </div>

            <div class="card">
                <p>Transaksi Selesai</p>
                <h2>{{ $totalSelesai }}</h2>
            </div>

            <div class="card">
                <p>Total Pendapatan</p>
                <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>

        </div>

        <div class="section">
            <h3>Menu Utama</h3>

            <div class="menu">
                <a href="{{ route('admin.services.index') }}">
                    Data Layanan
                </a>

                <a href="{{ route('orders.index') }}">
                    Rekap Transaksi Laundry
                </a>
            </div>
        </div>

        <div class="section">
            <h3>Transaksi Terbaru</h3>

            @if ($transaksiTerbaru->count() > 0)

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>Nomor HP</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($transaksiTerbaru as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->customer_name }}</td>
                                    <td>{{ $transaksi->no_hp }}</td>

                                    <td>
                                        Rp{{ number_format($transaksi->total_price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status {{ strtolower($transaksi->status) }}">
                                            {{ $transaksi->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <p class="empty">Belum ada transaksi laundry.</p>
            @endif

        </div>

    </div>

</body>
</html>
