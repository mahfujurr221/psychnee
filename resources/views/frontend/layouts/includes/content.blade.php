@extends('frontend.layouts.master')
@section('content')
<!-- Hero Start -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        @foreach($banners as $key => $banner)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="container-fluid hero-header animate__animated animate__fadeIn" style="
                background: url('{{ asset('backend/assets/images/banners/' . $banner->image) }}') 
                            center center / cover no-repeat;
                padding: 6rem 0;
                min-height: 65vh; 
                position: relative;
                border-bottom-left-radius: 30px;
                border-bottom-right-radius: 30px;
            ">
                <!-- Overlay -->
                <div style="
                    background: rgba(0, 60, 90, 0.55);
                    position: absolute;
                    top: 0; left: 0; right: 0; bottom: 0;
                    border-bottom-left-radius: 30px;
                    border-bottom-right-radius: 30px;
                "></div>

                <div class="container py-5 position-relative" style="z-index: 2;">
                    <div class="row justify-content-center align-items-center">
                        <div class="text-center col-lg-8">

                             <!-- Main Title -->
                            @if($banner->title)
                                <h1 class="mb-4 display-4 fw-bold animate__animated animate__fadeInUp" style="color: #ffffff;">
                                    {{ $banner->title }}
                                </h1>
                            @endif
                            
                            <!-- Small Title -->
                            @if($banner->small_title)
                                <h5 class="px-3 py-2 mb-3 d-inline-block text-uppercase animate__animated animate__fadeInDown" style="
                                    background-color: rgba(255, 255, 255, 0.25);
                                    border-radius: 20px;
                                    color: #ffffff;
                                    font-weight: 600;
                                    letter-spacing: 1px;
                                    font-size: 16px;
                                ">
                                    {{ $banner->small_title }}
                                </h5>
                            @endif

                           

                            <!-- Buttons -->
                            {{-- <div class="gap-3 mt-4 d-flex justify-content-center animate__animated animate__zoomIn animate__delay-1s"> --}}
                            <div class="gap-3 mt-4 d-flex justify-content-center">

                                <a href="{{ route('front.appointment') }}" class="px-4 py-3 btn btn-primary rounded-pill" style="
                                       background-color: #ffb703;
                                       border-color: #ffb703;
                                       color: #000;
                                       font-weight: 600;
                                       transition: 0.3s;
                                   ">
                                    Book Your First Session
                                </a>

                                <a href="{{ route('front.doctor') }}" class="px-4 py-3 btn rounded-pill" style="
                                       background-color: #ffffff;
                                       color: #0077b6;
                                       font-weight: 600;
                                       border: 2px solid #0077b6;
                                       transition: 0.3s;
                                   ">
                                    Get Started
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<!-- Hero End -->


<!-- About Start -->
<div class="container-fluid animate__animated animate__fadeInUp">
    <div class="container">
        <div class="row gx-5 align-items-center">
            <!-- About Image -->
            <div class="col-lg-5 mb-lg-0 animate__animated animate__zoomIn" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="rounded shadow-lg position-absolute w-100 h-100"
                        src="{{asset('uploads/aboutus.jpg')}}"
                        style="object-fit: cover; border-radius: 20px;">
                </div>
            </div>

            <!-- About Content -->
            <div class="col-lg-7 animate__animated animate__fadeInRight">
                <div class="mb-4">
                    <h5
                        class="d-inline-block text-primary text-uppercase border-bottom border-5 animate__animated animate__fadeInDown">
                        {{$aboutUs->title ?? ''}}
                    </h5>
                    {{-- <h1 class="display-4 fw-bold animate__animated animate__fadeInUp animate__delay-1s">
                        {{$aboutUs->title ?? ''}}
                    </h1> --}}
                </div>

                <div class="animate__animated animate__fadeInUp animate__delay-1s">
                    {!! $aboutUs->description ?? '' !!}
                </div>

            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Services Start -->
{{-- <div class="py-5 container-fluid">
    <div class="container">
        <div class="mx-auto mb-5 text-center" style="max-width: 500px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Services</h5>
            <h1 class="display-4">Excellent Medical Services</h1>
        </div>
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-user-md"></i>
                    </div>
                    <h4 class="mb-3">Emergency Care</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-procedures"></i>
                    </div>
                    <h4 class="mb-3">Operation & Surgery</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-stethoscope"></i>
                    </div>
                    <h4 class="mb-3">Outdoor Checkup</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-ambulance"></i>
                    </div>
                    <h4 class="mb-3">Ambulance Service</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-pills"></i>
                    </div>
                    <h4 class="mb-3">Medicine & Pharmacy</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div
                    class="text-center rounded service-item bg-light d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-4 service-icon">
                        <i class="text-white fa fa-2x fa-microscope"></i>
                    </div>
                    <h4 class="mb-3">Blood Testing</h4>
                    <p class="m-0">Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr
                        dolor amet sit</p>
                    <a class="btn btn-lg btn-primary rounded-pill" href="">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- Services End -->

<!-- Services Section Start -->
<div class="py-5 container-fluid" style="background-color: #f8faff;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="mb-5 text-center col-lg-8 animate__animated animate__fadeInDown">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 2px;">Our Services</h5>
                <h2 class="display-5 fw-bold" style="color: #1a2e46;">
                    Supporting Your Mind, Body & Well-being
                </h2>
                <p class="mt-3 text-muted" style="max-width: 650px; margin: 0 auto;">
                    At <strong>Psychnee</strong>, we bring together expert psychiatrists, psychologists,
                    and nutritionists to provide comprehensive care tailored to you.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Psychiatry -->
            <div class="col-md-4">
                <div class="p-4 text-center rounded shadow animate__animated animate__zoomIn animate__delay-1s service-card"
                    style="background: #fff; border-top: 4px solid #007bff; transition: all 0.3s ease;">
                    <i class="mb-3 fa fa-brain fa-3x" style="color: #007bff;"></i>
                    <h4 class="fw-bold" style="color: #007bff;">Psychiatry</h4>
                    <p class="text-muted">Evidence-based treatment & diagnosis</p>
                    <a href="#" class="px-4 py-2 btn rounded-pill" style="border-color: #007bff; color: #007bff;">Learn More</a>
                </div>
            </div>

            <!-- Psychology -->
            <div class="col-md-4">
                <div class="p-4 text-center rounded shadow animate__animated animate__zoomIn animate__delay-2s service-card"
                    style="background: #fff; border-top: 4px solid #6f42c1; transition: all 0.3s ease;">
                    <i class="mb-3 fa fa-user-friends fa-3x" style="color: #6f42c1;"></i>
                    <h4 class="fw-bold" style="color: #6f42c1;">Psychology</h4>
                    <p class="text-muted">Therapy for individuals, couples, and families</p>
                    <a href="#" class="px-4 py-2 btn rounded-pill" style="border-color: #6f42c1; color: #6f42c1;">Learn More</a>
                </div>
            </div>

            <!-- Nutrition -->
            <div class="col-md-4">
                <div class="p-4 text-center rounded shadow animate__animated animate__zoomIn animate__delay-3s service-card"
                    style="background: #fff; border-top: 4px solid #28a745; transition: all 0.3s ease;">
                    <i class="mb-3 fa fa-apple-alt fa-3x" style="color: #28a745;"></i>
                    <h4 class="fw-bold" style="color: #28a745;">Nutrition</h4>
                    <p class="text-muted">Dietary support for mental and physical wellness</p>
                    <a href="#" class="px-4 py-2 btn rounded-pill" style="border-color: #28a745; color: #28a745;">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section End -->

<!-- Team Start -->
<div class="py-5 container-fluid">
    <div class="container">
        <!-- Section Heading -->
        <div class="mx-auto mb-5 text-center animate__animated animate__fadeInDown" style="max-width: 500px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Our Experts</h5>
            <h1 class="display-4">Psychiatrists</h1>
        </div>

        <!-- Doctors Carousel -->
        <div class="owl-carousel team-carousel position-relative animate__animated animate__zoomIn">
            @foreach($doctors as $doctor)
            <div class="team-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="overflow-hidden rounded shadow-lg row g-0 bg-light">
                    <!-- Doctor Image -->
                    <div class="col-12 col-sm-5 h-100">
                        <img class="img-fluid h-100" src="{{ asset('backend/assets/images/users/'.$doctor->image) }}"
                            alt="{{$doctor->fullName()}}" style="object-fit: cover;">
                    </div>

                    <!-- Doctor Info -->
                    <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                        <div class="p-4 mt-auto">
                            <h3 class="animate__animated animate__fadeInUp animate__delay-1s">
                                {{$doctor->fullName()}}
                            </h3>
                            <p class="m-0 animate__animated animate__fadeIn animate__delay-1s">
                                {{$doctor->doctorInfo->speciality ?? ''}}
                            </p>
                            
                            {{-- <p class="m-0 animate__animated animate__fadeIn animate__delay-1s">
                                {{$doctor->doctorInfo->department->name ?? ''}}
                            </p> --}}

                            <h6
                                class="mb-4 fw-normal fst-italic text-primary animate__animated animate__fadeIn animate__delay-1s">
                                {{$doctor->doctorInfo->designation->name ?? ''}}
                            </h6>
                            
                        </div>

                        <!-- Buttons -->
                        <div
                            class="p-4 mt-auto d-flex border-top animate__animated animate__fadeInUp animate__delay-2s">
                            <a class="btn btn-primary me-3" href="#">View Profile</a>
                            <a class="btn btn-outline-primary" href="#">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Appointment Start -->
<div class="py-5 my-5 container-fluid bg-primary animate__animated animate__fadeIn" style="
  position: relative;
  border-radius: 24px;
  overflow: hidden;
">
    <!-- soft gradient overlay -->
    <div style="
    position:absolute; inset:0;
    background: radial-gradient(1200px 600px at 85% -10%, rgba(255,255,255,0.25) 0%, rgba(255,255,255,0) 60%),
                linear-gradient(135deg, rgba(255,255,255,0.10), rgba(0,0,0,0.12));
    pointer-events:none;
  "></div>

    <div class="container py-5 position-relative" style="z-index:1;">
        <div class="row gx-5 align-items-center">

            <div class="col-lg-12">

                <!-- Heading -->
                <div class="mb-4">
                    <h5 class="text-white d-inline-block text-uppercase border-bottom border-5 animate__animated animate__fadeInDown"
                        style="letter-spacing:1.5px;">
                        Appointment
                    </h5>
                    <h1 class="display-4 animate__animated animate__fadeInUp animate__delay-300ms"
                        style="color:#ffffff; font-weight:800;">
                        Make An Appointment For Your Family
                    </h1>
                </div>

                <!-- Subtext -->
                <p class="mb-4 text-white animate__animated animate__fadeIn animate__delay-500ms"
                    style="max-width: 900px; line-height:1.8;">
                    Make an appointment for your family today and experience the best in healthcare.

                </p>

                <!-- Quick badges -->
                <div class="flex-wrap gap-2 mb-4 d-flex animate__animated animate__fadeInUp animate__delay-700ms">
                    <span class="badge rounded-pill"
                        style="background:rgba(255,255,255,.18); color:#fff; padding:.6rem 1rem; font-weight:600;">Video
                        & In-Person</span>
                    <span class="badge rounded-pill"
                        style="background:rgba(255,255,255,.18); color:#fff; padding:.6rem 1rem; font-weight:600;">Same-Day
                        Slots</span>
                    <span class="badge rounded-pill"
                        style="background:rgba(255,255,255,.18); color:#fff; padding:.6rem 1rem; font-weight:600;">Secure
                        & Private</span>
                    <span class="badge rounded-pill"
                        style="background:rgba(255,255,255,.18); color:#fff; padding:.6rem 1rem; font-weight:600;">Family-Friendly</span>
                </div>

                <!-- CTA buttons -->
                <div
                    class="flex-wrap gap-3 d-flex align-items-center animate__animated animate__zoomIn animate__delay-900ms">
                    <a class="px-5 py-3 btn btn-dark rounded-pill" href="{{ route('front.doctor') }}"
                        style="
              font-weight:700; letter-spacing:.2px; box-shadow:0 8px 20px rgba(0,0,0,.2); transition:transform .2s ease, box-shadow .2s ease;">
                        Find Doctor
                    </a>
                    <a class="px-5 py-3 btn btn-outline-light rounded-pill" href="#"
                        style="
              font-weight:700; letter-spacing:.2px; border-width:2px; backdrop-filter: blur(2px); transition:transform .2s ease, box-shadow .2s ease;">
                        Read More
                    </a>
                </div>

            </div>

            <!-- Optional decorative right blob (pure CSS) -->
            <div aria-hidden="true" class="d-none d-lg-block" style="
          position:absolute; right:-80px; bottom:-80px; width:340px; height:340px; border-radius:50%;
          background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.35), rgba(255,255,255,0) 60%);
          filter: blur(2px);">
            </div>

        </div>
    </div>

    <!-- Bottom wave divider -->
    <div aria-hidden="true" style="position:absolute; left:0; right:0; bottom:-1px; line-height:0;">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" style="display:block; width:100%; height:70px;">
            <path d="M0,64 C240,96 480,0 720,24 C960,48 1200,112 1440,64 L1440,120 L0,120 Z" fill="#fff" opacity="0.95">
            </path>
        </svg>
    </div>
</div>
<!-- Appointment End -->


<!-- Appointment End -->
<section class="py-5 bg-light animate__animated animate__fadeIn" id="testimonials">
    <div class="container">
        <!-- Section Heading -->
        <div class="mb-5 text-center animate__animated animate__fadeInDown">
            {{-- <h2 class="fw-bold">What Our patient Say</h2> --}}
            <h2 class="fw-bold">Case Stories</h2>
            <p class="text-muted">Real experiences from people who trusted us with their mental and physical wellness.
            </p>
        </div>

        <!-- Testimonials Row -->
        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-4">
                <div
                    class="p-4 border-0 shadow-sm card rounded-4 h-100 animate__animated animate__fadeInUp animate__delay-200ms">
                    <div class="mb-3 d-flex align-items-center">
                        <img src="{{ asset('uploads/avatar1.jpg') }}" alt="Client" class="rounded-circle me-3"
                            width="60" height="60">
                        <div>
                            <h6 class="mb-0">Sarah Ahmed</h6>
                            <small class="text-muted">Psychology Client</small>
                        </div>
                    </div>
                    <p class="fst-italic">“The therapy sessions completely changed my life. I feel stronger, happier,
                        and more confident!”</p>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-4">
                <div
                    class="p-4 border-0 shadow-sm card rounded-4 h-100 animate__animated animate__fadeInUp animate__delay-400ms">
                    <div class="mb-3 d-flex align-items-center">
                        <img src="{{ asset('uploads/avatar2.jpg') }}" alt="Client" class="rounded-circle me-3"
                            width="60" height="60">
                        <div>
                            <h6 class="mb-0">Dr. Mahir Khan</h6>
                            <small class="text-muted">Psychiatry Client</small>
                        </div>
                    </div>
                    <p class="fst-italic">“The treatment plan was personalized and effective. I finally have control
                        over my mental health.”</p>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-4">
                <div
                    class="p-4 border-0 shadow-sm card rounded-4 h-100 animate__animated animate__fadeInUp animate__delay-600ms">
                    <div class="mb-3 d-flex align-items-center">
                        <img src="{{ asset('uploads/avatar3.jpg') }}" alt="Client" class="rounded-circle me-3"
                            width="60" height="60">
                        <div>
                            <h6 class="mb-0">Maya Rahman</h6>
                            <small class="text-muted">Nutrition Client</small>
                        </div>
                    </div>
                    <p class="fst-italic">“The nutrition guidance helped me lose weight and improve my overall wellness.
                        Highly recommended!”</p>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Testimonial Start -->
{{-- <div class="py-5 container-fluid" style="background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);">
    <div class="container">
        <!-- Heading -->
        <div class="mx-auto mb-5 text-center animate__animated animate__fadeInDown" style="max-width: 560px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Testimonial</h5>
            <h1 class="display-5" style="color:#1a2e46;">Patients Say About Our Services</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="owl-carousel testimonial-carousel position-relative animate__animated animate__zoomIn">

                    <!-- Item 1 -->
                    <div class="text-center testimonial-item animate__animated animate__fadeInUp animate__delay-200ms">
                        <div class="mb-4 position-relative">
                            <img class="mx-auto shadow img-fluid rounded-circle"
                                src="{{asset('frontend')}}/img/testimonial-1.jpg" alt=""
                                style="width:120px; height:120px; object-fit:cover;">
                            <div class="bg-white shadow-sm position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 58px; height: 58px;">
                                <i class="fa fa-quote-left fa-2x text-primary"></i>
                            </div>
                        </div>

                        <div class="mx-auto" style="max-width: 720px;">
                            <div
                                style="background:#fff; border-radius:20px; padding:28px; box-shadow:0 12px 30px rgba(0,0,0,.08);">
                                <p class="fs-5 fw-normal" style="color:#4b5a6b; line-height:1.8;">

                                </p>
                                <hr class="mx-auto" style="width:80px; opacity:.25;">
                                <h3 class="mb-0" style="color:#1a2e46;">Patient Name</h3>
                                <h6 class="mb-2 fw-normal text-primary">Profession</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="text-center testimonial-item animate__animated animate__fadeInUp animate__delay-400ms">
                        <div class="mb-4 position-relative">
                            <img class="mx-auto shadow img-fluid rounded-circle"
                                src="{{asset('frontend')}}/img/testimonial-2.jpg" alt=""
                                style="width:120px; height:120px; object-fit:cover;">
                            <div class="bg-white shadow-sm position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 58px; height: 58px;">
                                <i class="fa fa-quote-left fa-2x text-primary"></i>
                            </div>
                        </div>

                        <div class="mx-auto" style="max-width: 720px;">
                            <div
                                style="background:#fff; border-radius:20px; padding:28px; box-shadow:0 12px 30px rgba(0,0,0,.08);">
                                <p class="fs-5 fw-normal" style="color:#4b5a6b; line-height:1.8;">
                                    “Erat dolor rebum sit ipsum. Eirmod tempor et justo dolor et stet lorem kasd labore
                                    dolore ipsum.”
                                </p>
                                <hr class="mx-auto" style="width:80px; opacity:.25;">
                                <h3 class="mb-0" style="color:#1a2e46;">Patient Name</h3>
                                <h6 class="mb-2 fw-normal text-primary">Profession</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="text-center testimonial-item animate__animated animate__fadeInUp animate__delay-600ms">
                        <div class="mb-4 position-relative">
                            <img class="mx-auto shadow img-fluid rounded-circle"
                                src="{{asset('frontend')}}/img/testimonial-3.jpg" alt=""
                                style="width:120px; height:120px; object-fit:cover;">
                            <div class="bg-white shadow-sm position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 58px; height: 58px;">
                                <i class="fa fa-quote-left fa-2x text-primary"></i>
                            </div>
                        </div>

                        <div class="mx-auto" style="max-width: 720px;">
                            <div
                                style="background:#fff; border-radius:20px; padding:28px; box-shadow:0 12px 30px rgba(0,0,0,.08);">
                                <p class="fs-5 fw-normal" style="color:#4b5a6b; line-height:1.8;">
                                    “Nonumy et labore et tempor diam tempor erat. Sea dolore sanctus sed et. Takimata
                                    sanctus sed.”
                                </p>
                                <hr class="mx-auto" style="width:80px; opacity:.25;">
                                <h3 class="mb-0" style="color:#1a2e46;">Patient Name</h3>
                                <h6 class="mb-2 fw-normal text-primary">Profession</h6>
                            </div>
                        </div>
                    </div>

                </div> <!-- /.owl-carousel -->
            </div>
        </div>
    </div>
</div> --}}
<!-- Testimonial End -->

<!-- Blog End -->
@endsection

@push('styles')
<style>
    .aos-hidden {
        opacity: 0;
    }

    .aos-visible {
        opacity: 1;
    }
</style>
<style>
    .testimonial-item .rounded-circle {
        transition: transform .3s ease;
    }

    .testimonial-item:hover .rounded-circle {
        transform: translateY(-2px);
    }
</style>
<!-- Tiny hover polish (inline) -->
<style>
    .btn.btn-dark:hover,
    .btn.btn-outline-light:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(0, 0, 0, .25);
    }
</style>

@endpush
@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $('.testimonial-carousel').owlCarousel) {
      $('.testimonial-carousel').owlCarousel({
        loop: true,
        margin: 24,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        smartSpeed: 700,
        items: 1
      });
    }
  });
</script>

@endpush