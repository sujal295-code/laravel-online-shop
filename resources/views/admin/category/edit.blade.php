@extends('admin.layouts.app')

@section('content')
<!-- Content Header -->
<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        <form action="{{ route('categories.update', $category->id) }}" method="POST" id="categoryForm" name="categoryForm">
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
                                       placeholder="Name" value="{{ $category->name }}">   
                                <p class="invalid-feedback"></p>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" 
                                       placeholder="Slug" value="{{ $category->slug }}">   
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

                                @if($category->image)
                                    <div class="mt-3">
                                        <img src="{{ asset('uploads/category/'.$category->image) }}" 
                                             width="150" height="150" class="img-thumbnail" id="existingImage">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Blocked</option>
                                </select>
                            </div>
                        </div>  

                        <!-- Show on Home -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="showHome">Show on Home</label>
                                <select name="showHome" id="showHome" class="form-control">
                                    <option value="1" {{ $category->showHome == 1 ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ $category->showHome == 0 ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>  
                    </div>
                </div>                          
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<style>
.dropzone {
    border: 2px dashed #0087F7 !important;
    border-radius: 10px;
    background: white !important;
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
    Dropzone.autoDiscover = false;

    if (Dropzone.instances.length > 0) {
        Dropzone.instances.forEach(instance => instance.destroy());
    }

    const dropzone = new Dropzone("#image", {
        url: "{{ route('temp-images.create') }}",
        method: "POST",
        maxFiles: 1,
        paramName: 'image',
        addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/png,image/gif,image/jpg",
        maxFilesize: 10,
        timeout: 30000,
        clickable: true,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function() {
            this.on('addedfile', function(file) {
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
                $('#existingImage').hide(); // Hide old image when new one added
            });

            this.on('success', function(file, response) {
                if (response.status && response.image_id) {
                    $("#image_id").val(response.image_id);
                } else {
                    alert('Upload failed.');
                    this.removeFile(file);
                }
            });

            this.on('removedfile', function() {
                $("#image_id").val('');
                $('#existingImage').show(); // Show old image back if new removed
            });
        }
    });

    /* ---------- SLUG AUTO GENERATION ---------- */
    $("#name").on('input', function() {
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
                        if (response.status) {
                            $("#slug").val(response.slug);
                        }
                    }
                });
            }, 300);
        } else {
            $("#slug").val('');
        }
    });

    /* ---------- FORM SUBMIT ---------- */
    $("#categoryForm").submit(function(event) {
        event.preventDefault();
        
        var element = $(this);
        var submitBtn = $("button[type=submit]");
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').html('');
        
        submitBtn.prop('disabled', true).html('Updating...');

        $.ajax({
            url: '{{ route("categories.update", $category->id) }}',
            type: 'POST',
            data: element.serializeArray(),
            dataType: 'json',
            success: function(response) {
                submitBtn.prop('disabled', false).html('Update');

                if (response.status === true) {
                    alert('Category updated successfully!');
                    window.location.href = "{{ route('categories.index') }}";
                } else {
                    var errors = response.errors;
                    if (errors?.name) {
                        $("#name").addClass('is-invalid').siblings('p').html(errors.name[0]);
                    }
                    if (errors?.slug) {
                        $("#slug").addClass('is-invalid').siblings('p').html(errors.slug[0]);
                    }
                }
            },
            error: function(jqXHR) {
                console.error("AJAX Error:", jqXHR.responseText);
                submitBtn.prop('disabled', false).html('Update');
                alert('Something went wrong. Please try again.');
            }
        });
    });
});
</script>
@endsection
