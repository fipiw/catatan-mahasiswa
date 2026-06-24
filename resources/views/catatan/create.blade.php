<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Catatan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Tambah Catatan</h1>

        @if($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="/catatan" method="POST">
            @csrf
            <label>Judul</label>
            <input type="text" name="judul" placeholder="Masukkan judul catatan...">
            
            <label>Tanggal</label>
            <input type="date" name="tanggal">
            
            <label>Kategori</label>
            <select name="kategori">
                <option value="Akademik">Akademik</option>
                <option value="Tugas">Tugas</option>
                <option value="Pribadi">Pribadi</option>
            </select>
            
            <label>Isi Catatan</label>
            <textarea name="isi" placeholder="Tuliskan isi catatan di sini..."></textarea>

            <div class="form-actions">
                <a href="/catatan" class="btn-back">Kembali</a>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>