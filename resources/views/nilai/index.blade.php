@extends('layouts.app')

@section('title', 'Data Nilai')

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
                Data Nilai Mahasiswa
            </h4>

            <a
                href="{{ route('nilai.create') }}"
                class="btn btn-light btn-sm">

                + Tambah Nilai

            </a>

        </div>

        <div class="card-body">

            {{-- Form Search --}}
            <form
                action="{{ route('nilai.index') }}"
                method="GET"
                class="row g-2 mb-3">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama, NIM, atau mata kuliah..."
                        value="{{ request('search') }}">

                </div>

                <div class="col-md-2 d-grid">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Cari

                    </button>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark text-center">

                        <tr>

                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Nilai Angka</th>
                            <th>Klasifikasi</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($nilais as $item)

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->mahasiswa->nim }}
                                </td>

                                <td>
                                    {{ $item->mahasiswa->nama }}
                                </td>

                                <td>
                                    {{ $item->mata_kuliah }}
                                </td>

                                <td class="text-center">
                                    {{ $item->nilai_angka }}
                                </td>

                                <td class="text-center">

                                    @if($item->klasifikasi == 'A')

                                        <span class="badge bg-success">
                                            {{ $item->klasifikasi }}
                                        </span>

                                    @elseif($item->klasifikasi == 'B')

                                        <span class="badge bg-primary">
                                            {{ $item->klasifikasi }}
                                        </span>

                                    @elseif($item->klasifikasi == 'C')

                                        <span class="badge bg-warning text-dark">
                                            {{ $item->klasifikasi }}
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            {{ $item->klasifikasi }}
                                        </span>

                                    @endif

                                </td>

                                <td class="text-center">

                                    <a
                                        href="{{ route('nilai.show', $item->id) }}"
                                        class="btn btn-info btn-sm">

                                        Detail

                                    </a>

                                    <a
                                        href="{{ route('nilai.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm">

                                        Edit

                                    </a>

                                    <form
                                        action="{{ route('nilai.destroy', $item->id) }}"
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

                                <td colspan="7" class="text-center text-muted">

                                    Data nilai belum tersedia

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">

                {{ $nilais->links() }}

            </div>

        </div>

    </div>

</div>

@endsection