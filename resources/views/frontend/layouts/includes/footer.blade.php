<!-- Footer Start -->
<div class="py-5 mt-5 container-fluid bg-dark text-light animate__animated animate__fadeIn" style="
  background: linear-gradient(180deg, #0c2540 0%, #0a1d33 100%);
  border-top: 4px solid rgba(0,123,255,.15);
">
  <div class="container py-5">
    <div class="row g-5">

      <!-- Get in Touch -->
      <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp" style="animation-delay:120ms;">
        <h4 class="mb-4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary"
            style="border-color: rgba(255,255,255,.15)!important;">Get In Touch</h4>
        <p class="mb-4" style="color:#c9d6e2;">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor</p>
        <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>{{ setting()->address??'' }}</p>
        <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>{{ setting()->email??'' }}</p>
        <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>{{ setting()->phone??'' }}</p>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp" style="animation-delay:240ms;">
        <h4 class="mb-4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary"
            style="border-color: rgba(255,255,255,.15)!important;">Quick Links</h4>
        <div class="d-flex flex-column justify-content-start">
          <a class="mb-2 text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>Home
          </a>
          <a class="mb-2 text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>About Us
          </a>
          <a class="text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>Contact Us
          </a>
        </div>
      </div>

      <!-- Popular Links -->
      <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp" style="animation-delay:360ms;">
        <h4 class="mb-4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary"
            style="border-color: rgba(255,255,255,.15)!important;">Popular Links</h4>
        <div class="d-flex flex-column justify-content-start">
          <a class="mb-2 text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>Home
          </a>
          <a class="mb-2 text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>About Us
          </a>
          <a class="text-light" href="#" style="text-decoration:none; transition:color .2s;">
            <i class="fa fa-angle-right me-2 text-primary"></i>Contact Us
          </a>
        </div>
      </div>

      <!-- Newsletter & Social -->
      <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp" style="animation-delay:480ms;">
        <h4 class="mb-4 d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary"
            style="border-color: rgba(255,255,255,.15)!important;">Newsletter</h4>
        <form action="">
          <div class="input-group" style="border-radius:999px; overflow:hidden; box-shadow:0 8px 22px rgba(0,0,0,.25);">
            <input type="email" class="p-3 border-0 form-control" placeholder="Your Email Address"
                   style="background:#f3f6fb;">
            <button class="btn btn-primary" style="font-weight:600;">Sign Up</button>
          </div>
        </form>
        <h6 class="mt-4 mb-3 text-primary text-uppercase">Follow Us</h6>
        <div class="d-flex">
          <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2"
             href="{{ setting()->twitter??'' }}" aria-label="Twitter"
             style="box-shadow: 0 8px 18px rgba(13,110,253,.35);"><i class="fab fa-twitter"></i></a>
          <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2"
             href="{{ setting()->facebook??'' }}" aria-label="Facebook"
             style="box-shadow: 0 8px 18px rgba(13,110,253,.35);"><i class="fab fa-facebook-f"></i></a>
          <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2"
             href="{{ setting()->linkedin??'' }}" aria-label="LinkedIn"
             style="box-shadow: 0 8px 18px rgba(13,110,253,.35);"><i class="fab fa-linkedin-in"></i></a>
          <a class="btn btn-lg btn-primary btn-lg-square rounded-circle"
             href="{{ setting()->instagram??'' }}" aria-label="Instagram"
             style="box-shadow: 0 8px 18px rgba(13,110,253,.35);"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Bottom Bar -->
<div class="py-4 container-fluid bg-dark text-light border-top border-secondary animate__animated animate__fadeInUp" style="
  background:#0a1d33;">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="text-center col-md-6 text-md-start">
        <p class="mb-md-0" style="color:#c9d6e2;">
          &copy; <a class="text-primary" href="{{route('website')}}" style="text-decoration:none;">Psychnee</a>. All Rights Reserved.
        </p>
      </div>
      <div class="text-center col-md-6 text-md-end">
        <p class="mb-0" style="color:#c9d6e2;">
          Developed By <a class="text-primary" href="{{route('website')}}" style="text-decoration:none;">Psychnee</a>
        </p>
      </div>
    </div>
  </div>
</div>
<!-- Footer End -->

<!-- Small hover polish -->
<style>
  .bg-dark a.text-light:hover { color:#9ec5ff !important; }
  .btn.btn-primary.btn-lg-square:hover { transform: translateY(-2px); }
</style>
