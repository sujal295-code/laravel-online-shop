@extends('admin.layouts.app')

@section('content')
<!-- Content Header -->
<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="{{ route('categories.store') }}" method="POST" id="categoryForm" name="categoryForm">
            @csrf
            <div class="card">
                <div class="card-body">                             
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name">   
                                <p class="invalid-feedback"></p>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug">   
                                <p class="invalid-feedback"></p> 
                            </div>
                        </div>  

                        <!-- Image Upload -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="hidden" id="image_id" name="image_id" value="">
                                <label for="image">Image</label>
                                <div id="image" class="dropzone dz-clickable">
                                    <div class="dz-message needsclick">    
                                        <br>Drop files here or click to upload.<br><br>                                            
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Blocked</option>
                                </select>
                            </div>
                        </div>  

                        <!-- Show on Home -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="showHome">Show on Home</label>
                                <select name="showHome" id="showHome" class="form-control">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>  
                    </div>
                </div>                          
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<style>
/* --- Dropzone Styling --- */
.dropzone {
    border: 2px dashed #0087F7 !important;
    border-radius: 10px;
    background: #fff !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    min-height: 150px !important;
    position: relative !important;
}
.dropzone .dz-message {
    pointer-events: none !important;
    margin: 2em 0 !important;
    text-align: center !important;
}
.dropzone:hover {
    border-color: #007bff !important;
    background-color: #f8f9fa !important;
}
</style>

<script>
$(document).ready(function() {

    // --- Disable Dropzone auto-discovery ---
    Dropzone.autoDiscover = false;

    // Destroy any previous Dropzone instance
    if (Dropzone.instances.length > 0) {
        Dropzone.instances.forEach(instance => instance.destroy());
    }

    // --- Initialize Dropzone ---
    const dropzone = new Dropzone("#image", {
        url: "{{ route('temp-images.create') }}",
        method: "POST",
        maxFiles: 1,
        paramName: 'image',
        addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/png,image/gif,image/jpg",
        maxFilesize: 10, // MB
        timeout: 30000,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dictDefaultMessage: "Drop files here or click to upload",

        init: function() {
            this.on("addedfile", function(file) {
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });

            this.on("success", function(file, response) {
                if (response.status && response.image_id) {
                    $("#image_id").val(response.image_id);
                } else {
                    alert("Upload failed. Try again.");
                    this.removeFile(file);
                }
            });

            this.on("error", function(file, errorMessage) {
                console.error("Upload Error:", errorMessage);
                alert("Image upload failed. Please try again.");
                this.removeFile(file);
            });

            this.on("removedfile", function(file) {
                $("#image_id").val('');
            });
        }
    });

    // --- Generate Slug Automatically ---
    $("#name").on("input", function() {
        let nameValue = $(this).val().trim();

        if (nameValue.length > 0) {
            clearTimeout(window.slugTimeout);
            window.slugTimeout = setTimeout(function() {
                $.ajax({
                    url: '{{ route("getSlug") }}',
                    type: 'GET',
                    data: { title: nameValue },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === true) {
                            $("#slug").val(response.slug);
                        }
                    }
                });
            }, 300);
        } else {
            $("#slug").val('');
        }
    });

    // --- Submit Category Form ---
    $("#categoryForm").submit(function(e) {
        e.preventDefault();

        let form = $(this);
        let submitBtn = form.find("button[type=submit]");
        submitBtn.prop("disabled", true).html("Creating...");

        $(".form-control").removeClass("is-invalid");
        $(".invalid-feedback").html("");

        $.ajax({
            url: form.attr("action"),
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function(response) {
                submitBtn.prop("disabled", false).html("Create");

                if (response.status === true) {
                    alert("Category created successfully!");
                    window.location.href = "{{ route('categories.index') }}";
                } else if (response.errors) {
                    if (response.errors.name) {
                        $("#name").addClass("is-invalid").siblings("p").html(response.errors.name[0]);
                    }
                    if (response.errors.slug) {
                        $("#slug").addClass("is-invalid").siblings("p").html(response.errors.slug[0]);
                    }
                }
            },
            error: function(xhr) {
                console.error("AJAX Error:", xhr.responseText);
                submitBtn.prop("disabled", false).html("Create");
                alert("Something went wrong. Please try again.");
            }
        });
    });
});
</script>
@endsection
