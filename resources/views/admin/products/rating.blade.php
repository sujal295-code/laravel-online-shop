@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Ratings</h1>
            </div>
            <div class="col-sm-6 text-right">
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
                        <button type="button" onclick="window.location.href='{{ route("products.productRatings") }}'" class="btn btn-default btn-sm">Reset</button>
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
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Rated By</th>
                            <th width="100">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($ratings->isNotEmpty())
                            @foreach($ratings as $rating)
                                <tr>
                                    <td>{{ $rating->id }}</td>
                                    <td>{{ $rating->product->title ?? 'N/A' }}</td>
                                    <td>{{ $rating->rating }}</td>
                                    <td>{{ $rating->comment }}</td>
                                    <td>{{ $rating->username }}</td>											
                                    <td>
                                        @if($rating->status == 1)
                                          <a href="javascript:void(0);" onclick="changeStatus(0, '{{ $rating->id }}');">
                                            <span class="badge bg-success">Active</span>
                                          </a>
                                        @else
                                           <a href="javascript:void(0);" onclick="changeStatus(1, '{{ $rating->id }}');">
                                            <span class="badge bg-danger">Inactive</span>
                                           </a> 
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else 
                            <tr>
                                <td colspan="6" class="text-center">Records Not Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>										
            </div>

            <div class="card-footer clearfix">
                {{ $ratings->links() }}
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
	function changeStatus(status, id) {
		if (confirm("Are you sure you want to change the status?")) {
			$.ajax({
				url: '{{ route("products.changeRatingStatus") }}',
				type: 'GET',
				data: { status: status, id: id },
				dataType: 'json',
				success: function(response) {
					if (response.status === true) {
						alert(response.message);
						window.location.href = "{{ route('products.productRatings') }}";
					} else {
						alert("Something went wrong!");
					}
				},
				error: function() {
					alert("Server error occurred!");
				}
			});
		}
	}
</script>
@endsection
