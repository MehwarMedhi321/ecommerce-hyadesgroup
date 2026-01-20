@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Add Product</h5>
    <div class="card-body">
      <!-- Fixed enctype and removed missing quote -->
      <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter title" value="{{ old('title') }}" class="form-control">
          @error('title')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Summary -->
        <div class="form-group">
          <label for="summary" class="col-form-label">Summary <span class="text-danger">*</span></label>
          <textarea class="form-control" id="summary" name="summary">{{ old('summary') }}</textarea>
          @error('summary')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
          <label for="description" class="col-form-label">Description</label>
          <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
          @error('description')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Is Featured -->
        <div class="form-group">
          <label for="is_featured">Is Featured</label><br>
          <input type="checkbox" name="is_featured" id="is_featured" value="1" checked> Yes
        </div>

        <!-- Category -->
        <div class="form-group">
          <label for="cat_id">Category <span class="text-danger">*</span></label>
          <select name="cat_id" id="cat_id" class="form-control">
              <option value="">--Select any category--</option>
              @foreach($categories as $cat_data)
                  <option value="{{ $cat_data->id }}">{{ $cat_data->title }}</option>
              @endforeach
          </select>
        </div>

        <!-- Sub Category -->
        <div class="form-group d-none" id="child_cat_div">
          <label for="child_cat_id">Sub Category</label>
          <select name="child_cat_id" id="child_cat_id" class="form-control">
              <option value="">--Select any category--</option>
          </select>
        </div>

        <!-- Price -->
        <div class="form-group">
          <label for="price" class="col-form-label">Price(NRS) <span class="text-danger">*</span></label>
          <input id="price" type="number" name="price" placeholder="Enter price" value="{{ old('price') }}" class="form-control">
          @error('price')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Discount -->
        <div class="form-group">
          <label for="discount" class="col-form-label">Discount(%)</label>
          <input id="discount" type="number" name="discount" min="0" max="100" placeholder="Enter discount" value="{{ old('discount') }}" class="form-control">
          @error('discount')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Size -->
        <div class="form-group">
          <label for="size">Size</label>
          <select name="size[]" class="form-control selectpicker" multiple data-live-search="true">
              <option value="S">Small (S)</option>
              <option value="M">Medium (M)</option>
              <option value="L">Large (L)</option>
              <option value="XL">Extra Large (XL)</option>
          </select>
        </div>

        <!-- Brand -->
        <div class="form-group">
          <label for="brand_id">Brand</label>
          <select name="brand_id" class="form-control">
              <option value="">--Select Brand--</option>
             @foreach($brands as $brand)
              <option value="{{ $brand->id }}">{{ $brand->title }}</option>
             @endforeach
          </select>
        </div>

        <!-- Condition -->
        <div class="form-group">
          <label for="condition">Condition</label>
          <select name="condition" class="form-control">
              <option value="">--Select Condition--</option>
              <option value="default">Default</option>
              <option value="new">New</option>
              <option value="hot">Hot</option>
          </select>
        </div>

        <!-- Stock -->
        <div class="form-group">
          <label for="stock">Quantity <span class="text-danger">*</span></label>
          <input id="quantity" type="number" name="stock" min="0" placeholder="Enter quantity" value="{{ old('stock') }}" class="form-control">
          @error('stock')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Photo -->
<div class="form-group"> <label for="photo" class="form-label">Choose a File:</label> <input type="file" id="photo" name="photo" class="form-control" accept="image/*" onchange="previewImage(event)"> <div class="mt-3"> <img id="preview" src="" alt="Image Preview" class="img-thumbnail" style="max-height: 200px; display: none;"> </div> @error('photo') <span class="text-danger">{{ $message }}</span> @enderror </div>

<script>
//     function previewImage(event) {
//         const input = event.target;
//         const preview = document.getElementById('preview');

//         if (input.files && input.files[0]) {
//             const reader = new FileReader();

//             reader.onload = function(e) {
//                 preview.src = e.target.result;
//                 preview.style.display = 'block';
//             }

//             reader.readAsDataURL(input.files[0]);
//         } else {
//             preview.src = '';
//             preview.style.display = 'none';
//         }
//     }
// </script>


        <!-- Status -->
        <div class="form-group">
          <label for="status" class="col-form-label">Status <span class="text-danger">*</span></label>
          <select name="status" class="form-control">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
          </select>
          @error('status')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <!-- Buttons -->
        <div class="form-group mb-3">
          <button type="reset" class="btn btn-warning">Reset</button>
          <button class="btn btn-success" type="submit">Submit</button>
        </div>

      </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = function() {
    const output = document.getElementById('preview');
    output.src = reader.result;
    output.style.display = 'block';
  }
  reader.readAsDataURL(event.target.files[0]);
}
</script>

<script>
  $('#cat_id').change(function(){
    var cat_id = $(this).val();
    if(cat_id != null){
      $.ajax({
        url:"/admin/category/"+cat_id+"/child",
        data:{ _token:"{{ csrf_token() }}", id:cat_id },
        type:"POST",
        success:function(response){
          if(typeof(response) != 'object') response = $.parseJSON(response);
          var html_option = "<option value=''>----Select sub category----</option>";
          if(response.status){
            var data = response.data;
            if(data){
              $('#child_cat_div').removeClass('d-none');
              $.each(data, function(id,title){
                html_option += "<option value='"+id+"'>"+title+"</option>";
              });
            }
          } else {
            $('#child_cat_div').addClass('d-none');
          }
          $('#child_cat_id').html(html_option);
        }
      });
    }
  });
</script>
@endpush
