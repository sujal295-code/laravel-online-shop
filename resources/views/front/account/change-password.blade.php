@extends('front.layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="#">My Account</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ol>
        </div>
    </div>
</section>

<!-- Change Password Section -->
<section class="section-11">
    <div class="container mt-5">
        <div class="row">
            
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('front.account.common.sidebar')
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                @include('front.account.common.message')
                
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Change Password</h2>
                    </div>

                    <form action="{{ route('account.processChangePassword') }}" method="post" id="changePasswordForm" name="changePasswordForm">
                        @csrf
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="old_password">Old Password</label>
                                <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
                                <p></p>
                            </div>

                            <div class="mb-3">
                                <label for="new_password">New Password</label>
                                <input type="password" name="new_password" id="new_password" placeholder="New Password" class="form-control">
                                <p></p>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control">
                                <p></p>
                            </div>

                            <div class="d-flex">
                                <button id="submit" name="submit" type="submit" class="btn btn-dark">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {
    $("#changePasswordForm").submit(function(event) {
        event.preventDefault();
        console.log("Form submitted!");

        $.ajax({
            url: '{{ route("account.processChangePassword") }}',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.status === true) {
                    alert(response.message);
                    window.location.href = "{{ route('account.changePassword') }}";
                } else {
                    var errors = response.errors || {};
                    ["old_password", "new_password", "confirm_password"].forEach(function(id) {
                        if (errors[id]) {
                            $("#" + id).addClass('is-invalid')
                                .siblings('p')
                                .addClass('invalid-feedback')
                                .html(errors[id]);
                        } else {
                            $("#" + id).removeClass('is-invalid')
                                .siblings('p')
                                .removeClass('invalid-feedback')
                                .html("");
                        }
                    });
                }
            },
            error: function(xhr) {
                console.log("Error:", xhr.responseText);
            }
        });
    });
});
</script>
@endsection



