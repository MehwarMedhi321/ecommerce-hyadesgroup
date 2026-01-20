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
    <h6 class="m-0 font-weight-bold text-primary float-left">Category Lists</h6>
    <a href="{{route('category.create')}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="bottom" title="Add Category">
      <i class="fas fa-plus"></i> Add Category
    </a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      @if(count($categories)>0)
      <table class="table table-bordered" id="category-dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Is Parent</th>
            <th>Photo</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <tfoot>
          <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Is Parent</th>
            <th>Photo</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </tfoot>

        <tbody>
          @foreach($categories as $category)
          <tr>
            <td>{{$category->id}}</td>
            <td>{{$category->title}}</td>
            <td>{{$category->slug}}</td>
            <td>{{(($category->is_parent==1)? 'Yes': 'No')}}</td>

            <td>
              @php
              $imagePath = ($category->photo && file_exists(public_path($category->photo)))
                  ? asset('public/' . $category->photo)
                  : asset('public/default.png');
              @endphp
              <img src="{{ $imagePath }}" class="img-fluid banner-img" alt="{{ $category->title }}"
                style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
            </td>

            <td>
              @if($category->status=='active')
              <span class="badge badge-success">{{$category->status}}</span>
              @else
              <span class="badge badge-warning">{{$category->status}}</span>
              @endif
            </td>

            <td>
              <!-- Edit -->
              <a href="{{route('category.edit',$category->id)}}" class="btn btn-primary btn-sm float-left mr-1"
                style="height:30px; width:30px; border-radius:50%" data-toggle="tooltip" title="Edit"
                data-placement="bottom"><i class="fas fa-edit"></i></a>

              <!-- Add Subcategory (only for parent categories) -->
              @if($category->is_parent == 1)
              <a href="#" class="btn btn-success btn-sm float-left mr-1 add-subcategory-btn"
                data-id="{{ $category->id }}" data-title="{{ $category->title }}"
                style="height:30px; width:30px; border-radius:50%" data-toggle="tooltip" title="Add Subcategory">
                <i class="fas fa-plus"></i>
              </a>
              @endif

              <!-- Delete -->
              <form method="POST" action="{{route('category.destroy',[$category->id])}}" class="float-left">
                @csrf
                @method('delete')
                <button class="btn btn-danger btn-sm dltBtn" data-id={{$category->id}}
                  style="height:30px; width:30px; border-radius:50%" data-toggle="tooltip" data-placement="bottom"
                  title="Delete"><i class="fas fa-trash-alt"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="float-right">
        {{$categories->links()}}
      </div>
      @else
      <h6 class="text-center">No Categories found!!! Please create Category</h6>
      @endif
    </div>
  </div>
</div>

<!-- Add Subcategory Modal -->
<div class="modal fade" id="addSubcategoryModal" tabindex="-1" role="dialog" aria-labelledby="addSubcategoryLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addSubcategoryLabel">Add Subcategory</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="parent_id" id="parent_id">
          <div class="form-group">
            <label>Parent Category</label>
            <input type="text" id="parent_name" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Subcategory Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter subcategory title" required>
          </div>

          <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
              <option value="active" selected>Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link href="{{asset('public/backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
<style>
  div.dataTables_wrapper div.dataTables_paginate {
    display: none;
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
  $('#category-dataTable').DataTable({
    "pageLength": 10,
    "columnDefs": [{
      "orderable": false,
      "targets": [3, 4, 5, 6]
    }]
  });

  // Sweet alert for delete confirmation
  $(document).ready(function () {
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    $('.dltBtn').click(function (e) {
      var form = $(this).closest('form');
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
    });
  });

  // Open Add Subcategory Modal
  $(document).on('click', '.add-subcategory-btn', function () {
    let parentId = $(this).data('id');
    let parentTitle = $(this).data('title');

    $('#parent_id').val(parentId);
    $('#parent_name').val(parentTitle);
    $('#addSubcategoryModal').modal('show');
  });
</script>
@endpush
