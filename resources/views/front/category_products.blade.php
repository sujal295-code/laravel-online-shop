@extends('front.layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="section-title mb-4">
            <h2>{{ $category->name }}</h2>
        </div>

        @if($products->isNotEmpty())
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0">
                            <a href="{{ route('front.product', $product->slug) }}" class="text-decoration-none text-dark">

                                @php
                                    // Get the first product image
                                    $productImage = $product->product_images->first();

                                    // If image exists in uploads folder
                                    if ($productImage && !empty($productImage->image)) {
                                        $imageFile = public_path('uploads/product/small/'.$productImage->image);
                                        if (file_exists($imageFile)) {
                                            $imageUrl = asset('uploads/product/small/'.$productImage->image);
                                        } else {
                                            $imageUrl = asset('uploads/img/public/default-150x150.png');
                                        }
                                    } else {
                                        $imageUrl = asset('uploads/img/public/default-150x150.png');
                                    }
                                @endphp

                                <img src="{{ $imageUrl }}" class="card-img-top" alt="{{ $product->title }}">

                                <div class="card-body">
                                    <h6 class="card-title">{{ $product->title }}</h6>
                                    <p class="card-text text-muted mb-0">₹{{ number_format($product->price, 2) }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center mt-4">No products found in this category.</p>
        @endif
    </div>
</section>
@endsection
