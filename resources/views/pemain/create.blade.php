@extends('layouts.app')

@section('title', 'Tambah Pemain')

@section('content')

    <div class="topbar">
        <div>
            <h2>Tambah Pemain</h2>
            <p>Tambahkan informasi pemain sepak bola</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="content-card">
        <h2>Formulir Data Pemain</h2>

        <form action="{{ url('/pemain') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Pemain</label>
                <input type="text" name="nama_pemain"
                    placeholder="Masukkan nama pemain" required>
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
                <label>Posisi</label>
                <select name="posisi" required>
                    <option value="">-- Pilih Posisi --</option>
                    <option value="Penjaga Gawang">Penjaga Gawang</option>
                    <option value="Bek">Bek</option>
                    <option value="Gelandang">Gelandang</option>
                    <option value="Penyerang">Penyerang</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kewarganegaraan</label>
                <input type="text" name="kewarganegaraan"
                    placeholder="Masukkan kewarganegaraan" required>
            </div>

            <div class="form-group">
                <label>Nomor Punggung</label>
                <input type="number" name="nomor_punggung"
                    placeholder="Masukkan nomor punggung" required>
            </div>

            <div class="form-actions">
                <a href="{{ url('/pemain') }}" class="btn-cancel">
                    Kembali
                </a>

                <button type="submit" class="btn-add">
                    Simpan Pemain
                </button>
            </div>

        </form>
    </div>

@endsection
