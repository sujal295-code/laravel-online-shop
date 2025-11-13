@extends('admin.layouts.app')

@section('content')
<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit SubCategory</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('sub-categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('sub-categories.update', $subCategory->id) }}" method="POST" id="subcategoryForm">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-body">                             
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-12">
                            <label for="category_id">Select Category</label>
                            <select name="category_id" id="category_id" class="form-control">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $cat->id == $subCategory->category_id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Name -->
                        <div class="col-md-6  mt-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $subCategory->name }}">
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6 mt-3">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ $subCategory->slug }}">
                        </div>

                          <!-- Dropzone Upload -->
                           <div class="col-md-6">
                            <div class="mb-3">
                                <input type="hidden" id="image_id" name="image_id" value="">
                                <label for="image">Image</label>
                                <div id="image" class="dropzone dz-clickable">
                                    <div class="dz-message needsclick">    
                                        Drop files here or click to upload.<br><br>                                            
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mt-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ $subCategory->status ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$subCategory->status ? 'selected' : '' }}>Blocked</option>
                            </select>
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

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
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
    background: #fff !important;
    cursor: pointer !important;
    min-height: 150px !important;
}
</style>

<script>
$(document).ready(function() {
    Dropzone.autoDiscover = false;

    if (Dropzone.instances.length > 0) {
        Dropzone.instances.forEach(instance => instance.destroy());
    }

    // Dropzone for image upload
    const dropzone = new Dropzone("#image", {
        url: "{{ route('temp-images.create') }}",
        method: "POST",
        maxFiles: 1,
        paramName: 'image',
        addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/png,image/jpg",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},

        success(file, response) {
            $("#image_id").val(response.image_id);
        }
    });

    // Slug Auto Generation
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
                        if (response.status) {
                            $("#slug").val(response.slug);
                        }
                    }
                });
            }, 300);
        }
    });

    // Submit form with AJAX
    $("#subcategoryForm").submit(function(e) {
        e.preventDefault();
        let form = $(this);
        let btn = form.find("button[type=submit]");
        btn.prop("disabled", true).html("Updating...");
        
        $.ajax({
            url: form.attr("action"),
            type: form.attr("method"),
            data: form.serialize(),
            dataType: "json",
            success: function(res) {
                btn.prop("disabled", false).html("Update");
                if (res.status) {
                    alert(res.message);
                    window.location.href = "{{ route('sub-categories.index') }}";
                }
            },
            error: function() {
                btn.prop("disabled", false).html("Update");
                alert("Error updating subcategory.");
            }
        });
    });
});
</script>
@endsection
