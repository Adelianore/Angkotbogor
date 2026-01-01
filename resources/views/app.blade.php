<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Background</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            background-size: cover;
            background-position: center;
            transition: background 0.4s;
        }

        .top-bar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 10px;
            background: rgba(0,0,0,0.6);
            display: flex;
            gap: 10px;
        }

        button {
            padding: 8px 14px;
            cursor: pointer;
        }

        /* Popup modal */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 300px;
        }
    </style>
</head>

<body id="app" data-backgrounds='@json($backgrounds)'>

<div class="top-bar" id="buttons">
    <button class="add-btn" onclick="openModal()">＋</button>

    @foreach($backgrounds as $bg)
    <div class="bg-item">
        <button class="bg-btn" data-path="/storage/{{ $bg->path }}">{{ $bg->name }}</button>

        <a href="/drivers/{{ $bg->id }}" class="drivers-link" title="Lihat sopir">👤</a>

        <form method="POST" action="/background/{{ $bg->id }}" onsubmit="return confirm('Hapus background ini?');">
            @csrf
            @method('DELETE')
            <button class="delete-btn" type="submit">×</button>
        </form>
    </div>
    @endforeach
</div>

<!-- Popup modal -->
<div class="modal" id="modal">
    <div class="modal-content">
        <form method="POST" action="/background/upload" enctype="multipart/form-data">
            @csrf

            <label>Nama</label>
            <input type="text" name="name" placeholder="Nama tombol" required>

            <label>Gambar</label>
            <input type="file" name="image" required>

            <div style="margin-top:12px; display:flex; gap:8px; justify-content:flex-end;">
                <button type="submit">Tambah</button>
                <button type="button" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const btns = document.querySelectorAll('.bg-btn');
    btns.forEach(b => {
        b.addEventListener('click', () => {
            document.body.style.backgroundImage = `url('${b.dataset.path}')`;
        });
    });

    // Open popup
    function openModal() {
        document.getElementById('modal').style.display = 'flex';
    }

    // Close popup
    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }
</script>

<style>
    .bg-item { display:inline-flex; align-items:center; gap:6px; margin-left:8px; }
    .bg-btn { background:#ffffff33; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
    .bg-btn:hover { background:#ffffff55; }
    .drivers-link { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:#ffffff22; color:#fff; text-decoration:none; border-radius:6px; font-size:16px; cursor:pointer; }
    .drivers-link:hover { background:#ffffff55; }
    .delete-btn { background:transparent; color:#fff; border:none; font-weight:bold; cursor:pointer; padding:4px 8px; }
    .add-btn { background:#ffffff22; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
    .modal-content input { width:100%; margin-top:6px; }
</style>

</body>
</html>

