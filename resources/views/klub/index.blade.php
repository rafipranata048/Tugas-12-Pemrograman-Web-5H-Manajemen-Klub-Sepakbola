
@extends('layouts.app')

@section('title', 'Data Klub')

@section('content')

    <div class="topbar">
        <div>
            <h2>Data Klub</h2>
            <p>Kelola informasi klub sepak bola</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="content-card">
        <div class="table-header">
        <h2>Daftar Klub</h2>

        <a href="{{ url('/klub/create') }}" class="btn-add">
            + Tambah Klub
        </a>
        </div>

        <table class="club-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Klub</th>
                    <th>Kota</th>
                    <th>Stadion</th>
                    <th>Tahun Berdiri</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($klub as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            @if ($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="Foto {{ $item->nama_klub }}"
                                    width="60"
                                >
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>{{ $item->nama_klub }}</td>
                        <td>{{ $item->kota }}</td>
                        <td>{{ $item->stadion }}</td>
                        <td>{{ $item->tahun_berdiri }}</td>

                        <td>
    <div class="action-buttons">

        <a href="{{ url('/klub/' . $item->id_klub . '/edit') }}" class="btn-edit">
            Edit
        </a>

        <form action="{{ url('/klub/' . $item->id_klub) }}" method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin menghapus klub ini?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn-delete">
                Hapus
            </button>

        </form>

        </div>
        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data klub.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
