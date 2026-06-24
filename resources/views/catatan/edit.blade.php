<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Catatan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Catatan</h1>

        @if($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="/catatan/{{ $catatan->id }}" method="POST">
            @csrf
            @method('PUT')

            <label>Judul</label>
            <input type="text" name="judul" value="{{ $catatan->judul }}">

            <label>Isi</label>
            <textarea name="isi" rows="5" cols="40">{{ $catatan->isi }}</textarea>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $catatan->tanggal }}">

            <label>Kategori</label>
            <select name="kategori">
                <option value="Akademik" @selected($catatan->kategori == 'Akademik')>Akademik</option>
                <option value="Tugas" @selected($catatan->kategori == 'Tugas')>Tugas</option>
                <option value="Pribadi" @selected($catatan->kategori == 'Pribadi')>Pribadi</option>
            </select>

            <div class="form-actions">
                <a href="/catatan" class="btn-back">Kembali</a>
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</body>
</html>