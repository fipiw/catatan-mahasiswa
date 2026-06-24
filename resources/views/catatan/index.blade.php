<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Catatan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="index-container">
        <h1><img src="{{ asset('notes_icon.png') }}" alt="Note Icon" width="40" height="40">  My Notes</h1>
        <h3>STMIK El Rahma Yogyakarta</h3>
        <br><hr><br>
        Catat semua kegiatan, tugas, dan informasi penting selama perkuliahan di sini!
        <br><br>
        
        {{-- Alert Error tetap dipertahankan di sini --}}
        @if($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <br>

        <div class="index-header">
            <a href="/catatan/create" class="btn-add">+ Tambah Catatan</a>
        </div>

        @if($catatan->count() > 0)

        <div class="notes-grid">
            @foreach ($catatan as $c)
            <div class="note-card">
                <div class="note-card-header">
                    <span class="note-category">{{ $c->kategori }}</span>
                    <span class="note-date">{{ $c->tanggal }}</span>
                </div>
                
                <h4 class="note-title">{{ $c->judul }}</h4>
                <p class="note-body">{{ $c->isi }}</p>
                
                <div class="note-actions">
                    <div class="action-group">
                        <a href="/catatan/{{ $c->id }}/edit" class="btn-edit">Edit</a>
                        <form action="/catatan/{{ $c->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger" type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <div class="empty-state" style="text-align: center">
            <div class="empty-icon">📝</div>
            <h3>Belum ada catatan</h3>
            <br><br>
        </div>
        @endif
    </div>
</body>
</html>