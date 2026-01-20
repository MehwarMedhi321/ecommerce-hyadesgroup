@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Add Coupon</h5>
    <div class="card-body">
        <form method="post" action="{{ route('coupon.store') }}">
            @csrf
            
            <div class="form-group">
                <label for="code">Coupon Code <span class="text-danger">*</span></label>
                <input id="code" type="text" name="code" placeholder="Enter coupon code" 
                       value="{{ old('code') }}" class="form-control">
                @error('code')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="type">Type <span class="text-danger">*</span></label>
                <select name="type" id="type" class="form-control">
                    <option value="">--Select Type--</option>
                    <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Fixed</option>
                    <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Percent</option>
                </select>
                @error('type')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="value">Value <span class="text-danger">*</span></label>
                <input id="value" type="number" step="0.01" name="value" placeholder="Enter value" 
                       value="{{ old('value') }}" class="form-control">
                @error('value')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- ✅ Category Selection -->
            <div class="form-group">
                <label for="cat_name">Category <span class="text-danger">*</span></label>
                <select name="cat_name" id="cat_name" class="form-control">
                    <option value="All Categories" {{ old('cat_name') == 'All Categories' ? 'selected' : '' }}>
                        All Categories
                    </option>

                    @if(!empty($categories) && $categories->count())
                        @foreach($categories->unique('title') as $cat)
                            <option value="{{ $cat->title }}" {{ old('cat_name') == $cat->title ? 'selected' : '' }}>
                                {{ $cat->title }}
                            </option>
                        @endforeach
                    @else
                        <option disabled>No categories found</option>
                    @endif
                </select>
                @error('cat_name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-control">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <button type="reset" class="btn btn-warning">Reset</button>
                <button class="btn btn-success" type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>

@endsection
