
@extends('layouts.app')

@section('title', 'Edit Pelatih')

@section('content')
    <div class="page-header">
        <h1>Edit Pelatih</h1>
        <p>Perbarui informasi data pelatih.</p>
    </div>

    <div class="form-container">
        <form action="{{ url('/pelatih/' . $pelatih->id_pelatih) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Pelatih</label>
                <input type="text" name="nama_pelatih"
                    value="{{ $pelatih->nama_pelatih }}" required>
            </div>

            <div class="form-group">
                <label>Klub</label>
                <select name="id_klub" required>
                    @foreach ($klub as $item)
                        <option value="{{ $item->id_klub }}"
                            {{ $pelatih->id_klub == $item->id_klub ? 'selected' : '' }}>
                            {{ $item->nama_klub }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan"
                    value="{{ $pelatih->jabatan }}" required>
            </div>

            <div class="form-group">
                <label>Kewarganegaraan</label>
                <input type="text" name="kewarganegaraan"
                    value="{{ $pelatih->kewarganegaraan }}" required>
            </div>

            <div class="form-actions">
                <a href="{{ url('/pelatih') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
