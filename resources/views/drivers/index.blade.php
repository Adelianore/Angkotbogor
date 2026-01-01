<!DOCTYPE html>
<html>
<head>
    <title>Sopir Angkot - {{ $background->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .form-section h2 {
            margin-top: 0;
            color: #667eea;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .submit-btn {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }

        .submit-btn:hover {
            background: #5568d3;
        }

        .drivers-section h2 {
            color: #667eea;
            margin-top: 0;
        }

        .driver-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #667eea;
        }

        .driver-info {
            flex: 1;
        }

        .driver-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .driver-phone {
            color: #666;
            font-size: 14px;
        }

        .delete-form {
            margin: 0;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        .empty-state {
            text-align: center;
            color: #999;
            padding: 30px 0;
        }

        .empty-state p {
            margin: 0;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="/" class="back-link">← Kembali ke Home</a>
        <h1>Sopir Angkot: {{ $background->name }}</h1>

        <!-- Add Driver Form -->
        <div class="form-section">
            <h2>Tambah Sopir Baru</h2>
            <form method="POST" action="/drivers">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Sopir</label>
                    <input type="text" id="name" name="name" placeholder="Nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="text" id="phone" name="phone" placeholder="08XX XXXX XXXX" required>
                </div>

                <input type="hidden" name="background_id" value="{{ $background->id }}">

                <button type="submit" class="submit-btn">Tambah Sopir</button>
            </form>
        </div>

        <!-- Drivers List -->
        <div class="drivers-section">
            <h2>Sopir Aktif ({{ $drivers->count() }})</h2>

            @if($drivers->isEmpty())
            <div class="empty-state">
                <p>Belum ada sopir untuk angkot ini.</p>
            </div>
            @else
                @foreach($drivers as $driver)
                <div class="driver-item">
                    <div class="driver-info">
                        <div class="driver-name">{{ $driver->name }}</div>
                        <div class="driver-phone">{{ $driver->phone }}</div>
                    </div>

                    <form method="POST" action="/drivers/{{ $driver->id }}" class="delete-form" onsubmit="return confirm('Hapus sopir ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Hapus</button>
                    </form>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</body>
</html>
