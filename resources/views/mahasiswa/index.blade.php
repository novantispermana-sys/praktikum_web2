@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="container py-4">

    {{-- Alert Success --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Data Mahasiswa
            </h4>

            <a
                href="{{ route('mahasiswa.create') }}"
                class="btn btn-light btn-sm">

                + Tambah Mahasiswa

            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark text-center">

                        <tr>

                            <th>No</th>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($mahasiswa as $item)

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-center">

                                    @if($item->foto)

                                        <img
                                            src="{{ asset('storage/' . $item->foto) }}"
                                            width="70"
                                            class="rounded">

                                    @else

                                        <span class="text-muted">
                                            Tidak ada foto
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $item->nim }}
                                </td>

                                <td>
                                    {{ $item->nama }}
                                </td>

                                <td>
                                    {{ $item->jenis_kelamin }}
                                </td>

                                <td>
                                    {{ $item->tempat_lahir }}
                                </td>

                                <td>
                                    {{ $item->tanggal_lahir }}
                                </td>

                                <td>
                                    {{ $item->jurusan }}
                                </td>

                                <td class="text-center">

                                    <a
                                        href="{{ route('mahasiswa.show', $item->id) }}"
                                        class="btn btn-info btn-sm">

                                        Detail

                                    </a>

                                    <a
                                        href="{{ route('mahasiswa.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm">

                                        Edit

                                    </a>

                                    <form
                                        action="{{ route('mahasiswa.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data?')">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9" class="text-center text-muted">

                                    Data mahasiswa belum ada

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection