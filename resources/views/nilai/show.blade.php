@extends('layouts.app')

@section('title', 'Detail Nilai')

@section('content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-info text-white">

            <h4 class="mb-0">
                Detail Data Nilai
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">
                        NIM
                    </th>

                    <td>
                        {{ $nilai->mahasiswa->nim }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Nama Mahasiswa
                    </th>

                    <td>
                        {{ $nilai->mahasiswa->nama }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Mata Kuliah
                    </th>

                    <td>
                        {{ $nilai->mata_kuliah }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Nilai Angka
                    </th>

                    <td>
                        {{ $nilai->nilai_angka }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Klasifikasi
                    </th>

                    <td>

                        @if($nilai->klasifikasi == 'A')

                            <span class="badge bg-success">
                                {{ $nilai->klasifikasi }}
                            </span>

                        @elseif($nilai->klasifikasi == 'B')

                            <span class="badge bg-primary">
                                {{ $nilai->klasifikasi }}
                            </span>

                        @elseif($nilai->klasifikasi == 'C')

                            <span class="badge bg-warning text-dark">
                                {{ $nilai->klasifikasi }}
                            </span>

                        @else

                            <span class="badge bg-danger">
                                {{ $nilai->klasifikasi }}
                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>
                        Dibuat Pada
                    </th>

                    <td>
                        {{ $nilai->created_at }}
                    </td>

                </tr>

            </table>

            <div class="d-flex gap-2">

                <a
                    href="{{ route('nilai.edit', $nilai->id) }}"
                    class="btn btn-warning">

                    Edit

                </a>

                <a
                    href="{{ route('nilai.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

@endsection