@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Edit Product</h5>
    <div class="card-body">
      <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf 
        @method('PUT')

        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter title" value="{{ old('title', $product->title) }}" class="form-control">
          @error('title')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="summary" class="col-form-label">Summary <span class="text-danger">*</span></label>
          <textarea class="form-control" id="summary" name="summary">{{ old('summary', $product->summary) }}</textarea>
          @error('summary')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="description" class="col-form-label">Description</label>
          <textarea class="form-control" id="description" name="description">{{ old('description', $product->description) }}</textarea>
          @error('description')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="is_featured">Is Featured</label><br>
          <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}> Yes                        
        </div>

        {{-- Category select: guarded if $categories missing --}}
        <div class="form-group">
          <label for="cat_id">Category <span class="text-danger">*</span></label>
          <select name="cat_id" id="cat_id" class="form-control">
              <option value="">--Select any category--</option>

              @if(!empty($categories) && $categories->count())
                @foreach($categories as $cat_data)
                  <option value="{{ $cat_data->id }}" {{ (int)old('cat_id', $product->cat_id) === $cat_data->id ? 'selected' : '' }}>
                    {{ $cat_data->title }}
                  </option>
                @endforeach
              @else
                <option disabled>No categories found</option>
              @endif

          </select>
          @error('cat_id')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        @php 
          // optional: old subcategory name retrieval (not required)
          //$sub_cat_info = DB::table('categories')->select('title')->where('id',$product->child_cat_id)->get();
        @endphp

        <div class="form-group {{ ($product->child_cat_id ? '' : 'd-none') }}" id="child_cat_div">
          <label for="child_cat_id">Sub Category</label>
          <select name="child_cat_id" id="child_cat_id" class="form-control">
              <option value="">--Select any sub category--</option>
              {{-- options will be filled by ajax --}}
          </select>
          @error('child_cat_id')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="price" class="col-form-label">Price (NRS) <span class="text-danger">*</span></label>
          <input id="price" type="number" name="price" placeholder="Enter price" value="{{ old('price', $product->price) }}" class="form-control">
          @error('price')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="discount" class="col-form-label">Discount (%)</label>
          <input id="discount" type="number" name="discount" min="0" max="100" placeholder="Enter discount" value="{{ old('discount', $product->discount) }}" class="form-control">
          @error('discount')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="size">Size</label>
          <select name="size[]" id="size" class="form-control selectpicker" multiple data-live-search="true">
              {{-- showing static options; selected based on stored CSV sizes --}}
              @php
                $sizesSelected = old('size', $product->size ?? '');
                $sizes = is_array($sizesSelected) ? $sizesSelected : explode(',', $sizesSelected);
              @endphp

              <option value="S"  @if(in_array("S", $sizes)) selected @endif>Small</option>
              <option value="M"  @if(in_array("M", $sizes)) selected @endif>Medium</option>
              <option value="L"  @if(in_array("L", $sizes)) selected @endif>Large</option>
              <option value="XL" @if(in_array("XL", $sizes)) selected @endif>Extra Large</option>
          </select>
        </div>

        <div class="form-group">
          <label for="brand_id">Brand</label>
          <select name="brand_id" class="form-control">
              <option value="">--Select Brand--</option>

             @if(!empty($brands) && $brands->count())
               @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ (int)old('brand_id', $product->brand_id) === $brand->id ? 'selected' : '' }}>
                  {{ $brand->title }}
                </option>
               @endforeach
             @else
               <option disabled>No brands found</option>
             @endif

          </select>
          @error('brand_id')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="condition">Condition</label>
          <select name="condition" class="form-control">
              <option value="">--Select Condition--</option>
              <option value="default" {{ old('condition', $product->condition) == 'default' ? 'selected' : '' }}>Default</option>
              <option value="new" {{ old('condition', $product->condition) == 'new' ? 'selected' : '' }}>New</option>
              <option value="hot" {{ old('condition', $product->condition) == 'hot' ? 'selected' : '' }}>Hot</option>
          </select>
          @error('condition')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="stock">Quantity <span class="text-danger">*</span></label>
          <input id="quantity" type="number" name="stock" min="0" placeholder="Enter quantity" value="{{ old('stock', $product->stock) }}" class="form-control">
          @error('stock')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Photo input: file + preview + show current image path -->
        <div class="form-group">
          <label for="photo" class="col-form-label">Photo</label>
          <input type="file" id="photo" name="photo" class="form-control" accept="image/*" onchange="previewImage(event)">
          @error('photo')
            <span class="text-danger">{{ $message }}</span>
          @enderror

          @if(!empty($product->photo))
            <div style="margin-top:10px;">
              <label>Current Image:</label><br>
              <img src="{{ asset($product->photo) }}" alt="current product" style="max-height:120px;">
            </div>
          @endif

          <div id="holder" style="margin-top:15px;max-height:100px;"></div>
        </div>

        <div class="form-group">
          <label for="status" class="col-form-label">Status <span class="text-danger">*</span></label>
          <select name="status" class="form-control">
            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
          @error('status')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Update</button>
        </div>
      </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush

@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    // if you're using laravel-filemanager
    if (typeof $('#lfm').filemanager === 'function') {
        $('#lfm').filemanager('image');
    }

    $(document).ready(function() {
      $('#summary').summernote({ placeholder: "Write short description.....", tabsize: 2, height: 150 });
      $('#description').summernote({ placeholder: "Write detail Description.....", tabsize: 2, height: 150 });
    });

    function previewImage(event){
        var input = event.target;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e){
                var holder = document.getElementById('holder');
                holder.innerHTML = '<img src="'+e.target.result+'" style="max-height:100px;">';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<script>
  // child category ajax logic (keeps your original behavior)
  var child_cat_id = '{{ $product->child_cat_id ?? '' }}';

  $('#cat_id').change(function(){
      var cat_id = $(this).val();

      if(cat_id){
          $.ajax({
              url: "/admin/category/"+cat_id+"/child",
              type: "POST",
              data: {
                  _token: "{{ csrf_token() }}"
              },
              success: function(response){
                  if(typeof(response) != 'object'){
                      response = $.parseJSON(response);
                  }
                  var html_option = "<option value=''>--Select any one--</option>";
                  if(response.status){
                      var data = response.data;
                      if(data){
                          $('#child_cat_div').removeClass('d-none');
                          $.each(data, function(id, title){
                              html_option += "<option value='"+id+"' "+(child_cat_id==id ? 'selected ' : '')+">"+title+"</option>";
                          });
                      } else {
                          console.log('no response data');
                      }
                  } else {
                      $('#child_cat_div').addClass('d-none');
                  }
                  $('#child_cat_id').html(html_option);
              }
          });
      }
  });

  if(child_cat_id){
      $('#cat_id').change();
  }
</script>
@endpush
