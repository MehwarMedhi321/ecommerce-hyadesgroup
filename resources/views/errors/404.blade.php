<!DOCTYPE html>
<html lang="en">

<head>

  @include('backend.layouts.head')

</head>

<body>
  
  <!--<div class="container-fluid">-->

  <!--  <div class="row" style="margin-top:10%">-->
        <!-- 404 Error Text -->
  <!--    <div class="col-md-12">-->
  <!--      <div class="text-center">-->
  <!--        <div class="error mx-auto" data-text="404">404</div>-->
  <!--        <p class="lead text-gray-800 mb-5">Page Not Found</p>-->
  <!--        <p class="text-gray-500 mb-0">It looks like you found a glitch in the matrix...</p>-->
  <!--        {{-- {{dd(auth()->user())}}; --}}-->
  <!--          <a href="{{route('home')}}">&larr; Back to Home</a>-->

  <!--      </div>-->
  <!--    </div>-->
  <!--  </div>-->

  <!--  </div>-->

<div class="container vh-100 d-flex align-items-center justify-content-center bg-light">
  <div class="text-center">
    <h1 style="font-size: 140px; font-weight: 800; color: #f6931d; line-height: 1;">404</h1>
    <h4 style="color: #222; font-weight: 700; margin-top: 10px;">Page Not Found</h4>
    <p style="color: #555; max-width: 500px; margin: 10px auto 30px;">
      The page you’re looking for doesn’t exist or might have been moved.  
      Let’s get you back to something awesome.
    </p>
    <a href="{{ route('home') }}" 
       class="btn btn-custom px-4 py-2">
       ⬅ Back to Home
    </a>
  </div>
</div>

<style>
  body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #ffffff, #f9f9f9);
  }

  .btn-custom {
    background-color: #f6931d;
    color: #fff;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(246, 147, 29, 0.3);
  }

  .btn-custom:hover {
    background-color: #e58300;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(246, 147, 29, 0.4);
  }

  @media (max-width: 768px) {
    h1 {
      font-size: 100px !important;
    }
  }
</style>


    @include('backend.layouts.footer')

</body>

</html>
