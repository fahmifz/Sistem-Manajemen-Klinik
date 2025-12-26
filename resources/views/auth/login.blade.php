@extends('layout.landingpage.landing')

@section('title', 'Login')

@section('content')

<section class="section" style="margin-top:120px">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Login</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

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

                            <button class="btn btn-primary w-100">
                                Login
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <small>
                                Belum punya akun?
                                <a href="{{ route('register') }}">Register</a>
                            </small>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
