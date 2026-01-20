@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Edit Coupon</h5>
    <div class="card-body">
        <form method="POST" action="{{ route('coupon.update', $coupon->id) }}">
            @csrf 
            @method('PATCH')

            <!-- Coupon Code -->
            <div class="form-group">
                <label for="code">Coupon Code <span class="text-danger">*</span></label>
                <input id="code" type="text" name="code" placeholder="Enter coupon code" 
                       value="{{ old('code', $coupon->code) }}" class="form-control">
                @error('code')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Type -->
            <div class="form-group">
                <label for="type">Type <span class="text-danger">*</span></label>
                <select name="type" id="type" class="form-control">
                    <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                    <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Percent</option>
                </select>
                @error('type')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Value -->
            <div class="form-group">
                <label for="value">Value <span class="text-danger">*</span></label>
                <input id="value" type="number" step="0.01" name="value" placeholder="Enter value" 
                       value="{{ old('value', $coupon->value) }}" class="form-control">
                @error('value')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category Selection -->
            <div class="form-group">
                <label for="cat_name">Category <span class="text-danger">*</span></label>
                <select name="cat_name" id="cat_name" class="form-control">
                    <option value="All Categories" 
                        {{ strtolower(old('cat_name', $coupon->cat_name)) == 'all categories' ? 'selected' : '' }}>
                        All Categories
                    </option>

                    @php
                        $categories = \App\Models\Category::select('title')->distinct()->get();
                    @endphp

                    @if($categories->count())
                        @foreach($categories->unique('title') as $cat)
                            <option value="{{ $cat->title }}" 
                                {{ old('cat_name', $coupon->cat_name) == $cat->title ? 'selected' : '' }}>
                                {{ ucfirst($cat->title) }}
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

            <!-- Status -->
            <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-control">
                    <option value="active" {{ old('status', $coupon->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $coupon->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <div class="form-group mb-3">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('coupon.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('public/backend/summernote/summernote.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('public/vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
<script src="{{ asset('public/backend/summernote/summernote.min.js') }}"></script>
<script>
  $('#lfm').filemanager('image');
  $(document).ready(function() {
    $('#description').summernote({
      placeholder: "Write short description.....",
      tabsize: 2,
      height: 150
    });
  });
</script>
@endpush
