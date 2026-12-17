@extends('layouts.guest')

@section('pagename', 'Sign In')

@section('content')
    <div class="container">
        <div class="row flex-center min-vh-100 py-5">
            <div class="col-sm-10 col-md-8 col-lg-5 col-xl-5 col-xxl-4">
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="text-center mb-7">
                        <img src="{{ asset('image/ceals-logo.png') }}" alt="C&EALS" width="110" class="mb-4">
                        <h3 class="text-1000">Complimentary Copy Request 2</h3>
                        <p class="text-700">Sign in to your CCR2 account</p>
                    </div>

                    @error('USERID')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror

                    @error('password')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror

                    <div class="mb-3 text-start">
                        <label class="form-label" for="USERID">User ID</label>
                        <input class="form-control form-control-lg @error('USERID') is-invalid @enderror" id="USERID" name="USERID" type="text" value="{{ old('USERID') }}" placeholder="USERID" required autofocus>
                    </div>

                    <div class="mb-4 text-start">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>
                </form>
            </div>
        </div>
    </div>
@endsection
