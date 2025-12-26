@extends('layout.landingpage.landing')

@section('title', 'Register')

@section('content')

<section class="section" style="margin-top:120px">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-5">
                <div class="card shadow">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Register</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="name"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="password_confirmation"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="pasien">Pasien</option>
                                    <option value="dokter">Dokter</option>
                                </select>
                            </div>

                            <button class="btn btn-primary w-100">
                                Register
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <small>
                                Sudah punya akun?
                                <a href="{{ route('login') }}">Login</a>
                            </small>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
