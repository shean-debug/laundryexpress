
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Laundry | Laundry Express</title>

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
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            color: #173b63;
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            color: #173b63;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f4;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce3eb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #3478b9;
        }

        .service-list {
            display: grid;
            gap: 14px;
        }

        .service-item {
            border: 1px solid #e0e6ed;
            border-radius: 10px;
            padding: 17px;
            transition: 0.2s;
        }

        .service-item:has(input[type="checkbox"]:checked) {
            border-color: #3478b9;
            background: #f3f8fd;
        }

        .service-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .service-top input {
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .service-info {
            flex: 1;
        }

        .service-name {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .service-category {
            color: #718096;
            font-size: 12px;
        }

        .service-price {
            color: #2673ad;
            font-weight: bold;
            font-size: 14px;
        }

        .quantity-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 7px;
            color: #526174;
        }

        .quantity-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dce3eb;
            border-radius: 7px;
            outline: none;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #245b8f;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #19446e;
        }

        .success {
            background: #e7f7ed;
            color: #247344;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .errors {
            background: #fff0f0;
            color: #b42318;
            padding: 13px 30px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .empty {
            color: #718096;
            font-size: 14px;
            padding: 15px 0;
        }

        @media (max-width: 550px) {
            body {
                padding: 25px 14px;
            }

            .form-card {
                padding: 20px;
            }

            .service-top {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Form Pemesanan Laundry</h1>
        <p>Silakan isi data pelanggan dan pilih layanan laundry yang dibutuhkan.</p>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div class="form-card">
            <h2 class="section-title">Data Pelanggan</h2>

            <div class="form-group">
                <label for="customer_name">Nama Pelanggan</label>
                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    value="{{ old('customer_name') }}"
                    placeholder="Masukkan nama pelanggan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="Contoh: 081234567890"
                    required
                >
            </div>
        </div>

        <div class="form-card">
            <h2 class="section-title">Pilih Layanan Laundry</h2>

            <div class="service-list">
                @forelse ($services as $service)
                    <div class="service-item">

                        <div class="service-top">
                            <input
                                type="checkbox"
                                name="services[{{ $service->id }}][id]"
                                value="{{ $service->id }}"
                                id="service_{{ $service->id }}"
                                {{ old('services.' . $service->id . '.id') ? 'checked' : '' }}
                            >

                            <div class="service-info">
                                <div class="service-name">
                                    {{ $service->service_name }}
                                </div>
                                <div class="service-category">
                                    {{ $service->category }}
                                </div>
                            </div>

                            <div class="service-price">
                                Rp{{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit_type }}
                            </div>
                        </div>

                        <div class="quantity-group">
                            <label for="quantity_{{ $service->id }}">
                                Jumlah / Berat ({{ $service->unit_type }})
                            </label>

                            <input
                                type="number"
                                id="quantity_{{ $service->id }}"
                                name="services[{{ $service->id }}][quantity]"
                                min="1"
                                step="1"
                                value="{{ old('services.' . $service->id . '.quantity') }}"
                                placeholder="Masukkan jumlah"
                            >
                        </div>

                    </div>
                @empty
                    <p class="empty">Belum ada layanan laundry yang tersedia.</p>
                @endforelse
            </div>
        </div>

        <button type="submit" class="btn-submit">
            Simpan Pemesanan
        </button>

    </form>

</div>

</body>
</html>
