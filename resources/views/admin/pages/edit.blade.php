@extends('admin.layouts.app')

@section('content')
@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit page</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('pages.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="{{ route('pages.store') }}" method="POST" id="page name="page>
            @csrf
            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input value="{{ $page->name }}" type="text" name="name" id="name" class="form-control" placeholder="Name">	
                                <p class="invalid-feedback"></p>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input value="{{ $page->slug }}" type="text" name="slug" id="slug" class="form-control" placeholder="Slug">	
                                <p class="invalid-feedback"></p> 
                            </div>
                        </div>	

                         <div class="col-md-12">
                            <div class="mb-3">
                                <label for="content">Content</label>
                                <textarea name="content" id="content" class="summernote" cols="30" rows="10">{{!! $page->content !!}}</textarea>
                            </div>								
                        </div>
                        
                    </div>
                </div>							
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('pages.index' )}}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection


@section('customJs')
<script>
/* ---------- FORM SUBMIT ---------- */
$("#page").submit(function(event) {
    event.preventDefault();
    var element = $(this);
    $("button[type=submit]").prop('disabled', true);

    $.ajax({
        url: '{{ route("pages.update",$page->id) }}',
        type: 'PUT',
        data: element.serializeArray(),
        dataType: 'json',
        success: function(response) {
            $("button[type=submit]").prop('disabled', false);

            if (response.status === true) {

                 $("#name").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");

                 $("#slug").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");        

                window.location.href = "{{ route('pages.index') }}";
            } else {
                var errors = response.errors;

                if (errors && errors.name) {
                    $("#name").addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback').html(errors.name);
                } else {
                    $("#name").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");
                }

                if (errors && errors.slug) {
                    $("#slug").addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback').html(errors.slug);
                } else {
                    $("#slug").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");
                }
            }
        },
        error: function(jqXHR, exception) {
            console.log("Something went wrong");
            $("button[type=submit]").prop('disabled', false);
        }
    });
});

/* ---------- SLUG AUTO GENERATION ---------- */
$("#name").change(function() {
    let element = $(this);
    $("button[type=submit]").prop('disabled', true);

    $.ajax({
        url: '{{ route("getSlug") }}',
        type: 'GET',
        data: { title: element.val() },
        dataType: 'json',
        success: function(response) {
            $("button[type=submit]").prop('disabled', false);
            if (response.status === true) {
                $("#slug").val(response.slug);
            }
        }
    });
});

</script>
@endsection


@endsection