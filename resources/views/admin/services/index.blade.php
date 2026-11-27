
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan | Laundry Express</title>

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

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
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

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary {
            background: #245b8f;
            color: white;
        }

        .btn-primary:hover {
            background: #173b63;
        }

        .btn-edit {
            background: #e8f1fa;
            color: #245b8f;
        }

        .btn-delete {
            background: #fff0f0;
            color: #c03939;
        }

        .alert {
            background: #e4f7eb;
            color: #25804b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5f8fc;
            color: #526174;
            font-size: 13px;
            font-weight: bold;
            text-align: left;
            padding: 15px 13px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            color: #3d4b5c;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .category {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e8f1fa;
            color: #245b8f;
            font-size: 12px;
            font-weight: bold;
        }

        .price {
            font-weight: bold;
            color: #173b63;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #718096;
            padding: 30px;
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 17px 20px;
            }

            .container {
                padding: 25px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-container {
                padding: 15px;
            }

            table {
                min-width: 850px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Laundry Express</h2>
        <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
    </div>

    <div class="container">

        <div class="header">
            <div>
                <h1>Data Layanan Laundry</h1>
                <p>Kelola jenis layanan dan harga laundry.</p>
            </div>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                + Tambah Layanan
            </a>
        </div>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Satuan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $service->service_name }}</td>

                            <td>
                                <span class="category">
                                    {{ $service->category }}
                                </span>
                            </td>

                            <td class="price">
                                Rp{{ number_format($service->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $service->unit_type }}</td>

                            <td>{{ $service->description ?? '-' }}</td>

                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data layanan laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
