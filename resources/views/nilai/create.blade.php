@extends('layouts.app')

@section('title', 'Tambah Nilai')

@section('content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                Tambah Data Nilai
            </h4>

        </div>

        <div class="card-body">

            {{-- Error Validation --}}
            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                action="{{ route('nilai.store') }}"
                method="POST">

                @csrf

                {{-- Pilih Mahasiswa --}}
                <div class="mb-3">

                    <label class="form-label">
                        Mahasiswa
                    </label>

                    <select
                        name="mahasiswa_id"
                        class="form-select"
                        required>

                        <option value="">
                            -- Pilih Mahasiswa --
                        </option>

                        @foreach($mahasiswa as $item)

                            <option value="{{ $item->id }}">

                                {{ $item->nim }} - {{ $item->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Mata Kuliah --}}
                <div class="mb-3">

                    <label class="form-label">
                        Mata Kuliah
                    </label>

                    <select
                        name="mata_kuliah"
                        class="form-select"
                        required>

                        <option value="">
                            -- Pilih Mata Kuliah --
                        </option>

                        <option value="Algoritma 1">
                            Algoritma 1
                        </option>

                        <option value="Algoritma 2">
                            Algoritma 2
                        </option>

                        <option value="Pemrograman Visual 1">
                            Pemrograman Visual 1
                        </option>

                        <option value="Pemrograman Visual 2">
                            Pemrograman Visual 2
                        </option>

                        <option value="Pemrograman Web 1">
                            Pemrograman Web 1
                        </option>

                        <option value="Pemrograman Web 2">
                            Pemrograman Web 2
                        </option>

                        <option value="Pemrograman Web 3">
                            Pemrograman Web 3
                        </option>

                        <option value="Sistem Basis Data">
                            Sistem Basis Data
                        </option>

                        <option value="Multimedia">
                            Multimedia
                        </option>

                    </select>

                </div>

                {{-- Nilai Angka --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nilai Angka
                    </label>

                    <input
                        type="number"
                        name="nilai_angka"
                        class="form-control"
                        min="0"
                        max="100"
                        placeholder="Masukkan nilai 0 - 100"
                        required>

                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Simpan

                    </button>

                    <a
                        href="{{ route('nilai.index') }}"
                        class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection