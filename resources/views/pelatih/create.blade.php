
@extends('layouts.app')

@section('title', 'Tambah Pelatih')

@section('content')
    <div class="page-header">
        <h1>Tambah Pelatih</h1>
        <p>Masukkan informasi pelatih baru.</p>
    </div>

    <div class="form-container">
        <form action="{{ url('/pelatih') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Pelatih</label>
                <input type="text" name="nama_pelatih" required>
            </div>

            <div class="form-group">
                <label>Klub</label>
                <select name="id_klub" required>
                    <option value="">-- Pilih Klub --</option>
                    @foreach ($klub as $item)
                        <option value="{{ $item->id_klub }}">
                            {{ $item->nama_klub }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" required>
            </div>

            <div class="form-group">
                <label>Kewarganegaraan</label>
                <input type="text" name="kewarganegaraan" required>
            </div>

            <div class="form-actions">
                <a href="{{ url('/pelatih') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-add">Simpan Pelatih</button>
            </div>
        </form>
    </div>
@endsection
