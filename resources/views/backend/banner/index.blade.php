@extends('backend.layouts.master')
@section('title','E-SHOP || Banner Page')
@section('main-content')

<style>
    .banner-img {
        max-width: 80px;
        height: auto;
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .banner-img:hover {
        transform: scale(3);
        z-index: 999;
        position: relative;
    }

    div.dataTables_wrapper div.dataTables_paginate {
        display: none;
    }
</style>

<div class="card shadow mb-4">
    <div class="row">
        <div class="col-md-12">
            @include('backend.layouts.notification')
        </div>
    </div>

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary float-left">Banners List</h6>
        <a href="{{ route('banner.create') }}" class="btn btn-primary btn-sm float-right" title="Add Banner">
            <i class="fas fa-plus"></i> Add Banner
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            @if(count($banners) > 0)
            <table class="table table-bordered" id="banner-dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>S.N.</th>
                        <th>Title</th>
                        <th>Slug</th>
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
                        <th>Photo</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach($banners as $banner)
                    <tr>
                        <td>{{ $banner->id }}</td>
                        <td>{{ $banner->title }}</td>
                        <td>{{ $banner->slug }}</td>
<td>
    @php
        // Correct URL for Hostinger shared hosting
        $imagePath = ($banner->photo && file_exists(public_path($banner->photo)))
                     ? asset('public/' . $banner->photo)
                     : asset('public/default.png'); // make sure default.png is also in public/
    @endphp
    <img src="{{ $imagePath }}" 
         class="img-fluid banner-img" 
         alt="{{ $banner->title }}">
</td>


                        <td>
                            <span class="badge {{ $banner->status=='active' ? 'badge-success':'badge-warning' }}">{{ $banner->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('banner.edit', $banner->id) }}" class="btn btn-primary btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('banner.destroy', $banner->id) }}" style="display:inline;">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm dltBtn" data-id="{{ $banner->id }}" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <span style="float:right">{{ $banners->links() }}</span>
            @else
            <h6 class="text-center">No banners found!!! Please create banner</h6>
            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<link href="{{ asset('backend/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
@endpush

@push('scripts')
<script src="{{ asset('backend/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="{{ asset('backend/js/demo/datatables-demo.js') }}"></script>

<script>
    $('#banner-dataTable').DataTable({
        "columnDefs":[ { "orderable": false, "targets": [3,4,5] } ]
    });

    $(document).ready(function(){
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $('.dltBtn').click(function(e){
            e.preventDefault();
            var form = $(this).closest('form');
            swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover this data!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => { if (willDelete) { form.submit(); } else { swal("Your data is safe!"); } });
        });
    });
</script>
@endpush
