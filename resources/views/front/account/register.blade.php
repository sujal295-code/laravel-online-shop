@extends('front.layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
                <li class="breadcrumb-item active">Register</li>
            </ol>
        </div>
    </div>
</section>

<!-- Register Section -->
<section class="section-10">
    <div class="container">
        <div class="login-form">
            <form action="{{ route('account.processRegister') }}" method="POST" name="registrationForm" id="registrationForm">
                @csrf
                <h4 class="modal-title">Register Now</h4>

                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Name" id="name" name="name">
                    <p></p>
                </div>

                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Email" id="email" name="email">
                    <p></p>
                </div>

                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Phone" id="phone" name="phone">
                    <p></p>
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Password" id="password" name="password">
                    <p></p>
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Confirm Password" id="password_confirmation" name="password_confirmation">
                    <p></p>
                </div>

                <div class="form-group small">
                    <a href="{{ route('front.forgotPassword') }}" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-dark btn-block btn-lg">Register</button>
                
            </form>

            <div class="text-center small mt-3">
                Already have an account? <a href="{{ route('account.login') }}">Login Now</a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script type="text/javascript">
$("#registrationForm").submit(function(event) {
    event.preventDefault();

    $.ajax({
        url: '{{ route("account.processRegister") }}',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {

            // Clear previous errors
            $("#registrationForm input").removeClass('is-invalid');
            $("#registrationForm p").removeClass('invalid-feedback').html('');

            if (response.status === false) {
                // Handle validation errors
                let errors = response.errors;
                if (errors.name) {
                    $("#name").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.name);
                }
                if (errors.email) {
                    $("#email").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.email);
                }
                if (errors.phone) {
                    $("#phone").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.phone);
                }
                if (errors.password) {
                    $("#password").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.password);
                }
                if (errors.password_confirmation) {
                    $("#password_confirmation").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.password_confirmation);
                }
            } else if (response.status === true) {
                // Success — redirect to login
                window.location.href = "{{ route('account.login') }}";
            }
        },
        error: function() {
            console.log('Something went wrong');
        }
    });
});
</script>
@endsection
