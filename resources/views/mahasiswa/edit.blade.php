@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="container py-4">

    {{-- Alert Error --}}
    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-header bg-warning text-dark">

            <h4 class="mb-0">
                Edit Data Mahasiswa
            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Nama Mahasiswa
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama', $mahasiswa->nama) }}"
                        required>

                </div>

                <!-- NIM -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        NIM
                    </label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        value="{{ old('nim', $mahasiswa->nim) }}"
                        required>

                </div>

                <!-- Jenis Kelamin -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Jenis Kelamin
                    </label>

                    <select
                        name="jenis_kelamin"
                        class="form-select"
                        required>

                        <option value="Laki-laki"
                            {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>

                            Laki-laki

                        </option>

                        <option value="Perempuan"
                            {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>

                            Perempuan

                        </option>

                    </select>

                </div>

                <!-- Tempat Lahir -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Tempat Lahir
                    </label>

                    <input
                        type="text"
                        name="tempat_lahir"
                        class="form-control"
                        value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}"
                        required>

                </div>

                <!-- Tanggal Lahir -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Tanggal Lahir
                    </label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        class="form-control"
                        value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}"
                        required>

                </div>

                <!-- Jurusan -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Jurusan
                    </label>

                    <input
                        type="text"
                        name="jurusan"
                        class="form-control"
                        value="{{ old('jurusan', $mahasiswa->jurusan) }}"
                        required>

                </div>

                <!-- Alamat -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        rows="4"
                        class="form-control"
                        required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>

                </div>

                <!-- Foto Lama -->
                @if($mahasiswa->foto)

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Foto Saat Ini
                        </label>

                        <br>

                        <img
                            src="{{ asset('storage/' . $mahasiswa->foto) }}"
                            width="120"
                            class="rounded shadow">

                    </div>

                @endif

                <!-- Foto Baru -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Ganti Foto
                    </label>

                    <input
                        type="file"
                        name="foto"
                        class="form-control">

                </div>

                <!-- Button -->
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-warning">

                        Update

                    </button>

                    <a
                        href="{{ route('mahasiswa.index') }}"
                        class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection