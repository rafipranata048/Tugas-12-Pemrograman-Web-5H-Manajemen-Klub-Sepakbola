
@extends('layouts.app')

@section('title', 'Manajemen Pemain')

@section('content')

    <div class="topbar">
        <div>
            <h2>Manajemen Pemain</h2>
            <p>Kelola data pemain sepak bola</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="content-card">

        <div class="table-header">
            <h2>Daftar Pemain</h2>

            <a href="{{ url('/pemain/create') }}" class="btn-add">
                + Tambah Pemain
            </a>
        </div>

        <table class="club-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemain</th>
                    <th>Klub</th>
                    <th>Posisi</th>
                    <th>Kewarganegaraan</th>
                    <th>Nomor Punggung</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pemain as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_pemain }}</td>
                        <td>{{ $item->klub->nama_klub ?? '-' }}</td>
                        <td>{{ $item->posisi }}</td>
                        <td>{{ $item->kewarganegaraan }}</td>
                        <td>{{ $item->nomor_punggung }}</td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ url('/pemain/' . $item->id_pemain . '/edit') }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ url('/pemain/' . $item->id_pemain) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pemain ini?')">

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
                        <td colspan="7">Belum ada data pemain.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection
