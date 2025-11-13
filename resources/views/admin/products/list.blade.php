@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Products</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('products.create') }}" class="btn btn-primary">New Product</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">

        {{-- Flash messages --}}
        @include('admin.message')

        <div class="card">
            <form action="" method="get">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onclick="window.location.href='{{ route("products.index") }}'" class="btn btn-default btn-sm">Reset</button>
                    </div>

                    <div class="card-tools">
                        <div class="input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword') }}" type="text" name="keyword" class="form-control float-right" placeholder="Search">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card-body table-responsive p-0">								
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th width="80"></th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>SKU</th>
                            <th width="100">Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($products->isNotEmpty())
                            @foreach($products as $product)
                                @php
                                    $productImage = $product->product_images->first();
                                @endphp
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if(!empty($productImage->image))
                                            <img src="{{ asset('uploads/product/small/'.$productImage->image) }}" class="img-thumbnail" width="50">
                                        @else
                                            <img src="{{ asset('uploads/img/public/default-150x150.png') }}" class="img-thumbnail" width="50">
                                        @endif
                                    </td>
                                    <td><a href="#">{{ $product->title }}</a></td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->qty }} left in Stock</td>
                                    <td>{{ $product->sku }}</td>											
                                    <td>
                                        @if($product->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" onclick="deleteProduct({{ $product->id }})" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else 
                            <tr>
                                <td colspan="8" class="text-center">No Records Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>										
            </div>

            <div class="card-footer clearfix">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
	function deleteProduct(id) {
		if (confirm("Are you sure you want to delete this product?")) {
			var url = '{{ route("products.delete", ":id") }}';
			url = url.replace(':id', id);

			$.ajax({
				url: url,
				type: 'DELETE',
				data: {
					_token: '{{ csrf_token() }}'
				},
				dataType: 'json',
				success: function(response) {
					if (response.status === true) {
						alert(response.message);
						window.location.reload();
					} else {
						alert("Error deleting product");
					}
				},
				error: function() {
					alert("Something went wrong!");
				}
			});
		}
	}
</script>
@endsection
