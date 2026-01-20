@extends('frontend.layouts.master')

@section('meta')
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name='copyright' content=''>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="keywords" content="online shop, purchase, cart, ecommerce site, best online shopping">
	<meta name="description" content="{{$product_detail->summary}}">
	<meta property="og:url" content="{{route('product-detail',$product_detail->slug)}}">
	<meta property="og:type" content="article">
	<meta property="og:title" content="{{$product_detail->title}}">
	<meta property="og:image" content="{{$product_detail->photo}}">
	<meta property="og:description" content="{{$product_detail->description}}">
	<!-- Bootstrap 4 JS dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS (bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var triggerTabList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tab"]'));
  triggerTabList.forEach(function (triggerEl) {
    var tabTrigger = new bootstrap.Tab(triggerEl);
    triggerEl.addEventListener('click', function (e) {
      e.preventDefault();
      tabTrigger.show();
    });
  });
});
</script>


@endsection
@section('title','E-SHOP || PRODUCT DETAIL')
@section('main-content')

		<!-- Breadcrumbs -->
		<div class="breadcrumbs">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="bread-inner">
							<ul class="bread-list">
								<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
								<li class="active"><a href="">Shop Details</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Breadcrumbs -->
				
		<!-- Shop Single -->
		<section class="shop single section">
					<div class="container">
						<div class="row"> 
							<div class="col-12">
								<div class="row">
									<div class="col-lg-6 col-12">
										<!-- Product Slider -->
										<div class="product-gallery">
											<!-- Images slider -->
											<div class="flexslider-thumbnails">
												<ul class="slides">
													@php 
														$photo=explode(',',$product_detail->photo);
													// dd($photo);
													@endphp
													@foreach($photo as $data)
													  @php
             
        $imagePath = ($product_detail->photo && file_exists(public_path($product_detail->photo)))
                     ? asset('' . $product_detail->photo)
                     : asset('default.png'); // make sure default.png is also in 
    @endphp
														<li data-thumb="{{ $imagePath }}" rel="adjustX:10, adjustY:">
														 <img src="{{ $imagePath }}" 
         class="img-fluid banner-img" 
         alt="{{ $product_detail->title }}">
														</li>
													@endforeach
												</ul>
											</div>
											<!-- End Images slider -->
										</div>
										<!-- End Product slider -->
									</div>
									<div class="col-lg-6 col-12">
										<div class="product-des">
											<!-- Description -->
											<div class="short">
												<h4>{{$product_detail->title}}</h4>
												<div class="rating-main">
													<ul class="rating">
														@php
															$rate=ceil($product_detail->getReview->avg('rate'))
														@endphp
															@for($i=1; $i<=5; $i++)
																@if($rate>=$i)
																	<li><i class="fa fa-star"></i></li>
																@else 
																	<li><i class="fa fa-star-o"></i></li>
																@endif
															@endfor
													</ul>
													<a href="#" class="total-review">({{$product_detail['getReview']->count()}}) Review</a>
                                                </div>
                                                @php 
                                                    $after_discount=($product_detail->price-(($product_detail->price*$product_detail->discount)/100));
                                                @endphp
												<p class="price"><span class="discount">${{number_format($after_discount,2)}}</span><s>${{number_format($product_detail->price,2)}}</s> </p>
												<p class="description">{!!($product_detail->summary)!!}</p>
											</div>
											<!--/ End Description -->
											<!-- Color -->
											{{-- <div class="color">
												<h4>Available Options <span>Color</span></h4>
												<ul>
													<li><a href="#" class="one"><i class="ti-check"></i></a></li>
													<li><a href="#" class="two"><i class="ti-check"></i></a></li>
													<li><a href="#" class="three"><i class="ti-check"></i></a></li>
													<li><a href="#" class="four"><i class="ti-check"></i></a></li>
												</ul>
											</div> --}}
											<!--/ End Color -->
											<!-- Size -->
											@if($product_detail->size)
												<div class="size mt-4">
													<h4>Size</h4>
													<ul>
														@php 
															$sizes=explode(',',$product_detail->size);
															// dd($sizes);
														@endphp
														@foreach($sizes as $size)
														<li><a href="#" class="one">{{$size}}</a></li>
														@endforeach
													</ul>
												</div>
											@endif
											<!--/ End Size -->
											<!-- Product Buy -->
											<div class="product-buy">
												<form action="{{route('single-add-to-cart')}}" method="POST">
													@csrf 
													<div class="quantity">
														<h6>Quantity :</h6>
														<!-- Input Order -->
														<div class="input-group">
															<div class="button minus">
																<button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant[1]">
																	<i class="ti-minus"></i>
																</button>
															</div>
															<input type="hidden" name="slug" value="{{$product_detail->slug}}">
															<input type="text" name="quant[1]" class="input-number"  data-min="1" data-max="1000" value="1" id="quantity">
															<div class="button plus">
																<button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]">
																	<i class="ti-plus"></i>
																</button>
															</div>
														</div>
													<!--/ End Input Order -->
													</div>
													<div class="add-to-cart mt-4">
														<button type="submit" class="btn">Add to cart</button>
														<a href="{{route('add-to-wishlist',$product_detail->slug)}}" class="btn min"><i class="ti-heart"></i></a>
													</div>
												</form>

											<p class="cat">
    Category :
    @if(!empty($product_detail->cat_info))
        <a href="{{ route('product-cat', $product_detail->cat_info['slug'] ?? '#') }}">
            {{ $product_detail->cat_info['title'] ?? 'Unknown' }}
        </a>
    @else
        <span>Not Available</span>
    @endif
</p>

@if(!empty($product_detail->sub_cat_info))
<p class="cat mt-1">
    Sub Category :
    <a href="{{ route('product-sub-cat', [
        $product_detail->cat_info['slug'] ?? '#',
        $product_detail->sub_cat_info['slug'] ?? '#'
    ]) }}">
        {{ $product_detail->sub_cat_info['title'] ?? 'Unknown' }}
    </a>
</p>
@endif

<p class="availability">
    Stock :
    @if(!empty($product_detail->stock) && $product_detail->stock > 0)
        <span class="badge badge-success">{{ $product_detail->stock }}</span>
    @else
        <span class="badge badge-danger">{{ $product_detail->stock ?? 0 }}</span>
    @endif
</p>

											</div>
											<!--/ End Product Buy -->
										</div>
									</div>
								</div>
							<div class="row">
<!-- Product Info Tabs -->
<div class="col-12">
    <div class="product-info">
        <div class="nav-main">
            <!-- Tab Nav -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#description" role="tab">Description</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#specification" role="tab">Specification</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#returnpolicy" role="tab">Return & Exchange Policy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#reviews" role="tab">Reviews</a>
                </li>
            </ul>
            <!--/ End Tab Nav -->
        </div>

        <div class="tab-content" id="myTabContent">
            <!-- Description Tab -->
            <div class="tab-pane fade show active" id="description" role="tabpanel">
                <div class="tab-single">
                    <div class="single-des mb-4">
                        <h4 class="mb-3 font-weight-bold">Product Description</h4>
                        <p>{!! $product_detail->description !!}</p>
                    </div>
                </div>
            </div>
            <!--/ End Description Tab -->

            <!-- Specification Tab -->
            <div class="tab-pane fade" id="specification" role="tabpanel">
                <div class="tab-single">
<div class="p-4 border rounded bg-light">
        <h4 class="font-weight-bold mb-3">Product Specification</h4>
    <!--<h4 class="font-weight-bold mb-3 text-uppercase text-primary">Product Specification</h4>-->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0 spec-table">
            <tbody>
                <tr>
                    <th scope="row" class="w-25">Brand</th>
                    <td>HYADES</td>
                </tr>
                <tr>
                    <th scope="row">Product Type</th>
                    <td>Men’s Premium Full-Grain Leather Laptop Bag</td>
                </tr>
                <tr>
                    <th scope="row">Material</th>
                    <td>100% Full-Grain Genuine Leather – Vegetable Tanned for Natural Finish</td>
                </tr>
                <tr>
                    <th scope="row">Craftsmanship</th>
                    <td>Handcrafted by Expert Indian Artisans using Traditional Leather Techniques</td>
                </tr>
                <tr>
                    <th scope="row">Inner Lining</th>
                    <td>Durable Nylon Twill with Soft Padding for Device Protection</td>
                </tr>
                <tr>
                    <th scope="row">Color Options</th>
                    <td>Tan, Brown, Black, and Dark Chocolate</td>
                </tr>
                <tr>
                    <th scope="row">Finish</th>
                    <td>Natural Semi-Gloss Finish – Water & Scratch Resistant</td>
                </tr>
                <tr>
                    <th scope="row">Design</th>
                    <td>Classic Executive Design – Functional, Elegant & Lightweight</td>
                </tr>
                <tr>
                    <th scope="row">Dimensions</th>
                    <td>40 cm (L) × 29 cm (H) × 8 cm (W)</td>
                </tr>
                <tr>
                    <th scope="row">Weight</th>
                    <td>Approx. 1.2 kg – Lightweight Yet Durable</td>
                </tr>
                <tr>
                    <th scope="row">Compartment Details</th>
                    <td>
                        • 1 Padded Main Laptop Compartment (Fits up to 15.6” Laptop)<br>
                        • 1 Front Organizer Section for Accessories<br>
                        • 2 Zipper Pockets Inside for Essentials<br>
                        • Card, Pen & Cable Slots for Easy Access
                    </td>
                </tr>
                <tr>
                    <th scope="row">Closure Type</th>
                    <td>YKK Premium Metal Zippers – Smooth and Durable</td>
                </tr>
                <tr>
                    <th scope="row">Hardware</th>
                    <td>Rust-Resistant Zinc Alloy Fittings with Matte Finish</td>
                </tr>
                <tr>
                    <th scope="row">Strap Type</th>
                    <td>Adjustable & Detachable Padded Leather Shoulder Strap with Anti-Slip Grip</td>
                </tr>
                <tr>
                    <th scope="row">Handle Type</th>
                    <td>Dual Reinforced Leather Handles for Comfort & Longevity</td>
                </tr>
                <tr>
                    <th scope="row">Usability</th>
                    <td>Perfect for Office, Business Meetings, Travel & Everyday Professional Use</td>
                </tr>
                <tr>
                    <th scope="row">Special Features</th>
                    <td>
                        • Anti-scratch & Water-resistant Surface<br>
                        • Reinforced Stitching for Added Strength<br>
                        • Compatible with Tablets, Files & Documents<br>
                        • Fits Trolley Sleeve for Easy Airport Travel
                    </td>
                </tr>
                <tr>
                    <th scope="row">Sustainability</th>
                    <td>Eco-conscious Leather Sourcing & Minimal Waste Production</td>
                </tr>
                <tr>
                    <th scope="row">Authentication</th>
                    <td>Each Product Comes with a Unique Serial Number & HYADES Authenticity Card</td>
                </tr>
                <tr>
                    <th scope="row">Warranty</th>
                    <td>6-Month Warranty for Manufacturing Defects (Non-Tear or Hardware Issues)</td>
                </tr>
                <tr>
                    <th scope="row">Care Instructions</th>
                    <td>Wipe with Dry Soft Cloth. Avoid Direct Sunlight & Excess Moisture</td>
                </tr>
                <tr>
                    <th scope="row">Packaging</th>
                    <td>Delivered in a Recyclable Premium Gift Box with Branded Dust Bag</td>
                </tr>
                <tr>
                    <th scope="row">Country of Origin</th>
                    <td>Made in India</td>
                </tr>
                <tr>
                    <th scope="row">Ideal For</th>
                    <td>Professionals, Entrepreneurs, and Students Seeking Luxury & Functionality</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

                </div>
            </div>
            <!--/ End Specification Tab -->

            <!-- Return & Refund Policy Tab -->
            <div class="tab-pane fade" id="returnpolicy" role="tabpanel">
                <div class="tab-single">
                    <div class="return-policy p-4 border rounded bg-light">
                        <h4 class="font-weight-bold mb-3">Return & Exchange Policy</h4>
                        <p>
                            At <strong>HYADES</strong>, we are committed to providing high-quality leather goods and excellent 
                            customer service. To ensure your satisfaction, we offer a transparent and fair Return & Exchange Policy 
                            in accordance with Indian consumer protection laws.
                        </p>

                        <h5 class="mt-3">➢ Returns</h5>
                        <ul>
                            <li>Customers can return products within <strong>15 days</strong> from the date of delivery.</li>
                            <li>Items must be unused, in their original condition, with all tags, packaging, and accessories intact.</li>
                            <li>Products damaged due to manufacturing defects or incorrect shipments can be returned or exchanged within this period.</li>
                            <li>Used, altered, or damaged items due to customer mishandling are not eligible for return.</li>
                        </ul>

                        <h5>Process to Initiate Returns</h5>
                        <ul>
                            <li>Contact our customer support team within 15 days of receiving your order.</li>
                            <li>Provide your order details, photos (if applicable), and reason for return.</li>
                            <li>Our support team will verify your request and share return shipping instructions.</li>
                            <li>Products must be packed securely in their original or adequate packaging to prevent damage during transit.</li>
                        </ul>

                        <h5>➢ Refunds</h5>
                        <ul>
                            <li>Refunds are processed within <strong>7–10 business days</strong> after receiving and inspecting the returned product.</li>
                            <li>Refunds will be credited via the same payment method used for the purchase.</li>
                            <li>Shipping charges are non-refundable unless the return is due to a manufacturing defect or incorrect shipment.</li>
                            <li>If the return is due to our error, we will bear the return shipping cost.</li>
                        </ul>

                        <h5>➢ Exchanges</h5>
                        <ul>
                            <li>You may request an exchange for a different product, size, or color within 15 days of delivery.</li>
                            <li>Exchanges are subject to product availability.</li>
                            <li>If the requested replacement is unavailable, a full refund will be issued.</li>
                        </ul>

                        <h5>Non-Returnable Items</h5>
                        <ul>
                            <li>Customized or personalized products are not eligible for return unless defective or damaged.</li>
                            <li>Products purchased under “Final Sale” or “Clearance” sections are non-returnable.</li>
                        </ul>

                        <h5>Consumer Rights</h5>
                        <p>
                            This policy complies with the <strong>Consumer Protection (E-Commerce) Rules, 2020</strong>, 
                            ensuring your right to refund or replacement for defective, damaged, or misrepresented goods.  
                            We value your trust and are always here to help with any return or exchange queries.
                        </p>

                        <p class="mt-3"><strong>For return or exchange assistance:</strong><br>
                            📧 Email: hyadesgroup62@gmail.com
<br>
                            📞 Phone: +91-9625713356
                        </p>
                    </div>
                </div>
            </div>
            <!--/ End Return & Refund Policy Tab -->

            <!-- Reviews Tab -->
            
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS (Add before closing </body> tag) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</div>

<style>
/* ========== SPECIFICATION TABLE ========== */
.spec-table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    background: #fff;
}

.spec-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #222;
    width: 30%;
    vertical-align: middle;
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
}

.spec-table td {
    background-color: #fff;
    color: #444;
    font-size: 15px;
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
}

.spec-table tr:hover td {
    background-color: #fdf7f1; /* soft beige hover for warm tone */
}

.text-primary {
    color: #c19a6b !important; /* Premium leather brown tone */
}

/* ========== SPECIFICATION & RETURN POLICY CONTAINER ========== */
.spec-list, 
.return-policy ul {
    margin-left: 20px;
    list-style-type: disc;
    padding-left: 10px;
}

.return-policy h5, 
.spec-list h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-top: 1.2rem;
    color: #333;
}

.return-policy p, 
.return-policy li, 
.spec-list li {
    color: #555;
    line-height: 1.7;
    font-size: 15px;
}

.return-policy, 
.spec-list {
    background: #f9fafb;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    border-radius: 12px;
    padding: 20px 25px;
    margin-bottom: 25px;
    transition: all 0.3s ease;
}

.return-policy:hover, 
.spec-list:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

/* ========== NAVIGATION TABS ========== */
.nav-tabs .nav-link {
    font-weight: 600;
    color: #333;
    border: 1px solid transparent;
    transition: 0.3s ease;
    padding: 10px 20px;
    border-radius: 6px 6px 0 0;
}

.nav-tabs .nav-link:hover {
    color: #c19a6b;
    background-color: #f8f9fa;
    border-color: #ddd;
}

.nav-tabs .nav-link.active {
    color: #fff;
    background-color: #333;
    border-color: #333;
}

/* ========== RESPONSIVE DESIGN ========== */
@media (max-width: 768px) {
    .spec-table th,
    .spec-table td {
        display: block;
        width: 100%;
        text-align: left;
        padding: 10px;
    }

    .spec-table th {
        background-color: #f1f1f1;
        border-bottom: none;
    }

    .return-policy, 
    .spec-list {
        padding: 15px;
    }
}

</style>

							</div>
						</div>
					</div>
		</section>
		<!--/ End Shop Single -->
		
		<!-- Start Most Popular -->
	<div class="product-area most-popular related-product section">
        <div class="container">
            <div class="row">
				<div class="col-12">
					<div class="section-title">
						<h2>Related Products</h2>
					</div>
				</div>
            </div>
            <div class="row">
                {{-- {{$product_detail->rel_prods}} --}}
                <div class="col-12">
                    <div class="owl-carousel popular-slider">
                        @foreach($product_detail->rel_prods as $data)
                            @if($data->id !==$product_detail->id)
                                <!-- Start Single Product -->
                                <div class="single-product">
                                    <div class="product-img">
										<a href="{{route('product-detail',$data->slug)}}">
											@php 
												$photo=explode(',',$data->photo);
											@endphp
                                            <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                            <img class="hover-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                            <span class="price-dec">{{$data->discount}} % Off</span>
                                                                    {{-- <span class="out-of-stock">Hot</span> --}}
                                        </a>
                                        <div class="button-head">
                                            <div class="product-action">
                                                <a data-toggle="modal" data-target="#modelExample" title="Quick View" href="#"><i class=" ti-eye"></i><span>Quick Shop</span></a>
                                                <a title="Wishlist" href="#"><i class=" ti-heart "></i><span>Add to Wishlist</span></a>
                                                <a title="Compare" href="#"><i class="ti-bar-chart-alt"></i><span>Add to Compare</span></a>
                                            </div>
                                            <div class="product-action-2">
                                                <a title="Add to cart" href="#">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3><a href="{{route('product-detail',$data->slug)}}">{{$data->title}}</a></h3>
                                        <div class="product-price">
                                            @php 
                                                $after_discount=($data->price-(($data->discount*$data->price)/100));
                                            @endphp
                                            <span class="old">${{number_format($data->price,2)}}</span>
                                            <span>${{number_format($after_discount,2)}}</span>
                                        </div>
                                      
                                    </div>
                                </div>
                                <!-- End Single Product -->
                                	
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
	<!-- End Most Popular Area -->
	

  <!-- Modal -->
  <div class="modal fade" id="modelExample" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
            </div>
            <div class="modal-body">
                <div class="row no-gutters">
                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <!-- Product Slider -->
                            <div class="product-gallery">
                                <div class="quickview-slider-active">
                                    <div class="single-slider">
                                        <img src="images/modal1.png" alt="#">
                                    </div>
                                    <div class="single-slider">
                                        <img src="images/modal2.png" alt="#">
                                    </div>
                                    <div class="single-slider">
                                        <img src="images/modal3.png" alt="#">
                                    </div>
                                    <div class="single-slider">
                                        <img src="images/modal4.png" alt="#">
                                    </div>
                                </div>
                            </div>
                        <!-- End Product slider -->
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <div class="quickview-content">
                            <h2>Flared Shift Dress</h2>
                            <div class="quickview-ratting-review">
                                <div class="quickview-ratting-wrap">
                                    <div class="quickview-ratting">
                                        <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <a href="#"> (1 customer review)</a>
                                </div>
                                <div class="quickview-stock">
                                    <span><i class="fa fa-check-circle-o"></i> in stock</span>
                                </div>
                            </div>
                            <h3>$29.00</h3>
                            <div class="quickview-peragraph">
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Mollitia iste laborum ad impedit pariatur esse optio tempora sint ullam autem deleniti nam in quos qui nemo ipsum numquam.</p>
                            </div>
                            <div class="size">
                                <div class="row">
                                    <div class="col-lg-6 col-12">
                                        <h5 class="title">Size</h5>
                                        <select>
                                            <option selected="selected">s</option>
                                            <option>m</option>
                                            <option>l</option>
                                            <option>xl</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 col-12">
                                        <h5 class="title">Color</h5>
                                        <select>
                                            <option selected="selected">orange</option>
                                            <option>purple</option>
                                            <option>black</option>
                                            <option>pink</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                      <!-- Quantity Section -->
<div class="quantity">
  <div class="input-group">
    <!-- Minus Button -->
    <div class="button minus">
      <button type="button" class="btn btn-primary btn-number" data-type="minus">
        <i class="fa fa-minus"></i> <!-- changed to Font Awesome -->
      </button>
    </div>

    <!-- Input -->
    <input type="text" name="qty"
           class="input-number text-center"
           data-min="1"
           data-max="{{ $product_detail->stock }}"
           value="1">

    <!-- Plus Button -->
    <div class="button plus">
      <button type="button" class="btn btn-primary btn-number" data-type="plus">
        <i class="fa fa-plus"></i> <!-- changed to Font Awesome -->
      </button>
    </div>
  </div>

  <p class="stock-status mt-2">
    Available Stock: <span id="available-stock">{{ $product_detail->stock }}</span>
  </p>
</div>



                            <div class="add-to-cart">
                                <a href="#" class="btn">Add to cart</a>
                                <a href="#" class="btn min"><i class="ti-heart"></i></a>
                                <a href="#" class="btn min"><i class="fa fa-compress"></i></a>
                            </div>
                            <div class="default-social">
                                <h4 class="share-now">Share:</h4>
                                <ul>
                             <div class="quantity">
  <div class="input-group">
    <!-- Minus Button -->
    <div class="button minus">
      <button type="button" class="btn btn-primary btn-number" data-type="minus">
        <i class="ti-minus"></i>
      </button>
    </div>

    <!-- Input -->
    <input type="text" name="qty"
           class="input-number text-center"
           data-min="1"
           data-max="{{ $product_detail->stock }}"
           value="1">

    <!-- Plus Button -->
    <div class="button plus">
      <button type="button" class="btn btn-primary btn-number" data-type="plus">
        <i class="ti-plus"></i>
      </button>
    </div>
  </div>

  <p class="stock-status mt-2">
    Available Stock: <span id="available-stock">{{ $product_detail->stock }}</span>
  </p>
</div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal end -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script>
 
document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll('.btn-number').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const input = this.closest('.input-group').querySelector('.input-number');
      let value = parseInt(input.value) || 1;
      const min = parseInt(input.dataset.min) || 1;
      const max = parseInt(input.dataset.max) || 100;

      if (this.dataset.type === 'plus') {
        if (value < max) input.value = value + 1;
      } else if (this.dataset.type === 'minus') {
        if (value > min) input.value = value - 1;
      }
    });
  });
});
 

</script>





@endsection
@push('styles')
	<style>
		/* Rating */
		.rating_box {
		display: inline-flex;
		}

		.star-rating {
		font-size: 0;
		padding-left: 10px;
		padding-right: 10px;
		}

		.star-rating__wrap {
		display: inline-block;
		font-size: 1rem;
		}

		.star-rating__wrap:after {
		content: "";
		display: table;
		clear: both;
		}

		.star-rating__ico {
		float: right;
		padding-left: 2px;
		cursor: pointer;
		color: #F7941D;
		font-size: 16px;
		margin-top: 5px;
		}

		.star-rating__ico:last-child {
		padding-left: 0;
		}

		.star-rating__input {
		display: none;
		}

		.star-rating__ico:hover:before,
		.star-rating__ico:hover ~ .star-rating__ico:before,
		.star-rating__input:checked ~ .star-rating__ico:before {
		content: "\F005";
		}

	</style>
@endpush
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    {{-- <script>
        $('.cart').click(function(){
            var quantity=$('#quantity').val();
            var pro_id=$(this).data('id');
            // alert(quantity);
            $.ajax({
                url:"{{route('add-to-cart')}}",
                type:"POST",
                data:{
                    _token:"{{csrf_token()}}",
                    quantity:quantity,
                    pro_id:pro_id
                },
                success:function(response){
                    console.log(response);
					if(typeof(response)!='object'){
						response=$.parseJSON(response);
					}
					if(response.status){
						swal('success',response.msg,'success').then(function(){
							document.location.href=document.location.href;
						});
					}
					else{
                        swal('error',response.msg,'error').then(function(){
							document.location.href=document.location.href;
						});
                    }
                }
            })
        });
    </script> --}}

@endpush