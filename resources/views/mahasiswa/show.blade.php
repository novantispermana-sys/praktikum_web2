@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Detail Mahasiswa
            </h4>

            <a
                href="{{ route('mahasiswa.index') }}"
                class="btn btn-light btn-sm">

                Kembali

            </a>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Foto -->
                <div class="col-md-4 text-center mb-4">

                    @if($mahasiswa->foto)

                        <img
                            src="{{ asset('storage/' . $mahasiswa->foto) }}"
                            class="img-fluid rounded shadow"
                            width="250">

                    @else

                        <div class="border rounded p-5 text-muted">

                            Tidak ada foto

                        </div>

                    @endif

                </div>

                <!-- Detail -->
                <div class="col-md-8">

                    <table class="table table-bordered">

                        <tr>
                            <th width="30%">Nama</th>
                            <td>{{ $mahasiswa->nama }}</td>
                        </tr>

                        <tr>
                            <th>NIM</th>
                            <td>{{ $mahasiswa->nim }}</td>
                        </tr>

                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $mahasiswa->jenis_kelamin }}</td>
                        </tr>

                        <tr>
                            <th>Tempat Lahir</th>
                            <td>{{ $mahasiswa->tempat_lahir }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $mahasiswa->tanggal_lahir }}</td>
                        </tr>

                        <tr>
                            <th>Jurusan</th>
                            <td>{{ $mahasiswa->jurusan }}</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>{{ $mahasiswa->alamat }}</td>
                        </tr>

                    </table>

                    <div class="mt-3 d-flex gap-2">

                        <a
                            href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
                            class="btn btn-warning">

                            Edit Data

                        </a>

                        <form
                            action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data?')">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection