@extends('admin.layouts.app')

@section('content')
<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Brand</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('brands.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form id="editBrandForm" name="editBrandForm" method="post">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" 
                                       placeholder="Name" value="{{ $brand->name }}">
                                <p></p>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" readonly name="slug" id="slug" class="form-control" 
                                       placeholder="Slug" value="{{ $brand->slug }}">
                                <p></p>
                            </div>
                        </div>

                        <!-- Image Upload
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Brand Image</label>
                                <div id="image" class="dropzone"></div>
                                <input type="hidden" name="image_id" id="image_id">
                            </div>
                        </div> -->

                          <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option {{ $brand->status == 1 ? 'selected' : '' }} value="1">Active</option>
                                    <option {{ $brand->status == 0 ? 'selected' : '' }} value="0">Blocked</option>
                                </select>
                                <p></p>
                            </div>
                        </div>

                    </div>
                </div>							
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
/* ---------- Edit Brand Submit ---------- */
$("#editBrandForm").submit(function(event) {
    event.preventDefault();
    let element = $(this);
    let submitBtn = element.find("button[type=submit]");
    submitBtn.prop('disabled', true);

    // Clear previous validation errors
    $("input, select").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");

    let formData = element.serializeArray();
    formData.push({ name: '_method', value: 'PUT' }); // Laravel method spoofing

    $.ajax({
        url: '{{ route("brands.update", $brand->id) }}',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response){
            submitBtn.prop('disabled', false);

            if (response.status === true) {
                window.location.href = "{{ route('brands.index') }}";
                return;
            }

            if (response.notFound === true) {
                window.location.href = "{{ route('brands.index') }}";
                return;
            }

            let errors = response.errors || {};

            // Name error
            if (errors.name) {
                $("#name").addClass('is-invalid')
                          .siblings('p').addClass('invalid-feedback')
                          .html(errors.name);
            }

            // Slug error
            if (errors.slug) {
                $("#slug").addClass('is-invalid')
                          .siblings('p').addClass('invalid-feedback')
                          .html(errors.slug);
            }
        },
        error: function(){
            submitBtn.prop('disabled', false);
            console.log("Something went wrong");
        }
    });
});

/* ---------- Auto-generate Slug ---------- */
$("#name").change(function(){
    let element = $(this);
    let submitBtn = $("#editBrandForm").find("button[type=submit]");
    submitBtn.prop('disabled', true);

    $.ajax({
        url: '{{ route("getSlug") }}',
        type: 'GET',
        data: { title: element.val() },
        dataType: 'json',
        success: function(response){
            submitBtn.prop('disabled', false);
            if (response.status === true) {
                $("#slug").val(response.slug);
            }
        },
        error: function(){
            submitBtn.prop('disabled', false);
            console.log("Slug generation failed.");
        }
    }); 
});

/* ---------- Dropzone Image Upload ---------- */
Dropzone.autoDiscover = false;
$("#image").dropzone({ 
    init: function() {
        this.on('addedfile', function(file) {
            if (this.files.length > 1) {
                this.removeFile(this.files[0]);
            }
        });
    },
    url: "{{ route('temp-images.create') }}",
    maxFiles: 1,
    paramName: 'image',
    addRemoveLinks: true,
    acceptedFiles: "image/jpeg,image/png,image/gif",
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }, 
    success: function(file, response){
        $("#image_id").val(response.image_id);
    },
    error: function(file, response){
        console.log("Image upload failed");
    }
});
</script>
@endsection
