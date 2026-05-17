@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-warning text-dark">

            <h4 class="mb-0">
                Edit Data Nilai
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
                action="{{ route('nilai.update', $nilai->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                {{-- Mahasiswa --}}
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

                            <option
                                value="{{ $item->id }}"
                                {{ $nilai->mahasiswa_id == $item->id ? 'selected' : '' }}>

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

                        @php

                            $matkul = [
                                'Algoritma 1',
                                'Algoritma 2',
                                'Pemrograman Visual 1',
                                'Pemrograman Visual 2',
                                'Pemrograman Web 1',
                                'Pemrograman Web 2',
                                'Pemrograman Web 3',
                                'Sistem Basis Data',
                                'Multimedia'
                            ];

                        @endphp

                        @foreach($matkul as $mk)

                            <option
                                value="{{ $mk }}"
                                {{ $nilai->mata_kuliah == $mk ? 'selected' : '' }}>

                                {{ $mk }}

                            </option>

                        @endforeach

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
                        value="{{ $nilai->nilai_angka }}"
                        required>

                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-warning">

                        Update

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