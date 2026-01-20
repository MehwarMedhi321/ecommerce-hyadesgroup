@extends('backend.layouts.master')

@section('main-content')
<!-- Coupon Management Table -->
<div class="card shadow mb-4">
    <div class="row">
        <div class="col-md-12">
            @include('backend.layouts.notification')
        </div>
    </div>

    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Coupon List</h6>
        <a href="{{ route('coupon.create') }}" class="btn btn-primary btn-sm" title="Add Coupon">
            <i class="fas fa-plus"></i> Add Coupon
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            @if(count($coupons) > 0)
                <table class="table table-bordered" id="coupon-dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>S.N.</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th style="width: 100px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($coupons as $key => $coupon)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $coupon->code }}</td>
                                <td>{{ ucfirst($coupon->type) }}</td>
                                <td>
                                    @if($coupon->type == 'percent')
                                        {{ $coupon->value }}%
                                    @else
                                        ₹{{ number_format($coupon->value, 2) }}
                                    @endif
                                </td>
                                <td>
                                    @if(empty($coupon->cat_name) || strtolower($coupon->cat_name) == 'all categories')
                                        <span class="badge badge-info">All Categories</span>
                                    @else
                                        {{ ucfirst($coupon->cat_name) }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $coupon->status == 'active' ? 'badge-success' : 'badge-warning' }}">
                                        {{ ucfirst($coupon->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('coupon.edit', $coupon->id) }}" 
                                       class="btn btn-sm btn-primary" 
                                       title="Edit" style="border-radius:50%; height:30px; width:30px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" 
                                          action="{{ route('coupon.destroy', $coupon->id) }}" 
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="btn btn-sm btn-danger btn-delete" 
                                                title="Delete" style="border-radius:50%; height:30px; width:30px;">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="float-right mt-3">
                    {{ $coupons->links() }}
                </div>
            @else
                <h6 class="text-center text-muted mt-4">No Coupons found! Please create one.</h6>
            @endif
        </div>
    </div>
</div>
@endsection


@push('styles')
<link href="{{ asset('public/backend/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
<style>
    div.dataTables_wrapper div.dataTables_paginate {
        display: none;
    }
</style>
@endpush

@push('scripts')
<!-- Page level plugins -->
<script src="{{ asset('public/backend/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/backend/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script>
    $('#coupon-dataTable').DataTable({
        "columnDefs": [
            { "orderable": false, "targets": [6] }
        ]
    });

    // SweetAlert for delete confirmation
    $(document).ready(function(){
        $('.btn-delete').click(function(e){
            e.preventDefault();
            let form = $(this).closest('form');
            swal({
                title: "Are you sure?",
                text: "Once deleted, you cannot recover this coupon!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    form.submit();
                } else {
                    swal("Your coupon is safe!");
                }
            });
        });
    });
</script>
@endpush
