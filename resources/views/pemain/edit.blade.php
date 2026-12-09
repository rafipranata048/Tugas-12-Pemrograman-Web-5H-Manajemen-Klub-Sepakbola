
@extends('layouts.app')

@section('title', 'Edit Pemain')

@section('content')
    <div class="page-header">
        <h1>Edit Pemain</h1>
        <p>Perbarui informasi data pemain.</p>
    </div>

    <div class="form-container">
        <form action="{{ url('/pemain/' . $pemain->id_pemain) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Pemain</label>
                <input type="text" name="nama_pemain"
                    value="{{ $pemain->nama_pemain }}" required>
            </div>

            <div class="form-group">
                <label>Klub</label>
                <select name="id_klub" required>
                    @foreach ($klub as $item)
                        <option value="{{ $item->id_klub }}"
                            {{ $pemain->id_klub == $item->id_klub ? 'selected' : '' }}>
                            {{ $item->nama_klub }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Posisi</label>
                <select name="posisi" required>
                    @foreach (['Penjaga Gawang', 'Bek', 'Gelandang', 'Penyerang'] as $posisi)
                        <option value="{{ $posisi }}"
                            {{ $pemain->posisi == $posisi ? 'selected' : '' }}>
                            {{ $posisi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Kewarganegaraan</label>
                <input type="text" name="kewarganegaraan"
                    value="{{ $pemain->kewarganegaraan }}" required>
            </div>

            <div class="form-group">
                <label>Nomor Punggung</label>
                <input type="number" name="nomor_punggung"
                    value="{{ $pemain->nomor_punggung }}" min="1" max="99" required>
            </div>

            <div class="form-actions">
                <a href="{{ url('/pemain') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
