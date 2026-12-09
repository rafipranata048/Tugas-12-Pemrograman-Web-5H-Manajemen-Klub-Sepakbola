@extends('layouts.app')

@section('title', 'Tambah Klub')

@section('content')

    <div class="topbar">
        <div>
            <h2>Tambah Klub</h2>
            <p>Tambahkan informasi klub sepak bola baru</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="content-card">
        <h2>Formulir Data Klub</h2>

        <form action="{{ url('/klub') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama Klub</label>
                <input type="text" name="nama_klub" placeholder="Masukkan nama klub" required>
            </div>

            <div class="form-group">
                <label>Kota</label>
                <input type="text" name="kota" placeholder="Masukkan kota klub" required>
            </div>

            <div class="form-group">
                <label>Stadion</label>
                <input type="text" name="stadion" placeholder="Masukkan nama stadion" required>
            </div>

            <div class="form-group">
                <label>Tahun Berdiri</label>
                <input type="number" name="tahun_berdiri" placeholder="Contoh: 1878" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi klub" required></textarea>
            </div>

            <div class="form-group">
                <label>Foto Klub</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
            </div>

            <div class="form-actions">
                <a href="{{ url('/klub') }}" class="btn-cancel">Kembali</a>
                <button type="submit" class="btn-add">Simpan Klub</button>
            </div>
        </form>
    </div>

@endsection
