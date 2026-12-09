@extends('layouts.app')

@section('title', 'Edit Klub')

@section('content')

    <div class="topbar">
        <div>
            <h2>Edit Klub</h2>
            <p>Perbarui informasi klub sepak bola</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="content-card">
        <h2>Formulir Edit Klub</h2>

        <form action="{{ url('/klub/' . $klub->id_klub) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Klub</label>
                <input type="text" name="nama_klub"
                    value="{{ $klub->nama_klub }}" required>
            </div>

            <div class="form-group">
                <label>Kota</label>
                <input type="text" name="kota"
                    value="{{ $klub->kota }}" required>
            </div>

            <div class="form-group">
                <label>Stadion</label>
                <input type="text" name="stadion"
                    value="{{ $klub->stadion }}" required>
            </div>

            <div class="form-group">
                <label>Tahun Berdiri</label>
                <input type="number" name="tahun_berdiri"
                    value="{{ $klub->tahun_berdiri }}" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" required>{{ $klub->deskripsi }}</textarea>
            </div>

            <div class="form-group">
                <label>Foto Klub Saat Ini</label>

                @if ($klub->foto)
                    <div>
                        <img
                            src="{{ asset('storage/' . $klub->foto) }}"
                            width="120"
                            alt="Foto klub"
                        >
                    </div>
                @else
                    <p>Belum ada foto klub.</p>
                @endif
            </div>

            <div class="form-group">
                <label>Ganti Foto Klub (Opsional)</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
            </div>

            <div class="form-actions">
                <a href="{{ url('/klub') }}" class="btn-cancel">
                    Kembali
                </a>

                <button type="submit" class="btn-add">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

@endsection
