@extends('front.layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item">
                    <a class="white-text" href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item active">Reset Password</li>
            </ol>
        </div>
    </div>
</section>

<!-- Reset Password Section -->
<section class="section-10">
    <div class="container">

        <!-- Success / Error Messages -->
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        @if (Session::has('error'))
            <div class="alert alert-danger">
                {{ Session::get('error') }}
            </div>
        @endif

        <div class="login-form mx-auto" style="max-width: 500px;">
            <form action="{{ route('front.processResetPassword') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <h4 class="modal-title mb-4 text-center">Reset Your Password</h4>

                <!-- New Password -->
                <div class="form-group mb-3">
                    <input type="password" 
                           name="new_password" 
                           class="form-control @error('new_password') is-invalid @enderror" 
                           placeholder="New Password">
                    @error('new_password')
                        <p class="invalid-feedback mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group mb-4">
                    <input type="password" 
                           name="confirm_password" 
                           class="form-control @error('confirm_password') is-invalid @enderror" 
                           placeholder="Confirm Password">
                    @error('confirm_password')
                        <p class="invalid-feedback mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-dark btn-block w-100">
                    Submit
                 </button>

            </form>

            <div class="text-center small mt-3">
                <a href="{{ route('account.login') }}">Click here to login</a>
            </div>
        </div>
    </div>
</section>
@endsection
