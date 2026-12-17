@section('seo')
    @include('frontend.seo', [
        'name' => $service_page->seo_title ?? '',
        'title' => $service_page->seo_title ?? $service_page->title,
        'description' => $service_page->meta_description ?? '',
        'keyword' => $service_page->meta_keywords ?? '',
        'schema' => $service_page->seo_schema ?? '',
        'created_at' => $service_page->created_at,
        'updated_at' => $service_page->updated_at,
    ])
@endsection
@extends('layouts.frontend.master')

@section('content')

<!-- =========================================
     SERVICE PAGE HERO
========================================= -->


<section class="about-page-hero"
    style="
        min-height: 330px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(
                90deg,
                rgba(38, 22, 15, .82),
                rgba(38, 22, 15, .42)
            ),
            url('{{ asset('frontend/assets/image/bg.jpg') }}');
        background-size: cover;
        background-position: center;
    ">

    <div class="container">

        <div class="service-hero-content">

            <div class="service-small-title">
                <span></span>
                <p>Our Services</p>
            </div>

            <h1>
                Comfort,
                <span>Convenience & Care</span>
            </h1>

            <p>
                From comfortable rooms and delicious food to convenient
                services, we are here to make your stay easy, relaxing
                and memorable.
            </p>

            <div class="service-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="ri-arrow-right-line"></i>
                <span>Services</span>
            </div>

        </div>

    </div>

</section>


<!-- =========================================
     INTRODUCTION
========================================= -->

<section class="service-intro-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- Image -->

            <div class="col-lg-6">

                <div class="service-intro-image">

                    <img
                        src="{{ asset($what_we_offer->image_1) }}"
                        alt="Hotel Tirupati Services"
                    >

                    <div class="service-image-note">
                        <i class="ri-heart-3-fill"></i>

                        <div>
                            <strong>Made For You</strong>
                            <small>Comfort • Care • Hospitality</small>
                        </div>
                    </div>

                </div>

            </div>


            <!-- Content -->

            <div class="col-lg-6">

                <div class="service-intro-content">

                    <div class="service-section-label">

                        <span></span>

                        <p>{{$what_we_offer->title}}</p>

                    </div>

                    <h2>
                        Everything You Need
                        <span>For A Comfortable Stay</span>
                    </h2>

                    {!! $what_we_offer->description !!}

                    <a href="{{ route('frontend.contact') }}"
                       class="service-orange-btn">

                        Contact Us

                        <i class="ri-arrow-right-line"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     OUR SERVICES
========================================= -->

<section class="hotel-services-section">

    <div class="container">

        <div class="text-center service-section-heading">

            <div class="service-section-label justify-content-center">

                <span></span>

                <p>Our Services</p>

            </div>

            <h2>
                Designed Around Your Comfort
            </h2>

            <p>
                Thoughtful services to make every moment of your stay
                simple, comfortable and enjoyable.
            </p>

        </div>


        <div class="row g-4 mt-4">

            @foreach ($services as $service)
        
                <div class="col-lg-4 col-md-6">
        
                    <div class="hotel-service-card">
        
                        <div class="service-card-icon">
                            <img src="{{ asset($service->image) }}"
                                alt="{{ $service->title }}">
                        </div>
        
                        <h4>{{ $service->title }}</h4>
        
                        <p>
                            {{ $service->short_description }}
                        </p>
        
                        <a href="#">
                            Learn More
                            <i class="ri-arrow-right-line"></i>
                        </a>
        
                    </div>
        
                </div>
        
            @endforeach
        
        </div>

    </div>

</section>


<!-- =========================================
     FEATURED SERVICE
========================================= -->

<section class="service-feature-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- Content -->

            <div class="col-lg-6">

                <div class="service-feature-content">

                    <div class="service-section-label">

                        <span></span>

                        <p>{{ $delicious_dining->title }}</p>

                    </div>

                    <h2>
                        Taste The Best
                        <span>At Our Restaurant</span>
                    </h2>

                    <p>
                       {{$delicious_dining->short_description}}
                    </p>

                    <div class="service-food-points">

                        <div>
                            <i class="ri-restaurant-line"></i>
                            <span>Fresh Ingredients</span>
                        </div>

                        <div>
                            <i class="ri-leaf-line"></i>
                            <span>Local Flavors</span>
                        </div>

                        <div>
                            <i class="ri-heart-3-line"></i>
                            <span>Made With Care</span>
                        </div>

                    </div>

                    <a href="#"
                       class="service-orange-btn">

                        View Full Menu

                        <i class="ri-arrow-right-line"></i>

                    </a>

                </div>

            </div>


            <!-- Image -->

            <div class="col-lg-6">

                <div class="service-feature-image">

                    <img
                        src="{{ asset($delicious_dining->image_1) }}"
                        alt="Hotel Restaurant"
                    >

                    <div class="food-floating-card">

                        <i class="ri-restaurant-2-fill"></i>

                        <div>
                            <strong>Fresh & Delicious</strong>
                            <small>Local & Continental Cuisine</small>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     SERVICE BENEFITS
========================================= -->

<section class="service-benefits-section">

    <div class="container">

        <div class="text-center service-section-heading">

            <div class="service-section-label justify-content-center">

                <span></span>

                <p>Why Our Services</p>

            </div>

            <h2>
                Your Comfort Comes First
            </h2>

            <p>
                We focus on the little details that make your stay
                feel special.
            </p>

        </div>


        <div class="row g-4 mt-4">

            <div class="col-lg-4 col-md-6">

                <div class="service-benefit-card">

                    <div class="benefit-number">
                        01
                    </div>

                    <h4>Friendly Hospitality</h4>

                    <p>
                        Our team is always ready to welcome you with
                        warmth and assist whenever you need us.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-benefit-card">

                    <div class="benefit-number">
                        02
                    </div>

                    <h4>Reliable Service</h4>

                    <p>
                        We pay attention to every detail so your stay
                        remains smooth and stress-free.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-benefit-card">

                    <div class="benefit-number">
                        03
                    </div>

                    <h4>Guest Satisfaction</h4>

                    <p>
                        Your comfort and satisfaction are at the heart
                        of everything we do.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     CTA
========================================= -->

<section class="service-cta-section">

    <div class="container">

        <div class="service-cta-content">

            <div>

                <div class="service-section-label">

                    <span></span>

                    <p>Your Journey Starts Here</p>

                </div>

                <h2>
                    Let Us Make Your Stay Special
                </h2>

                <p>
                    Relax, enjoy and experience warm hospitality
                    at The Hotel Tirupati.
                </p>
            </div>
            <div class="service-cta-buttons">
                <a href=""
                   class="service-orange-btn">

                    Explore Rooms

                    <i class="ri-arrow-right-line"></i>

                </a>
                <a href="{{ route('frontend.contact') }}"
                   class="service-outline-btn">

                    Contact Us
                </a>
            </div>

        </div>

    </div>

</section>

@endsection