<!-- Start Shop Newsletter -->
<section class="shop-newsletter section">
  <div class="container">
    <div class="inner-top">
      <div class="row">
        <div class="col-lg-8 offset-lg-2 col-12">
          <div class="inner text-center">
            <h4>Get 10% Off on Your First Purchase 🎉</h4>
            <p>Enter your WhatsApp number below and get your coupon instantly!</p>

            <form id="whatsappForm" class="newsletter-inner">
              <input id="whatsappNumber" name="number" placeholder="Enter WhatsApp number (e.g. 919876543210)" required type="tel">
              <button class="btn" type="submit">Send on WhatsApp</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Shop Newsletter -->

<script>
  document.getElementById("whatsappForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let number = document.getElementById("whatsappNumber").value.trim();
    
    // ✅ Validate number
    if (!number.match(/^\d{10,15}$/)) {
      alert("Please enter a valid WhatsApp number with country code (e.g. 919876543210)");
      return;
    }

    // ✅ Your product link
    const productLink = encodeURIComponent("https://yourstore.com/products");

    // ✅ Encode message properly for WhatsApp
    const message = encodeURIComponent(
      "Hi ABDULLAH 😃\n\nGreat news 🤩! We have received your 10% off coupon code XXXXXX.\n\nWhile your order reaches you, check out some other amazing products in our store at " + productLink + " 💫"
    );

    // ✅ Open WhatsApp (works on both mobile & desktop)
    window.open(`https://api.whatsapp.com/send?phone=${number}&text=${message}`, "_blank");
  });
</script>
