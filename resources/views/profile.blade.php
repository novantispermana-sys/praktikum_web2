@extends('layouts.app')

@section('title', 'Profile')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white text-center py-3">

                    <h3 class="mb-0">
                        Profile User
                    </h3>

                </div>

                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <img
                            src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                            width="120"
                            class="rounded-circle shadow">

                    </div>

                    <table class="table table-bordered">

                        <tr>

                            <th width="30%">
                                Nama
                            </th>

                            <td>
                                {{ $profile->nama }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Username
                            </th>

                            <td>
                                {{ $profile->username }}
                            </td>

                        </tr>

                    </table>

                    <div class="text-center mt-4">

                        <a href="{{ route('home') }}"
                           class="btn btn-primary">

                            Kembali ke Home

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