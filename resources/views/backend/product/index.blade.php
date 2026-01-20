@extends('backend.layouts.master')

@section('main-content')
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
            @include('backend.layouts.notification')
         </div>
     </div>
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">Product Lists</h6>
      <a href="{{route('product.create')}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="bottom" title="Add User"><i class="fas fa-plus"></i> Add Product</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($products)>0)
        <table class="table table-bordered" id="product-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Title</th>
              <th>Category</th>
              <th>Is Featured</th>
              <th>Price</th>
              <th>Discount</th>
              <th>Size</th>
              <th>Condition</th>
              <th>Brand</th>
              <th>Stock</th>
              <th>Photo</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>S.N.</th>
              <th>Title</th>
              <th>Category</th>
              <th>Is Featured</th>
              <th>Price</th>
              <th>Discount</th>
              <th>Size</th>
              <th>Condition</th>
              <th>Brand</th>
              <th>Stock</th>
              <th>Photo</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </tfoot>
<tbody>
@foreach($products as $product)
<tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->title }}</td>
    <td>
        {{ $product->cat_info['title'] ?? '' }}
        @if($product->child_cat_id)
            @php
                $subCat = \App\Models\Category::find($product->child_cat_id);
            @endphp
            @if($subCat)
                <sub>{{ $subCat->title }}</sub>
            @endif
        @endif
    </td>
    <td>{{ $product->is_featured == 1 ? 'Yes' : 'No' }}</td>
    <td>Rs. {{ $product->price }} /-</td>
    <td>{{ $product->discount ?? 0 }}% OFF</td>
    <td>{{ $product->size }}</td>
    <td>{{ ucfirst($product->condition) }}</td>
    <td>
        @if($product->brand_id)
            @php
                $brand = \App\Models\Brand::find($product->brand_id);
            @endphp
            {{ $brand ? $brand->title : '' }}
        @endif
    </td>
    <td>
        @if($product->stock > 0)
            <span class="badge badge-primary">{{ $product->stock }}</span>
        @else
            <span class="badge badge-danger">{{ $product->stock }}</span>
        @endif
    </td>

<td>
    @php
        // Correct URL for Hostinger shared hosting
        $imagePath = ($product->photo && file_exists(public_path($product->photo)))
                     ? asset('public/' . $product->photo)
                     : asset('public/default.png'); // make sure default.png is also in public/
    @endphp
    <img src="{{ $imagePath }}" 
         class="img-fluid banner-img" 
         alt="{{ $product->title }}"  style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
</td>

    <td>
        <span class="badge {{ $product->status == 'active' ? 'badge-success' : 'badge-warning' }}">
            {{ ucfirst($product->status) }}
        </span>
    </td>
    <td>
        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary btn-sm" style="height:30px; width:30px;border-radius:50%">
            <i class="fas fa-edit"></i>
        </a>
        <form method="POST" action="{{ route('product.destroy', $product->id) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" style="height:30px; width:30px;border-radius:50%">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>



        </table>
        <span style="float:right">{{$products->links()}}</span>
        @else
          <h6 class="text-center">No Products found!!! Please create Product</h6>
        @endif
      </div>
    </div>
</div>
@endsection

@push('styles')
  <link href="{{asset('public/backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
          display: none;
      }
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(5);
      }
  </style>
@endpush

@push('scripts')

  <!-- Page level plugins -->
  <script src="{{asset('public/backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('public/backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('public/backend/js/demo/datatables-demo.js')}}"></script>
  <script>

      $('#product-dataTable').DataTable( {
        "scrollX": false
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[10,11,12]
                }
            ]
        } );

        // Sweet alert

        function deleteData(id){

        }
  </script>
  <script>
      $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
          $('.dltBtn').click(function(e){
            var form=$(this).closest('form');
              var dataID=$(this).data('id');
              // alert(dataID);
              e.preventDefault();
              swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this data!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                       form.submit();
                    } else {
                        swal("Your data is safe!");
                    }
                });
          })
      })
  </script>
@endpush
