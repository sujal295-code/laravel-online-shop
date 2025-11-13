<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Online Shop</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('front-assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('front-assets/css/bootstrap.min.css') }}">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ion-rangeslider@2.3.1/css/ion.rangeSlider.min.css"/> -->
  


</head>
<body>

<!-- Header -->
<header class="bg-dark">
    <div class="container">
        <nav class="navbar navbar-expand-xl">
            <a class="navbar-brand text-white" href="{{ route('front.home') }}">Online Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @if(getCategories()->isNotEmpty())
                        @foreach(getCategories() as $category)
                            <li class="nav-item dropdown">
                                <button class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown">{{ $category->name }}</button>
                                @if($category->sub_category->isNotEmpty())
                                    <ul class="dropdown-menu dropdown-menu-dark">
                                        @foreach($category->sub_category as $subcategory)
                                            <li><a class="dropdown-item" href="{{ route('front.shop', [$category->slug, $subcategory->slug]) }}">{{ $subcategory->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    @endif
                </ul>
                <div class="d-flex align-items-center">
                    <a href="{{ route('front.cart') }}" class="text-white me-3"><i class="fas fa-shopping-cart"></i></a>
                   @if(Auth::check())
                       <a href="{{ route('account.profile') }}" class="text-white">My Account</a>
                   @else
                       <a href="{{ route('account.login') }}" class="text-white">Login /</a>
                       <a href="{{ route('account.register') }}" class="text-white"> Register</a>
                   @endif

                </div>
            </div>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- Wishlist Modal -->
<div class="modal fade" id="WishlistModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Success</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="WishlistModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- JS -->
<script src="{{ asset('front-assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('front-assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function addToCart(id) {
    $.ajax({
        url: '{{ route("front.addToCart") }}',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if(response.status) {
                window.location.href = "{{ route('front.cart') }}";
            } else {
                alert(response.message);
            }
        }
    });
}

function addToWishlist(id) {
    $.ajax({
        url: '{{ route("front.addToWishlist") }}',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if(response.status) {
                $('#WishlistModalBody').html(response.message);
                $('#WishlistModal').modal('show');
            } else {
                window.location.href = "{{ route('account.login') }}";
            }
        }
    });
}
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/ion-rangeslider@2.3.1/js/ion.rangeSlider.min.js"></script> -->

@yield('customJs')
</body>
</html>






