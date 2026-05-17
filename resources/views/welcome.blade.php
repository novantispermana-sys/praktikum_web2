@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-6 col-lg-5">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white text-center py-3">

                    <h3 class="mb-0">
                        Login
                    </h3>

                </div>

                <div class="card-body p-4">

                    <h5 class="text-center fw-bold mb-2">
                        Selamat Datang
                    </h5>

                    <p class="text-center text-muted mb-4">
                        Silahkan login dengan username dan password anda
                    </p>

                    {{-- Alert Login Gagal --}}
                    @if(session('error'))

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            {{ session('error') }}

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                            </button>

                        </div>

                    @endif

                    {{-- Alert Register Berhasil --}}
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

                    {{-- Alert Validasi --}}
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

                    <form action="{{ route('login.store') }}" method="POST">

                        @csrf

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
                                id="exampleCheck1">

                            <label
                                class="form-check-label"
                                for="exampleCheck1">

                                Remember me

                            </label>

                        </div>

                        <!-- Button -->
                        <div class="d-grid gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary">

                                Login

                            </button>

                            <a
                                href="{{ route('register') }}"
                                class="btn btn-success">

                                Register

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection