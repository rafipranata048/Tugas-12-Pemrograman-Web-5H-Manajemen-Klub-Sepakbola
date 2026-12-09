
@extends('layouts.app')

@section('title', 'Manajemen Pelatih')

@section('content')
    <div class="table-header">
        <div>
            <h1>Manajemen Pelatih</h1>
            <p>Daftar pelatih klub sepak bola.</p>
        </div>

        <a href="{{ url('/pelatih/create') }}" class="btn-add">
            + Tambah Pelatih
        </a>
    </div>

    <table class="club-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelatih</th>
                <th>Klub</th>
                <th>Jabatan</th>
                <th>Kewarganegaraan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pelatih as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_pelatih }}</td>
                    <td>{{ $item->klub->nama_klub ?? '-' }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->kewarganegaraan }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ url('/pelatih/' . $item->id_pelatih . '/edit') }}"
                                class="btn-edit">Edit</a>

                            <form action="{{ url('/pelatih/' . $item->id_pelatih) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pelatih ini?')">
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
                    <td colspan="6" style="text-align:center;">
                        Belum ada data pelatih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
