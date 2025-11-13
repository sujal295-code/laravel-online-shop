@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-6 pt-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <!-- Categories -->
                <div class="sub-title">
                    <h2>Categories</h2>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="accordion accordion-flush" id="accordionCategories">
                            @if($categories->isNotEmpty())
                                @foreach($categories as $key => $category)
                                    <div class="accordion-item">
                                        @if($category->sub_category->isNotEmpty())
                                            <h2 class="accordion-header" id="heading-{{ $key }}">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $key }}" aria-expanded="false" aria-controls="collapse-{{ $key }}">
                                                    {{ $category->name }}
                                                </button>
                                            </h2>
                                            <div id="collapse-{{ $key }}" class="accordion-collapse collapse {{ ($categorySelected == $category->slug) ? 'show' : '' }}" aria-labelledby="heading-{{ $key }}" data-bs-parent="#accordionCategories">
                                                <div class="accordion-body">
                                                    <div class="navbar-nav flex-column">
                                                        @foreach($category->sub_category as $subCategory)
                                                            <a href="{{ route('front.shop', ['category' => $category->slug, 'sub_category' => $subCategory->slug]) }}"
                                                               class="nav-item nav-link {{ (request('sub_category') == $subCategory->slug) ? 'text-primary' : '' }}">
                                                                {{ $subCategory->name }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <a href="{{ route('front.shop', $category->slug) }}" class="nav-item nav-link {{ ($categorySelected == $category->slug) ? 'text-primary' : '' }}">
                                                {{ $category->name }}
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Brands -->
                <div class="sub-title mt-5">
                    <h2>Brands</h2>
                </div>
                <div class="card mb-4">
                    <div class="card-body">
                        @if($brands->isNotEmpty())
                            @php $brandsArray = $brandsArray ?? []; @endphp
                            @foreach($brands as $brand)
                                <div class="form-check mb-2">
                                    <input {{ in_array($brand->id, $brandsArray) ? 'checked' : '' }} class="form-check-input brand-label" type="checkbox" value="{{ $brand->id }}" id="brand-{{ $brand->id }}">
                                    <label class="form-check-label" for="brand-{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </label>
                                </div>
                            @endforeach
                        @else
                            <p>No brands available</p>
                        @endif
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="sub-title mt-5">
                    <h2>Price</h2>
                </div>
                <div class="card">
                    <div class="card-body">
                        <input type="text" class="js-range-slider" name="price_range" value="" />
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-md-9">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-end mb-4">
                            <div class="ml-2">
                                <select name="sort" id="sort" class="form-control sort">
                                    <option value="latest" {{ ($sort == 'latest') ? 'selected' : '' }}>Latest</option>
                                    <option value="price_asc" {{ ($sort == 'price_asc') ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_desc" {{ ($sort == 'price_desc') ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    @if ($products->isNotEmpty())
                        @foreach($products as $product)
                            @php $productImage = $product->product_images->first(); @endphp
                            <div class="col-md-4 mb-4">
                                <div class="card product-card">
                                    <div class="product-image position-relative">
                                        <a href="{{ route('front.product', $product->slug) }}" class="product-img">
                                            @if(!empty($productImage->image) && file_exists(public_path('uploads/product/small/'.$productImage->image)))
                                                <img class="card-img-top" src="{{ asset('uploads/product/small/'.$productImage->image) }}" alt="{{ $product->title }}">
                                            @else
                                                <img class="card-img-top" src="{{ asset('uploads/img/public/default-150x150.png') }}" alt="No Image">
                                            @endif
                                        </a>

                                        <a onclick="addToWishlist({{ $product->id }})" class="whishlist" href="javascript:void(0);"><i class="far fa-heart"></i></a> 
                                        
                                        <div class="product-action">
                                            @if($product->track_qty == 'Yes')
                                                @if($product->qty > 0)
                                                    <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                                        <i class="fa fa-shopping-cart"></i> Add To Cart
                                                    </a>
                                                @else
                                                    <a class="btn btn-dark disabled" href="javascript:void(0);">Out of Stock</a>
                                                @endif
                                            @else
                                                <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                                    <i class="fa fa-shopping-cart"></i> Add To Cart
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body text-center mt-3">
                                        <a class="h6 link" href="{{ route('front.product', $product->slug) }}">{{ $product->title }}</a>
                                        <div class="price mt-2">
                                            <span class="h5"><strong>${{ $product->price }}</strong></span>
                                            @if(!empty($product->compare_price))
                                                <span class="h6 text-muted"><del>${{ $product->compare_price }}</del></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center">
                            <p>No products available</p>
                        </div>
                    @endif

                    <div class="col-md-12 pt-5">
                        {{ $products->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ion-rangeslider/css/ion.rangeSlider.min.css" />
<script src="https://cdn.jsdelivr.net/npm/ion-rangeslider/js/ion.rangeSlider.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Range Slider
    var rangeSlider = $(".js-range-slider").ionRangeSlider({
        type: "double",
        min: 0,
        max: 1000,
        from: {{ $priceMin ?? 0 }},
        to: {{ $priceMax ?? 1000 }},
        step: 10,
        skin: "round",
        prefix: "$",
        onFinish: function() { apply_filters(); }
    });
    var slider = $(".js-range-slider").data("ionRangeSlider");

    // Brand filter
    $(".brand-label").on('change', function() { apply_filters(); });

    // Sort filter
    $(".sort").on('change', function() { apply_filters(); });

    // Apply filters dynamically
    function apply_filters() {
        var brands = [];
        $(".brand-label:checked").each(function() { brands.push($(this).val()); });

        var url = '{{ url()->current() }}?';
        var params = [];
        if (brands.length > 0) { params.push('brand=' + brands.join(',')); }
        params.push('price_min=' + slider.result.from);
        params.push('price_max=' + slider.result.to);
        params.push('sort=' + $("#sort").val());

        window.location.href = url + params.join('&');
    }
});

// Add to Cart
function addToCart(productId) {
    $.ajax({
        url: "{{ route('front.addToCart') }}",
        type: "POST",
        data: { _token: "{{ csrf_token() }}", product_id: productId, qty: 1 },
        dataType: "json",
        success: function(response) { alert(response.message); if(response.status){ $("#cart-count").text(response.cart_count); } },
        error: function() { alert("Error adding product to cart"); }
    });
}

// Add to Wishlist
function addToWishlist(productId) {
    $.ajax({
        url: "{{ route('front.addToWishlist') }}",
        type: "POST",
        data: { _token: "{{ csrf_token() }}", product_id: productId },
        dataType: "json",
        success: function(response) { alert(response.message); },
        error: function() { alert("Error adding product to wishlist"); }
    });
}
</script>
@endsection
