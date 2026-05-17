@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white text-center py-3">

                    <h3 class="mb-0">
                        Home
                    </h3>

                </div>

                <div class="card-body p-4 text-center">

                    <h4 class="fw-bold mb-3">
                        Selamat Datang
                    </h4>

                    <p class="text-muted">
                        Anda berhasil login ke aplikasi Praktikum Web 2 Laravel.
                    </p>

                    <hr>

                    <h5 class="mt-4">
                        Halo,
                        <span class="text-primary">
                            {{ auth()->user()->nama ?? 'User' }}
                        </span>
                    </h5>

                    <p>
                        Selamat menggunakan aplikasi.
                    </p>

                    <div class="mt-4">

                        <a href="{{ route('profile') }}"
                           class="btn btn-success">

                            Lihat Profile

                        </a>

                        <a href="{{ route('logout') }}"
                           class="btn btn-danger">

                            Logout

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection