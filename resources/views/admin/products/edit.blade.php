@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <form action="{{ route('products.update', $product->id) }}" method="POST" name="productForm" id="editProductForm">
        @csrf
        @method('PUT')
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
                                    <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="{{ old('title', $product->title) }}">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="slug">Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ old('slug', $product->slug) }}">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="short_description">Short Description</label>
                                    <textarea name="short_description" id="short_description" class="summernote">{{ old('short_description', $product->short_description) }}</textarea>
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="summernote">{{ old('description', $product->description) }}</textarea>
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="shipping_returns">Shipping and Returns</label>
                                    <textarea name="shipping_returns" id="shipping_returns" class="summernote">{{ old('shipping_returns', $product->shipping_returns) }}</textarea>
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

                    <div class="row mt-3" id="product-gallery">
                    @if(!empty($product->product_images) && is_iterable($product->product_images))
    @foreach($product->product_images as $img)
        <div class="col-md-3 mb-3" id="image-row-{{ $img->id }}">
            <div class="card shadow-sm">
                <input type="hidden" name="image_array[]" value="{{ $img->id }}">
                <img src="{{ asset('uploads/product/small/'.$img->image) }}" class="card-img-top" alt="Product Image">
                <div class="card-body text-center">
                    <button type="button" onclick="deleteImage({{ $img->id }})" class="btn btn-danger btn-sm">Delete</button>
                </div>
            </div>
        </div>
    @endforeach
@endif

                    </div>

                    {{-- Pricing --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Pricing</h2>								
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price">Price</label>
                                    <input type="number" name="price" id="price" class="form-control" placeholder="Price" value="{{ old('price', $product->price) }}">
                                    <p class="error text-danger small"></p>	
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="compare_price">Compare at Price</label>
                                    <input type="number" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price" value="{{ old('compare_price', $product->compare_price) }}">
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
                                    <input type="text" name="sku" id="sku" class="form-control" placeholder="SKU" value="{{ old('sku', $product->sku) }}">
                                    <p class="error text-danger small"></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="barcode">Barcode</label>
                                    <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode" value="{{ old('barcode', $product->barcode) }}">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="track_qty" value="no">
                                        <input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="yes" {{ $product->track_qty === 'Yes' ? 'checked' : '' }}>
                                        <label for="track_qty" class="custom-control-label">Track Quantity</label>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="qty">Quantity</label>
                                    <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Quantity" value="{{ old('qty', $product->qty) }}">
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
                            <select multiple class="related-products w-100" name="related_products[]" id="related_products">
                                @if(!empty($product->related_products) && is_iterable($product->related_products))
                                    @foreach($product->related_products as $rel)
                                        <option value="{{ $rel->id }}" selected>{{ $rel->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <p class="error text-danger small"></p>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product Status</h2>
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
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
                                    @if(!empty($categories) && is_iterable($categories))
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="error text-danger small"></p>
                            </div>
                            <div class="mb-3">
                                <label for="sub_category">Sub Category</label>
                                <select name="sub_category" id="sub_category" class="form-control">
                                    <option value="">Select a Sub Category</option>
                                    @if(!empty($subCategories) && is_iterable($subCategories))
                                        @foreach($subCategories as $sub)
                                            <option value="{{ $sub->id }}" {{ $product->sub_category_id == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                        @endforeach
                                    @endif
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
                                @if(!empty($brands) && is_iterable($brands))
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                @endif
                            </select>  
                        </div>
                    </div>

                    {{-- Featured --}}
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Featured Product</h2>
                            <select name="is_featured" id="is_featured" class="form-control">
                                <option value="no" {{ $product->is_featured == 'no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ $product->is_featured == 'yes' ? 'selected' : '' }}>Yes</option>  
                            </select>
                        </div>
                    </div>                                 
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </div>
    </form>   
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function(){

    // Related products select2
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

    // Slug generation
    $("#title").on('change', function(){
        $.get('{{ route("getSlug") }}', { title: $(this).val() }, function(response){
            if(response.status){
                $("#slug").val(response.slug);
            }
        }, 'json');
    });

    // Subcategory loading
    $("#category").change(function(){
        let category_id = $(this).val();
        if(category_id){
            $.get('{{ route("product-subcategories.index") }}', { category_id }, function(response){
                $("#sub_category").html('<option value="">Select a Sub Category</option>');
                if(response.subCategories?.length){
                    $.each(response.subCategories, function(_, item){
                        $("#sub_category").append(`<option value="${item.id}">${item.name}</option>`);
                    });
                }
            }, 'json');
        } else {
            $("#sub_category").html('<option value="">Select a Sub Category</option>');
        }
    });

    // Image upload
    $("#image").click(function(){
        let fileInput = $('<input type="file" accept="image/*">');
        fileInput.click();

        fileInput.on('change', function(e){
            let file = e.target.files[0];
            if(!file) return;

            let formData = new FormData();
            formData.append('image', file);

            $.ajax({
                url: "{{ route('temp-images.create') }}",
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

   window.deleteImage = function(id) {
    if (!confirm('Are you sure you want to delete this image?')) return;

    $.ajax({
        url: "{{ route('admin.product.image.delete', ':id') }}".replace(':id', id),
        type: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                $("#image-row-" + id).remove();
            } else {
                alert(response.message || 'Failed to delete image');
            }
        },
        error: function() {
            alert('Something went wrong. Try again.');
        }
    });
};

    // Submit form
    $("#editProductForm").submit(function(e){
        e.preventDefault();

        let form = $(this);
        $("button[type=submit]").prop('disabled', true).html('Updating...');

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: form.serialize(),
            dataType: 'json',
            success: function(response){
                $("button[type=submit]").prop('disabled', false).html('Update');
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
                $("button[type=submit]").prop('disabled', false).html('Update');
                alert("Something went wrong. Please try again.");
                console.error(xhr.responseText);
            }
        });
    });

});
</script>
@endsection
