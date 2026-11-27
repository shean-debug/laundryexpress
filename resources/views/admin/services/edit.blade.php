
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Laundry Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        .navbar {
            background: #2563eb;
            color: white;
            padding: 20px 30px;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h2 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Laundry Express</h2>
    </div>

    <div class="container">
        <div class="form-container">

            <h2>Edit Layanan</h2>
            <p class="subtitle">Perbarui informasi layanan laundry.</p>

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text"
                           name="service_name"
                           value="{{ old('service_name', $service->service_name) }}"
                           required>

                    @error('service_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" required>
                        <option value="Reguler" {{ old('category', $service->category) == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="Express" {{ old('category', $service->category) == 'Express' ? 'selected' : '' }}>Express</option>
                        <option value="Superkilat" {{ old('category', $service->category) == 'Superkilat' ? 'selected' : '' }}>Superkilat</option>
                    </select>

                    @error('category')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price', $service->price) }}"
                           min="0"
                           required>

                    @error('price')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="unit_type" required>
                        <option value="Kg" {{ old('unit_type', $service->unit_type) == 'Kg' ? 'selected' : '' }}>Kg</option>
                        <option value="Pcs" {{ old('unit_type', $service->unit_type) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                    </select>

                    @error('unit_type')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description">{{ old('description', $service->description) }}</textarea>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>

                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
