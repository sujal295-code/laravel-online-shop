@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <ol class="breadcrumb primary-color mb-0">
            <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active">Forgot Password</li>
        </ol>
    </div>
</section>

<section class="section-10">
    <div class="container">
        @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::has('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <div class="login-form mx-auto" style="max-width: 500px;">
            <form action="{{ route('front.processForgotPassword') }}" method="POST">
                @csrf
                <h4 class="modal-title mb-4 text-center">Forgot Password</h4>

                <div class="form-group mb-4">
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror"
                           name="email" 
                           placeholder="Enter your email address"
                           value="{{ old('email') }}"
                           required
                    >
                    @error('email')
                        <p class="invalid-feedback mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark btn-block w-100">Submit</button>
            </form>

            <div class="text-center small mt-3">
                <a href="{{ route('account.login') }}">Back to Login</a>
            </div>
        </div>
    </div>
</section>
@endsection
