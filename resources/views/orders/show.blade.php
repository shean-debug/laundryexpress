
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi | Laundry Express</title>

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
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }

        .section-title {
            color: #173b63;
            font-size: 17px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f4;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item label {
            display: block;
            color: #718096;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-item p {
            font-size: 14px;
            font-weight: bold;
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
            padding: 13px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            padding-top: 18px;
            margin-top: 15px;
            border-top: 1px solid #edf0f4;
            font-weight: bold;
            color: #173b63;
            font-size: 17px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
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

        .btn-back {
            display: inline-block;
            padding: 11px 17px;
            background: #245b8f;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        @media (max-width: 550px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            table {
                min-width: 500px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Detail Transaksi</h1>
        <p>Informasi transaksi laundry pelanggan.</p>
    </div>

    <div class="card">
        <h2 class="section-title">Informasi Pelanggan</h2>

        <div class="info-grid">
            <div class="info-item">
                <label>Nama Pelanggan</label>
                <p>{{ $order->customer_name }}</p>
            </div>

            <div class="info-item">
                <label>Nomor HP</label>
                <p>{{ $order->no_hp }}</p>
            </div>

            <div class="info-item">
                <label>Tanggal Transaksi</label>
                <p>{{ $order->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <div class="info-item">
    <label>Status Transaksi</label>

    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <select name="status" required>
            <option value="Antrean" {{ $order->status == 'Antrean' ? 'selected' : '' }}>
                Antrean
            </option>

            <option value="Dicuci" {{ $order->status == 'Dicuci' ? 'selected' : '' }}>
                Dicuci
            </option>

            <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>
                Selesai
            </option>
        </select>

        <button type="submit">Simpan Status</button>
    </form>
</div>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Rincian Layanan</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->service->service_name }}</td>
                            <td>{{ $detail->service->category }}</td>
                            <td>
                                Rp{{ number_format($detail->service->price, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $detail->quantity }} {{ $detail->service->unit_type }}
                            </td>
                            <td>
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total">
            <span>Total Pembayaran</span>
            <span>
                Rp{{ number_format($order->total_price, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <a href="{{ route('orders.index') }}" class="btn-back">
        Kembali ke Daftar Transaksi
    </a>

</div>

</body>
</html>
