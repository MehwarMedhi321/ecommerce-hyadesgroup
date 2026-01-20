@extends('frontend.layouts.master')
@section('title','E-SHOP || HOME PAGE')
@section('main-content')
<!-- Slider Area -->
@if(count($banners) > 0)
<section id="Gslider" class="carousel slide" data-ride="carousel">
    <!-- Carousel Indicators -->
    <ol class="carousel-indicators">
        @foreach($banners as $key => $banner)
            <li data-target="#Gslider" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
        @endforeach
    </ol>
 <!-- Carousel Items -->
<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
    <div class="carousel-inner">

        {{-- First Video --}}
        <div class="carousel-item active">
            <div class="carousel-media-wrapper">
                <video class="carousel-media" muted autoplay="" loop>
                    <source src="{{ asset('video1.MP4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="carousel-overlay"></div>
            </div>
            <div class="carousel-caption custom-banner-content">
                <h2 class="carousel-title">Hyades Duffles</h2>
                <!--<p class="carousel-subtitle">Discover our exclusive collection crafted with excellence</p>-->
                <a class="btn btn-lg btn-outline-orange" href="{{ route('product-grids') }}">
                    <i class="fas fa-shopping-bag me-2"></i> Discover Now
                </a>
            </div>
        </div>

        {{-- Second Video --}}
        <div class="carousel-item">
            <div class="carousel-media-wrapper">
                <video class="carousel-media" muted autoplay="" loop>
                    <source src="{{ asset('video2.MP4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="carousel-overlay"></div>
            </div>
            <div class="carousel-caption custom-banner-content">
                <h2 class="carousel-title">Hyades Backpack</h2>
                <!--<p class="carousel-subtitle">Experience cutting-edge technology and design</p>-->
                <a class="btn btn-lg btn-outline-orange" href="{{ route('product-grids') }}">
                    <i class="fas fa-shopping-bag me-2"></i> Explore Features
                </a>
            </div>
        </div>

        {{-- Images from database --}}
        @foreach($banners as $banner)
            @php
                $imagePath = ($banner->photo && file_exists(public_path($banner->photo)))
                             ? asset('' . $banner->photo)
                             : asset('default.png');
            @endphp
            <div class="carousel-item">
                <div class="carousel-media-wrapper">
                    <img src="{{ $imagePath }}" class="carousel-media" alt="{{ $banner->title }}">
                    <div class="carousel-overlay"></div>
                </div>
                <div class="carousel-caption custom-banner-content">
                    <h2 class="carousel-title">{{ $banner->title ?? 'Special Offer' }}</h2>
                    <!--<p class="carousel-subtitle">{{ $banner->description ?? 'Limited time offer' }}</p>-->
                    <a class="btn btn-lg btn-outline-orange" href="{{ route('product-grids') }}">
                        <i class="fas fa-shopping-bag me-2"></i> Shop Now
                    </a>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Carousel controls --}}
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <!--<span class="visually-hidden">Previous</span>-->
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <!--<span class="visually-hidden">Next</span>-->
    </button>

    {{-- Carousel indicators --}}
    <!--<div class="carousel-indicators">-->
    <!--    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>-->
    <!--    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>-->
    <!--    @for($i = 0; $i < count($banners); $i++)-->
    <!--        <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="{{ $i + 2 }}" aria-label="Slide {{ $i + 3 }}"></button>-->
    <!--    @endfor-->
    <!--</div>-->
</div>

<style>
.carousel-media {
    width: 100%;
    height: 100vh;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.carousel-media-wrapper {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
}

.carousel-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
    z-index: 1;
}

.custom-banner-content {
    position: absolute;
    bottom: 15%;
    left: 10%;
    text-align: left;
    z-index: 2;
    max-width: 600px;
}

.carousel-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: white;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
    line-height: 1.2;
    animation: fadeInUp 0.8s ease;
}

.carousel-subtitle {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    animation: fadeInUp 1s ease;
}

.btn-outline-orange {
    background-color: transparent;
    color: white;
    border: 2px solid #F7941D;
    padding: 12px 35px;
    border-radius: 6px;
    font-size: 17px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    animation: fadeInUp 1.2s ease;
}

.btn-outline-orange:hover {
    background-color: #F7941D;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(247, 148, 29, 0.3);
}

.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    margin: 0 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: rgba(255, 255, 255, 0.2);
}

.carousel-indicators {
    bottom: 30px;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 6px;
    background-color: rgba(255, 255, 255, 0.5);
    border: none;
}

.carousel-indicators button.active {
    background-color: #F7941D;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .carousel-title {
        font-size: 2rem;
    }
    
    .carousel-subtitle {
        font-size: 1rem;
    }
    
    .custom-banner-content {
        left: 5%;
        right: 5%;
        text-align: center;
    }
    
    .btn-outline-orange {
        padding: 10px 25px;
        font-size: 16px;
    }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
    
const carousel = document.getElementById('bannerCarousel');
const carouselInstance = bootstrap.Carousel.getOrCreateInstance(carousel);

function handleSlideMedia(slide) {
    // Pause all videos first
    document.querySelectorAll('.carousel-media').forEach(media => {
        if(media.tagName === 'VIDEO') {
            media.pause();
        }
    });
    
    const video = slide.querySelector('video');
    if(video) {
        video.currentTime = 0;
        video.play().catch(e => console.log('Video autoplay failed:', e));
        
        // When video ends, move to next slide
        video.onended = () => carouselInstance.next();
    } else {
        // If image, move after 8 seconds
        setTimeout(() => carouselInstance.next(), 8000);
    }
}

// On carousel slide event
carousel.addEventListener('slid.bs.carousel', function(e){
    const currentSlide = e.target.querySelector('.carousel-item.active');
    handleSlideMedia(currentSlide);
});

// Initial call
document.addEventListener('DOMContentLoaded', function() {
    handleSlideMedia(carousel.querySelector('.carousel-item.active'));
});

// Pause video when carousel is not in view
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) {
            const videos = entry.target.querySelectorAll('video');
            videos.forEach(video => video.pause());
        }
    });
}, { threshold: 0.5 });

observer.observe(carousel);
</script>




<style>
.custom-banner-btn {
    position: absolute;
    bottom: 10%;
    right: 66%;
    text-align: left;
}

.btn-outline-orange {
    background-color: transparent;
    color: white;
    border: 2px solid #F7941D;
    padding: 10px 32px;
    border-radius: 6px;
    font-size: 17px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-outline-orange:hover {
    background-color: #F7941D;
    color: #fff;
    transform: translateY(-3px);
}
</style>


    <!-- Carousel Controls -->
    <a class="carousel-control-prev" href="#Gslider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#Gslider" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</section>

@push('scripts')
<!-- jQuery, Popper.js, Bootstrap JS for carousel -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function(){
        $('#Gslider').carousel({
            interval: 2800,
            pause: 'hover'
        });
    });
</script>
@endpush
@endif

<!--/ End Slider Area -->
<!-- Start Small Banner  -->
<!-- ============================= -->
<!--     Start Categories Item    -->
<!-- ============================= -->

<section class="category-section small-banner section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12 text-center mb-4">
        <div class="section-title">
          <h2>Categories Items</h2>
        </div>
      </div>
    </div>

    @php
        use Illuminate\Support\Facades\DB;
        use Illuminate\Support\Str;

        // Fetch all active categories
        $categories = DB::table('categories')->where('status', 'active')->get();

        // Separate parent and child categories
        $parentCategories = $categories->where('is_parent', 1);
        $childCategories = $categories->where('is_parent', 0);
    @endphp

    <div class="row gx-3 gy-3">
      @foreach($parentCategories as $parent)
        @php
            // Get all children of this parent
            $children = $childCategories->where('parent_id', $parent->id);

            // Combine parent + children in one image group
            $allImages = collect([$parent])->merge($children);
        @endphp

        @if($allImages->count() > 0)
        <div class="col-lg-4 col-md-6 col-12 mb-4">
          <div class="category-card shadow rounded bg-white position-relative overflow-hidden">

            <!-- Slider Container -->
            <div class="category-slider position-relative overflow-hidden" id="slider-{{ Str::slug($parent->title) }}">
              <div class="slider-images d-flex" style="transition: transform 0.6s ease;">
                @foreach($allImages as $cat)
                  @php 
                  $imagePath = ($cat->photo && file_exists(public_path($cat->photo))) 
                  ? asset('' . $cat->photo) : 
                  asset('default.png'); @endphp
                    <div class="slider-item" style="min-width:100%;">
                        <img src="{{ $imagePath }}" alt="{{ $cat->title }}" 
                             class="img-fluid" 
                             style="height: 250px; width: 100%; object-fit: cover;">
                    </div>
                @endforeach
              </div>

              <!-- Slide Buttons -->
              <button class="slide-btn left" onclick="manualSlide('{{ Str::slug($parent->title) }}', -1)">&#10094;</button>
              <button class="slide-btn right" onclick="manualSlide('{{ Str::slug($parent->title) }}', 1)">&#10095;</button>
            </div>

            <!-- Category Info -->
           <div class="category-info text-center p-3">
              <h4 id="cat-title-{{ Str::slug($parent->title) }}" class="category-title mb-2">
                {{ $parent->title }}
              </h4>
              <a href="{{ route('product-cat', $parent->slug) }}" class="btn btn-primary btn-sm">
                Discover {{ $parent->title }}
              </a>
            </div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>

<!-- Slider Script -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const sliders = document.querySelectorAll('.category-slider');

  sliders.forEach((sliderContainer, index) => {
    const sliderImages = sliderContainer.querySelector('.slider-images');
    const items = sliderImages.querySelectorAll('.slider-item');
    let indexSlide = 0;

    // Auto slide every 3 seconds
   
    // Store index for manual control
    sliderContainer.dataset.index = indexSlide;
  });
});

// Manual slide buttons
function manualSlide(id, direction) {
  const slider = document.querySelector(`#slider-${id}`);
  const sliderImages = slider.querySelector('.slider-images');
  const items = sliderImages.querySelectorAll('.slider-item');
  let currentIndex = parseInt(slider.dataset.index || 0);

  currentIndex = (currentIndex + direction + items.length) % items.length;
  slider.dataset.index = currentIndex;
  sliderImages.style.transform = `translateX(-${currentIndex * 100}%)`;
}
</script>

<!-- Styling -->
<style>
.category-card {
  border-radius: 15px;
  overflow: hidden;
}
.category-slider {
  position: relative;
  width: 100%;
  height: 250px;
  overflow: hidden;
}
.slider-images {
  display: flex;
  width: 100%;
}
.slider-item img {
  border-radius: 10px;
}
.slide-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.5);
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 50%;
  cursor: pointer;
  z-index: 2;
}
.slide-btn.left { left: 10px; }
.slide-btn.right { right: 10px; }
.slide-btn:hover {
  background: rgba(0,0,0,0.8);
}
</style>

<!-- ============================= -->
<!--        Scoped Styles          -->
<!-- ============================= -->
<style>

/* ============================= */
/*   Scoped Category Section CSS  */
/* ============================= */
/*   Category Section Styling    */
/* ============================= */
.category-section {
  background: #fff;
  padding: 40px 0;
}

.category-section .section-title h2 {
  font-size: 28px;
  font-weight: 700;
  color: #000;
  position: relative;
  display: inline-block;
}

.category-section .section-title h2::after {
  width: 60px;
  height: 3px;
  background: #F7941D;
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  border-radius: 2px;
}

/* Category Card */
.category-section .category-card {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}

.category-section .category-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 5px 18px rgba(0,0,0,0.15);
}

/* Image */
.category-section .category-img img {
  width: 100%;
  height: 320px;
  object-fit: cover;
  transition: 0.4s ease;
}

.category-section .category-card:hover .category-img img {
  transform: scale(1.05);
}

/* Info Row */
.category-section .category-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 18px;
  border-top: 2px solid #F7941D;
}

.category-section .category-title {
  font-size: 18px;
  font-weight: 600;
  color: #000;
  margin: 0;
}

/* Button */
.category-section .category-btn {
  background: none;
  color: #F7941D;
  font-weight: 600;
  text-decoration: none;
  border: 2px solid #F7941D;
  padding: 6px 14px;
  border-radius: 4px;
  transition: all 0.3s ease;
}

.category-section .category-btn:hover {
  background: #F7941D;
  color: #fff;
}

/* Responsive Fix */
@media (max-width: 768px) {
  .category-section .category-info {
    flex-direction: column;
    gap: 10px;
    text-align: center;
  }

  .category-section .category-btn {
    width: 100%;
  }
}

/* ============================= */
/*         Product Section       */
/* ============================= */
.filter-btn {
  border: 2px solid #F7941D;
  color: #333;
  padding: 8px 18px;
  margin: 5px;
  border-radius: 25px;
  background: transparent;
  font-weight: 600;
  transition: all 0.3s ease;
}
.filter-btn:hover,
.filter-btn.active {
  background: #F7941D;
  color: #fff;
}

.single-product {
  transition: all 0.3s ease;
}
.single-product:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}


/* When hovering image — icons slide up into view */
 

/* Individual icon button */
 
.product-img {
  position: relative;
  overflow: hidden;
}

/* Center the icons perfectly */
.product-icons {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, 50%); /* Start hidden below center */
  opacity: 0;
  display: flex;
  gap: 15px;
  transition: all 0.4s ease;
}

/* On hover, icons slide up to center */
.product-img:hover .product-icons {
  transform: translate(-50%, -50%);
  opacity: 1;
}

/* Icon buttons */
.icon-btn {
  background: #fff;
  color: #F7941D; /* Black icons */
  font-size: 22px;
  padding: 10px;
  border-radius: 50%;
box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  text-decoration: none;
}

.icon-btn:hover {
  background: #F7941D;
  color: #fff;
  transform: scale(1.1);
}
 

</style>

<!-- 🌟 Trending Products Section -->
<div class="product-area section">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center mb-4">
        <div class="section-title">
          <h2>Trending Items</h2>
          <div style="width:60px;height:3px;background:#F7941D;margin:10px auto;border-radius:3px;"></div>
        </div>
      </div>
    </div>

    <!-- 🔹 Category Filter Buttons -->
    <div class="text-center mb-4">
      @php
        $categories = DB::table('categories')->where('status', 'active')->where('is_parent', 1)->get();
      @endphp
      <button class="btn filter-btn active" data-filter="*">All Products</button>
      @foreach($categories as $cat)
        <button class="btn filter-btn" data-filter=".cat{{$cat->id}}">{{$cat->title}}</button>
      @endforeach
    </div>

    <!-- 🔹 Product Grid -->
    <div class="row isotope-grid g-4 justify-content-center">
      @php
        $product_lists = App\Models\Product::where('status', 'active')->get();
      @endphp

      @foreach($product_lists as $product)
      <div class="col-sm-6 col-md-4 col-lg-3 isotope-item cat{{$product->cat_id}}">
        <div class="single-product border rounded shadow-sm bg-white position-relative overflow-hidden">

         <div class="product-img position-relative overflow-hidden">
  <a href="{{ route('product-detail', $product->slug) }}">
    @php
      $photo = explode(',', $product->photo);
      $imagePath = asset('' . ($photo[0] ?? 'default.png'));
    @endphp
    <img src="{{ $imagePath }}" alt="{{ $product->title }}" class="img-fluid w-100 product-image" style="height:280px;object-fit:cover;">
  </a>

  <!-- Product Labels -->
  @if($product->condition == 'new')
    <span class="badge bg-success position-absolute top-0 start-0 m-2">NEW</span>
  @elseif($product->condition == 'hot')
    <span class="badge bg-danger position-absolute top-0 start-0 m-2">HOT</span>
  @elseif($product->discount)
    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">{{ $product->discount }}% OFF</span>
  @endif

  <!-- ❤️ Wishlist & 👁️ View Icons (Slide from bottom on hover) -->
  <div class="product-icons">
    <a href="{{ route('add-to-wishlist', $product->slug) }}" class="icon-btn" title="Add to Wishlist">
      <i class="fas fa-heart"></i> <!-- ❤️ Font Awesome heart -->
    </a>
    <a href="{{ route('product-detail', $product->slug) }}" class="icon-btn" title="View Product">
      <i class="fas fa-eye"></i> <!-- 👁️ Font Awesome eye -->
    </a>
  </div>
</div>

          <!-- Product Details -->
          <div class="product-content text-center p-3">
            <h6 class="fw-bold">
              <a href="{{ route('product-detail', $product->slug) }}" style="color:#333;text-decoration:none;">
                {{ $product->title }}
              </a>
            </h6>

            @php
              $after_discount = $product->price - ($product->price * $product->discount / 100);
            @endphp
            <div class="product-price">
              <span class="fw-bold text-dark">₹{{ number_format($after_discount, 2) }}</span>
              <del class="text-muted ms-2">₹{{ number_format($product->price, 2) }}</del>
            </div>

            <!-- Add to Cart -->
            <a href="{{ route('add-to-cart', $product->slug) }}" class="btn btn-sm btn-warning mt-3 text-white">
              🛒 Add to Cart
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<!-- 🧠 Isotope JS -->
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const grid = document.querySelector('.isotope-grid');
  if (!grid) return;

  const iso = new Isotope(grid, {
    itemSelector: '.isotope-item',
    layoutMode: 'fitRows'
  });

  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      iso.arrange({ filter: btn.dataset.filter });
    });
  });
});
</script>



<!-- Start Shop Services Area -->
<section class="shop-services section home">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <!-- Start Single Service -->
             <div class="single-service">
    <i class="ti-rocket"></i>
    <h4>Shipping Charges</h4>
    <p>Free above ₹1000</p>
<p>₹149 below ₹1000</p>

</div>

                <!-- End Single Service -->
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-reload"></i>
                    <h4>Free Return</h4>
                    <p>Within 15 days returns</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-lock"></i>
                    <h4>Secure Payment</h4>
                    <p>100% secure payment</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-tag"></i>
                    <h4>Best Price</h4>
                    <p>Guaranteed price</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Shop Services Area -->

@include('frontend.layouts.newsletter')

<!-- Product Quick View Modals -->
@if($product_lists)
    @foreach($product_lists as $key=>$product)
        <div class="modal fade" id="productModal{{$product->id}}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <div class="modal-header border-0">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="ti-close"></span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="row no-gutters">

                            <div class="col-lg-6 col-md-12">
                                <div class="product-gallery">
                                    <div class="quickview-slider-active">
                                        @php
                                            $photo = explode(',', $product->photo);
                                        @endphp
                                        @foreach($photo as $img)
                                            <div class="single-slider">
                                                <img src="{{ asset($img) }}" alt="{{ $product->title }}" class="img-fluid">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-12">
                                <div class="quickview-content">
                                    <h2>{{ $product->title }}</h2>

                                    @php
                                        $rate = DB::table('product_reviews')->where('product_id', $product->id)->avg('rate');
                                        $rate_count = DB::table('product_reviews')->where('product_id', $product->id)->count();
                                        $after_discount = ($product->price - ($product->price * $product->discount) / 100);
                                    @endphp

                                    <div class="quickview-ratting-review mb-3">
                                        <div class="quickview-ratting-wrap">
                                            <div class="quickview-ratting">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($rate >= $i)
                                                        <i class="yellow fa fa-star"></i>
                                                    @else
                                                        <i class="fa fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <a href="#"> ({{ $rate_count }} customer review)</a>
                                        </div>
                                        <div class="quickview-stock">
                                            @if($product->stock > 0)
                                                <span><i class="fa fa-check-circle-o text-success"></i> {{ $product->stock }} in stock</span>
                                            @else
                                                <span><i class="fa fa-times-circle-o text-danger"></i> Out of stock</span>
                                            @endif
                                        </div>
                                    </div>

                                    <h3>
                                        <small>
                                            <del class="text-muted">${{ number_format($product->price, 2) }}</del>
                                        </small>
                                        ${{ number_format($after_discount, 2) }}
                                    </h3>

                                    <p class="mt-2">{!! html_entity_decode($product->summary) !!}</p>

                                    @if($product->size)
                                        <div class="size mt-3">
                                            <h5>Size</h5>
                                            <select class="form-control w-50">
                                                @foreach(explode(',', $product->size) as $size)
                                                    <option>{{ $size }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <form action="{{ route('single-add-to-cart') }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $product->slug }}">
                                        <div class="quantity mb-3">
                                            <div class="input-group">
                                                <div class="button minus">
                                                    <button type="button" class="btn btn-primary btn-number" data-type="minus" data-field="quant[1]">
                                                        <i class="ti-minus"></i>
                                                    </button>
                                                </div>
                                                <input type="text" name="quant[1]" class="input-number text-center" data-min="1" data-max="1000" value="1">
                                                <div class="button plus">
                                                    <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]">
                                                        <i class="ti-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="add-to-cart">
                                            <button type="submit" class="btn btn-success">Add to cart</button>
                                            <a href="{{ route('add-to-wishlist', $product->slug) }}" class="btn btn-outline-danger">
                                                <i class="ti-heart"></i>
                                            </a>
                                        </div>
                                    </form>

                                    <div class="default-social mt-4">
                                        <div class="sharethis-inline-share-buttons"></div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
@endif
<!-- End Product Modals -->

@endsection

@push('styles')
<script async src="https://platform-api.sharethis.com/js/sharethis.js#property=5f2e5abf393162001291e431&product=inline-share-buttons"></script>
<style>
    #Gslider .carousel-inner {
        background: #000;
        color: black;
        height: 550px;
    }
    #Gslider .carousel-inner img {
        width: 100% !important;
        opacity: .8;
    }
    /*#Gslider .carousel-caption {*/
    /*    bottom: 60%;*/
    /*}*/
    #Gslider .carousel-caption h1 {
        font-size: 50px;
        font-weight: bold;
        line-height: 100%;
        color: #F7941D;
    }
    #Gslider .carousel-caption p {
        font-size: 18px;
        color: black;
        margin: 28px 0;
    }
    #Gslider .carousel-indicators {
        bottom: 70px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script>
    // Quantity Button Logic
    $(document).on('click', '.btn-number', function (e) {
        e.preventDefault();
        var fieldName = $(this).attr('data-field');
        var type = $(this).attr('data-type');
        var input = $("input[name='" + fieldName + "']");
        var currentVal = parseInt(input.val());
        if (!isNaN(currentVal)) {
            if (type == 'minus') {
                if (currentVal > input.attr('data-min')) {
                    input.val(currentVal - 1).change();
                }
            } else if (type == 'plus') {
                if (currentVal < input.attr('data-max')) {
                    input.val(currentVal + 1).change();
                }
            }
        } else {
            input.val(1);
        }
    });
</script>
@endpush
