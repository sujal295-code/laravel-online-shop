@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <form action="{{ route('products.store') }}" method="POST" name="productForm" id="createProductForm">
        @csrf
        <div class="container-fluid">
            <div class="row">

                {{-- Left Section --}}
                <div class="col-md-8">

                    {{-- Basic Info --}}
                    <div class="card mb-3">
                        <div class="card-body">								
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" id="title" class="form-control" placeholder="Title">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="slug">Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="short_description">Short Description</label>
                                    <textarea name="short_description" id="short_description" class="summernote"></textarea>
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="summernote"></textarea>
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="shipping_returns">Shipping and Returns</label>
                                    <textarea name="shipping_returns" id="shipping_returns" class="summernote"></textarea>
                                    <p class="error text-danger small"></p>
                                </div>
                            </div>
                        </div>	                                                                      
                    </div>

                    {{-- Media --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Media</h2>								
                            <div id="image" class="upload-box" 
                                 style="cursor:pointer; padding:20px; border:1px dashed #007bff; text-align:center; border-radius:8px;">
                                <i class="fas fa-upload"></i> <br>Click here to upload an image
                            </div>
                        </div>	                                                                      
                    </div>
                    <div class="row mt-3" id="product-gallery"></div>

                    {{-- Pricing --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Pricing</h2>								
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price">Price</label>
                                    <input type="number" name="price" id="price" class="form-control" placeholder="Price">
                                    <p class="error text-danger small"></p>	
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="compare_price">Compare at Price</label>
                                    <input type="number" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price">
                                    <p class="text-muted mt-1 small">
                                        To show a reduced price, set Compare at Price higher than the actual price.
                                    </p>
                                </div>                                            
                            </div>
                        </div>	                                                                      
                    </div>

                    {{-- Inventory --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Inventory</h2>								
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sku">SKU (Stock Keeping Unit)</label>
                                    <input type="text" name="sku" id="sku" class="form-control" placeholder="SKU">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="barcode">Barcode</label>
                                    <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="track_qty" value="no">
                                        <input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="yes" checked>
                                        <label for="track_qty" class="custom-control-label">Track Quantity</label>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="qty">Quantity</label>
                                    <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Quantity">
                                    <p class="error text-danger small"></p>
                                </div>
                            </div>
                        </div>	                                                                      
                    </div>
                </div>

                {{-- Right Section --}}
                <div class="col-md-4">

                    {{-- Related Products --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Related Products</h2>
                            <select multiple class="related-products w-100" name="related_products[]" id="related_products"></select>
                            <p class="error text-danger small"></p>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product Status</h2>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product Category</h2>
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">Select a Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <p class="error text-danger small"></p>
                            </div>
                            <div class="mb-3">
                                <label for="sub_category">Sub Category</label>
                                <select name="sub_category" id="sub_category" class="form-control">
                                    <option value="">Select a Sub Category</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Brand --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product Brand</h2>
                            <select name="brand" id="brand" class="form-control">
                                <option value="">Select a Brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>  
                        </div>
                    </div>

                    {{-- Featured --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Featured Product</h2>
                            <select name="is_featured" id="is_featured" class="form-control">
                                <option value="no">No</option>
                                <option value="yes">Yes</option>  
                            </select>
                        </div>
                    </div>                                 
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </div>
    </form>   
</section>
@endsection


@section('customJs')
<script>
$(document).ready(function(){

    $('.related-products').select2({
        placeholder: 'Search for related products',
        ajax: {
            url: '{{ route("products.getProducts") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return { results: data.tags };
            }
        }
    });

    $("#title").on('change', function(){
        $.get('{{ route("getSlug") }}', { title: $(this).val() }, function(response){
            if(response.status){
                $("#slug").val(response.slug);
            }
        }, 'json');
    });

    $("#category").change(function(){
        let category_id = $(this).val();
        if(category_id){
            $.get('{{ route("product-subcategories.index") }}', { category_id }, function(response){
                $("#sub_category").html('<option value="">Select Sub Category</option>');
                if(response.subCategories?.length){
                    $.each(response.subCategories, function(_, item){
                        $("#sub_category").append(`<option value="${item.id}">${item.name}</option>`);
                    });
                }
            }, 'json');
        } else {
            $("#sub_category").html('<option value="">Select Sub Category</option>');
        }
    });

    $("#image").click(function(){
        let fileInput = $('<input type="file" accept="image/*">');
        fileInput.click();

        fileInput.on('change', function(e){
            let file = e.target.files[0];
            if(!file) return;

            let formData = new FormData();
            formData.append('image', file);

            $.ajax({
    url: "{{ route('temp-images.create') }}", // ✅ using create
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    success: function(response){
        if(response.status){
            let html = `
            <div class="col-md-3 mb-3" id="image-row-${response.image_id}">
                <div class="card shadow-sm">
                    <input type="hidden" name="image_array[]" value="${response.image_id}">
                    <img src="${response.ImagePath}" class="card-img-top" alt="Product Image">
                    <div class="card-body text-center">
                        <button type="button" onclick="deleteImage(${response.image_id})" class="btn btn-danger btn-sm">Delete</button>
                    </div>
                </div>
            </div>`;
            $("#product-gallery").append(html);
        } else {
            alert('Upload failed!');
        }
    },
    error: function(xhr){
        console.error(xhr.responseText);
        alert('Error uploading image.');
    }
});

        });
    });
   
    window.deleteImage = function(id){
        $("#image-row-"+id).remove();
    };

    $("#createProductForm").submit(function(e){
        e.preventDefault();

        let form = $(this);
        $("button[type=submit]").prop('disabled', true).html('Creating...');

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: form.serialize(),
            dataType: 'json',
            success: function(response){
                $("button[type=submit]").prop('disabled', false).html('Create');
                $('.error').html('');

                if(response.status){
                    window.location.href = "{{ route('products.index') }}";
                } else if(response.errors){
                    $.each(response.errors, function(key, value){
                        $(`#${key}`).addClass('is-invalid')
                            .siblings('p.error').html(value[0]);
                    });
                }
            },
            error: function(xhr){
                $("button[type=submit]").prop('disabled', false).html('Create');
                alert("Something went wrong. Please try again.");
                console.error(xhr.responseText);
            }
        });
    });
});
</script>
@endsection
