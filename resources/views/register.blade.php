@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-6 col-lg-5">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white text-center py-3">

                    <h3 class="mb-0">
                        Register
                    </h3>

                </div>

                <div class="card-body p-4">

                    <h5 class="text-center fw-bold mb-2">
                        Buat Akun Baru
                    </h5>

                    <p class="text-center text-muted mb-4">
                        Silahkan isi data dibawah ini
                    </p>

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

                    <form action="{{ route('register.store') }}" method="POST">

                        @csrf

                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Nama
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                placeholder="Masukkan nama anda"
                                value="{{ old('nama') }}"
                                required>

                        </div>

                        <!-- Username -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Username
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="username"
                                placeholder="Masukkan username anda"
                                value="{{ old('username') }}"
                                required>

                        </div>

                        <!-- Password -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                placeholder="Masukkan password anda"
                                required>

                        </div>

                        <!-- Checkbox -->
                        <div class="mb-3 form-check">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="exampleCheck1"
                                required>

                            <label
                                class="form-check-label"
                                for="exampleCheck1">

                                Saya setuju dengan syarat dan ketentuan

                            </label>

                        </div>

                        <!-- Button -->
                        <div class="d-grid gap-2">

                            <button
                                type="submit"
                                class="btn btn-success">

                                Register

                            </button>

                            <a
                                href="{{ route('login') }}"
                                class="btn btn-primary">

                                Kembali ke Login

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection