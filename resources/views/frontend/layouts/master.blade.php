<!DOCTYPE html>
<html lang="zxx">
<head>
	@include('frontend.layouts.head')	
</head>
<body class="js">
	
<!-- 🌟 Premium Preloader -->
<!-- <div id="preloader">
  <div class="loader-container">
    <div class="logo-wrapper">
      <img src="{{ asset('frontend/images/logo.png') }}" alt="Hyades Group" class="loader-logo">
    </div>
    <div class="spinner"></div>
    <p class="loading-text">
      <span>L</span><span>o</span><span>a</span><span>d</span><span>i</span><span>n</span><span>g</span><span>.</span><span>.</span><span>.</span>
    </p>
  </div>
</div>

<style>
  /* ============ Preloader Wrapper ============ */
  #preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #f4ffff, #e8fdfd, #ffffff, #d8f7f6);
    background-size: 400% 400%;
    animation: gradientMove 6s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    transition: opacity 0.6s ease, visibility 0.6s ease;
  }

  /* Container holds everything */
  .loader-container {
    text-align: center;
    animation: fadeInUp 1.2s ease;
  }

  /* ============ Logo ============ */
  .loader-logo {
    width: 110px;
    margin-bottom: 25px;
    animation: pulseGlow 2s infinite ease-in-out;
    filter: drop-shadow(0 0 10px rgba(29,177,176,0.4));
  }

  /* ============ Spinner ============ */
  .spinner {
    width: 70px;
    height: 70px;
    border: 6px solid rgba(29,177,176,0.15);
    border-top: 6px solid #1db1b0;
    border-radius: 50%;
    margin: 0 auto 20px;
    animation: spin 1s linear infinite;
  }

  /* ============ Loading Text ============ */
  .loading-text {
    font-family: "Poppins", sans-serif;
    font-size: 15px;
    font-weight: 500;
    color: #1d1d1d;
    letter-spacing: 1px;
    display: inline-block;
  }

  .loading-text span {
    display: inline-block;
    animation: bounce 1.4s infinite ease-in-out;
  }

  .loading-text span:nth-child(2) { animation-delay: 0.1s; }
  .loading-text span:nth-child(3) { animation-delay: 0.2s; }
  .loading-text span:nth-child(4) { animation-delay: 0.3s; }
  .loading-text span:nth-child(5) { animation-delay: 0.4s; }
  .loading-text span:nth-child(6) { animation-delay: 0.5s; }
  .loading-text span:nth-child(7) { animation-delay: 0.6s; }
  .loading-text span:nth-child(8) { animation-delay: 0.7s; }
  .loading-text span:nth-child(9) { animation-delay: 0.8s; }
  .loading-text span:nth-child(10) { animation-delay: 0.9s; }

  /* ============ Animations ============ */
  @keyframes spin {
    100% { transform: rotate(360deg); }
  }

  @keyframes gradientMove {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes pulseGlow {
    0%, 100% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(29,177,176,0.4)); }
    50% { transform: scale(1.08); filter: drop-shadow(0 0 20px rgba(29,177,176,0.6)); }
  }

  @keyframes bounce {
    0%, 100% { transform: translateY(0); opacity: 1; }
    50% { transform: translateY(-4px); opacity: 0.7; }
  }
</style>

<script>
  // Fade out smoothly after load
  window.addEventListener("load", function () {
    const loader = document.getElementById("preloader");
    loader.style.opacity = "0";
    loader.style.visibility = "hidden";
    setTimeout(() => loader.style.display = "none", 700);
  });
</script> -->
<!-- End Preloader -->

	
	@include('frontend.layouts.notification')
	<!-- Header -->
	@include('frontend.layouts.header')
	<!--/ End Header -->
	@yield('main-content')
	
	@include('frontend.layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>