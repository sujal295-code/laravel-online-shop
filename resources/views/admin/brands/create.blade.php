@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Brand</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('brands.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form id="createBrandForm" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name">
                                <p class="text-danger mb-0"></p>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" readonly>
                                <p class="text-danger mb-0"></p>
                            </div>
                        </div>
                        
                        <!--Image Upload -->
                        <!-- <div class="col-md-6">
                            <div class="mb-3">
                                <label>Brand Image</label>
                                <div class="dropzone" id="imageUpload"></div>
                                <input type="hidden" name="image_id" id="image_id">
                                <p class="text-danger mb-0"></p>
                            </div>
                        </div> -->

                           <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Blocked</option>
                                </select>
                                <p class="text-danger mb-0"></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection


@section('customJs')
<script>
$(document).ready(function () {

    /* ----------------- Submit Brand Form ----------------- */
    $("#createBrandForm").submit(function (event) {
        event.preventDefault();
        let form = $(this);
        let submitBtn = form.find("button[type=submit]");
        submitBtn.prop('disabled', true);

        $.ajax({
            url: '{{ route("brands.store") }}',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function (response) {
                submitBtn.prop('disabled', false);

                // Clear previous validation
                form.find("input, select").removeClass("is-invalid");
                form.find("p.text-danger").html("");

                if (response.status === true) {
                    window.location.href = "{{ route('brands.index') }}";
                    return;
                }

                // Show validation errors
                if (response.errors) {
                    $.each(response.errors, function (field, message) {
                        $("#" + field)
                            .addClass("is-invalid")
                            .siblings("p")
                            .addClass("invalid-feedback")
                            .html(message[0]);
                    });
                }
            },
            error: function () {
                console.log("Something went wrong.");
                submitBtn.prop('disabled', false);
            }
        });
    });


    /* ----------------- Auto Generate Slug ----------------- */
    $("#name").on("change", function () {
        let nameValue = $(this).val();
        let submitBtn = $("#createBrandForm").find("button[type=submit]");
        submitBtn.prop('disabled', true);

        $.ajax({
            url: '{{ route("getSlug") }}',
            type: 'GET',
            data: { title: nameValue },
            dataType: 'json',
            success: function (response) {
                submitBtn.prop('disabled', false);
                if (response.status === true) {
                    $("#slug").val(response.slug);
                }
            },
            error: function () {
                submitBtn.prop('disabled', false);
                console.log("Slug generation failed.");
            }
        });
    });


    /* ----------------- Dropzone Image Upload ----------------- */
    Dropzone.autoDiscover = false;

    let dropzone = new Dropzone("#imageUpload", {
        url: "{{ route('temp-images.create') }}",
        maxFiles: 1,
        paramName: "image",
        acceptedFiles: "image/jpeg,image/png,image/jpg",
        addRemoveLinks: true,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

        success: function (file, response) {
            $("#image_id").val(response.image_id);
        },
        removedfile: function (file) {
            $("#image_id").val("");
            file.previewElement.remove();
        },
        init: function () {
            this.on("addedfile", function (file) {
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });
        }
    });

});
</script>
@endsection
