@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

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

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                Tambah Data Mahasiswa
            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('mahasiswa.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Nama Mahasiswa
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama mahasiswa"
                        value="{{ old('nama') }}"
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
                        placeholder="Masukkan NIM"
                        value="{{ old('nim') }}"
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

                        <option value="">
                            -- Pilih Jenis Kelamin --
                        </option>

                        <option value="Laki-laki">
                            Laki-laki
                        </option>

                        <option value="Perempuan">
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
                        placeholder="Masukkan tempat lahir"
                        value="{{ old('tempat_lahir') }}"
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
                        value="{{ old('tanggal_lahir') }}"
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
                        placeholder="Masukkan jurusan"
                        value="{{ old('jurusan') }}"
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
                        placeholder="Masukkan alamat"
                        required>{{ old('alamat') }}</textarea>

                </div>

                <!-- Foto -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Foto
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
                        class="btn btn-success">

                        Simpan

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