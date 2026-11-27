
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan | Laundry Express</title>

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
        }

        .navbar h2 {
            font-size: 20px;
        }

        .container {
            max-width: 700px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        h1 {
            color: #173b63;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: bold;
            color: #34445a;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dce3ec;
            border-radius: 7px;
            font-size: 14px;
            color: #263445;
            background: white;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #245b8f;
        }

        input::placeholder, textarea::placeholder {
            color: #a0aab8;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #c03939;
            font-size: 12px;
            margin-top: 7px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        button, .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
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

        .btn-secondary {
            background: #edf1f6;
            color: #526174;
        }

        .btn-secondary:hover {
            background: #e0e7ef;
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 17px 20px;
            }

            .container {
                margin: 25px auto;
            }

            .form-container {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Laundry Express</h2>
    </div>

    <div class="container">
        <div class="form-container">

            <h1>Tambah Layanan</h1>
            <p class="subtitle">Masukkan informasi layanan laundry baru.</p>

            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text"
                           name="service_name"
                           value="{{ old('service_name') }}"
                           placeholder="Contoh: Cuci Reguler"
                           required>

                    @error('service_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Reguler" {{ old('category') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="Express" {{ old('category') == 'Express' ? 'selected' : '' }}>Express</option>
                        <option value="Superkilat" {{ old('category') == 'Superkilat' ? 'selected' : '' }}>Superkilat</option>
                    </select>

                    @error('category')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           placeholder="Contoh: 7000"
                           min="0"
                           required>

                    @error('price')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="unit_type" required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="Kg" {{ old('unit_type') == 'Kg' ? 'selected' : '' }}>Kg</option>
                        <option value="Pcs" {{ old('unit_type') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                    </select>

                    @error('unit_type')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description"
                              placeholder="Masukkan deskripsi layanan">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <button type="submit" class="btn-primary">Simpan</button>

                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
