@extends('front.layouts.app')

@section('content')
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

<section class="section-11">
    <div class="container mt-5">
        <div class="row">
            {{-- Sidebar --}}
            <div class="col-md-3">
                @include('front.account.common.sidebar')
            </div>

            {{-- Main Content --}}
            <div class="col-md-9">
                @include('front.account.common.message')

                {{-- Profile Section --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
                    </div>

                    <form action="{{ route('account.updateProfile') }}" method="POST" id="profileForm">
                        @csrf
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input value="{{ $user->name ?? '' }}" type="text" name="name" id="name"
                                        placeholder="Enter Your Name" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="mb-3">
                                    <label for="email">Email</label>
                                    <input value="{{ $user->email ?? '' }}" type="text" name="email" id="email"
                                        placeholder="Enter Your Email" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="mb-3">
                                    <label for="phone">Phone</label>
                                    <input value="{{ $user->phone ?? '' }}" type="text" name="phone" id="phone"
                                        placeholder="Enter Your Phone" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="d-flex">
                                    <button class="btn btn-dark" type="submit">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Address Section --}}
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Address</h2>
                    </div>

                    <form action="{{ route('account.updateAddress') }}" method="POST" id="addressForm">
                        @csrf
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name">First Name</label>
                                    <input value="{{ $address->first_name ?? '' }}" type="text" name="first_name" id="first_name"
                                        placeholder="Enter Your First Name" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name">Last Name</label>
                                    <input value="{{ $address->last_name ?? '' }}" type="text" name="last_name" id="last_name"
                                        placeholder="Enter Your Last Name" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="address_email">Email</label>
                                    <input value="{{ $address->email ?? '' }}" type="text" name="email" id="address_email"
                                        placeholder="Enter Your Email" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="mobile">Mobile</label>
                                    <input value="{{ $address->mobile ?? '' }}" type="text" name="mobile" id="mobile"
                                        placeholder="Enter Your Mobile No." class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="country_id">Country</label>
                                    <select name="country_id" id="country_id" class="form-control">
                                        <option value="">Select a Country</option>
                                        @if (!empty($countries) && $countries->isNotEmpty())
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}" {{ (isset($address) && $address->country_id == $country->id) ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="address">Address</label>
                                    <textarea name="address" id="address" cols="30" rows="5" class="form-control">{{ $address->address ?? '' }}</textarea>
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="apartment">Apartment</label>
                                    <input value="{{ $address->apartment ?? '' }}" type="text" name="apartment" id="apartment"
                                        placeholder="Apartment" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="city">City</label>
                                    <input value="{{ $address->city ?? '' }}" type="text" name="city" id="city"
                                        placeholder="City" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="state">State</label>
                                    <input value="{{ $address->state ?? '' }}" type="text" name="state" id="state"
                                        placeholder="State" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="zip">Zip</label>
                                    <input value="{{ $address->zip ?? '' }}" type="text" name="zip" id="zip"
                                        placeholder="Zip" class="form-control">
                                    <p class="text-danger"></p>
                                </div>

                                <div class="d-flex">
                                    <button class="btn btn-dark" type="submit">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div> {{-- col-md-9 --}}
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(function() {

    // Function to show success message
    function showSuccessMessage(formId, message) {
        let alertBox = `
            <div class="alert alert-success mt-3" role="alert">
                ${message}
            </div>
        `;
        $(formId + ' .card-body').prepend(alertBox);
        setTimeout(() => {
            $(formId + ' .alert').fadeOut(500, function() { $(this).remove(); });
        }, 3000);
    }

    // -----------------------
    // Update Profile
    // -----------------------
    $("#profileForm").submit(function(event){
        event.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('#profileForm p.text-danger').html('');
                $('#profileForm input').removeClass('is-invalid');
                if(response.status === true) {
                    showSuccessMessage('#profileForm', response.message || 'Profile updated successfully!');
                } else {
                    let errors = response.errors || {};
                    for (let field in errors) {
                        let input = $('#profileForm [name="'+field+'"]');
                        input.addClass('is-invalid').siblings('p.text-danger').html(errors[field][0]);
                    }
                }
            },
            error: function(xhr) {
                alert('Something went wrong while updating profile.');
                console.log(xhr.responseText);
            }
        });
    });

    // -----------------------
    // Update Address
    // -----------------------
    $("#addressForm").submit(function(event){
        event.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('#addressForm p.text-danger').html('');
                $('#addressForm input, #addressForm textarea, #addressForm select').removeClass('is-invalid');
                if(response.status === true) {
                    showSuccessMessage('#addressForm', response.message || 'Address updated successfully!');
                } else {
                    let errors = response.errors || {};
                    for (let field in errors) {
                        let input = $('#addressForm [name="'+field+'"]');
                        input.addClass('is-invalid').siblings('p.text-danger').html(errors[field][0]);
                    }
                }
            },
            error: function(xhr) {
                alert('Something went wrong while updating address.');
                console.log(xhr.responseText);
            }
        });
    });
});
</script>
@endsection
