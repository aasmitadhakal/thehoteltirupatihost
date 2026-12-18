@section('seo')
    @include('frontend.seo', [
        'name' => $blog_page->seo_title ?? '',
        'title' => $blog_page->seo_title ?? $blog_page->title,
        'description' => $blog_page->meta_description ?? '',
        'keyword' => $blog_page->meta_keywords ?? '',
        'schema' => $blog_page->seo_schema ?? '',
        'created_at' => $blog_page->created_at,
        'updated_at' => $blog_page->updated_at,
    ])
@endsection
@extends('layouts.frontend.master')

@section('content')

{{-- =========================================
    BLOG HERO
========================================= --}}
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

        <div class="blog-hero-content">

            <div class="blog-small-title">
                <span></span>
                <p>Our Blog</p>
            </div>

            <h1>
                Stories, Travel &
                <span>Hospitality</span>
            </h1>

            <p>
                Discover travel inspiration, local attractions,
                food experiences and stories from The Hotel Tirupati.
            </p>

            <div class="blog-breadcrumb">

                <a href="{{ url('/') }}">
                    Home
                </a>

                <i class="ri-arrow-right-line"></i>

                <span>
                    Blog
                </span>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
    FEATURED BLOG
========================================= --}}
<section class="featured-blog-section">

    <div class="container">

        <div class="row align-items-center g-5">

            {{-- IMAGE --}}
            <div class="col-lg-6">

                <div class="featured-blog-image">

                    <img
                        src="{{ asset('frontend/assets/image/blog1.jpg') }}"
                        alt="Discover Nepal"
                    >

                    <span class="featured-blog-tag">
                        Featured
                    </span>

                </div>

            </div>


            {{-- CONTENT --}}
            <div class="col-lg-6">

                <div class="featured-blog-content">

                    <div class="blog-section-label">

                        <span></span>

                        <p>Featured Story</p>

                    </div>

                    <h2>
                        Discover the Beauty
                        <span>of Nepal</span>
                    </h2>

                    <div class="blog-meta">

                        <span>
                            <i class="ri-calendar-line"></i>
                            September 20, 2026
                        </span>

                        <span>
                            <i class="ri-user-line"></i>
                            Hotel Tirupati
                        </span>

                    </div>

                    <p>
                        Nepal is a country filled with beautiful
                        mountains, ancient temples, peaceful
                        landscapes and warm-hearted people.
                        Whether you are visiting for adventure,
                        culture or relaxation, Nepal has something
                        special for everyone.
                    </p>

                    <p>
                        Make The Hotel Tirupati your comfortable
                        base while discovering the beauty and
                        culture around you.
                    </p>
                    <a href="#" class="blog-read-btn">
                        Read More
                        <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- =========================================
    BLOG LIST
========================================= --}}
<section class="hotel-blog-section">

    <div class="container">

        <div class="blog-heading">

            <div class="blog-section-label justify-content-center">

                <span></span>

                <p>Latest Stories</p>

            </div>

            <h2>
                Explore Our
                <span>Latest Blogs</span>
            </h2>

            <p>
                Helpful travel tips, local experiences and
                stories to make your journey more memorable.
            </p>

        </div>


        <div class="row g-4 mt-4">

            @forelse($blog as $blog)
        
                <div class="col-lg-4 col-md-6">
        
                    <article class="blog-card">
        
                        <div class="blog-card-image">
        
                            <img
                                src="{{ asset($blog->image) }}"
                                alt="{{ $blog->title }}"
                            >
        
                            <span class="blog-category">
                                {{ $blog->category }}
                            </span>
        
                        </div>
        
                        <div class="blog-card-content">
        
                            <div class="blog-card-meta">
        
                                <span>
                                    <i class="ri-calendar-line"></i>
                                    {{ $blog->created_at->format('M d, Y') }}
                                </span>
        
                                <span>
                                    <i class="ri-time-line"></i>
                                    {{ $blog->read_time ?? '5' }} min read
                                </span>
        
                            </div>
        
                            <h3>
                                {{ $blog->title }}
                            </h3>
        
                            <p>
                                {{ Str::limit(strip_tags($blog->short_description), 120) }}
                            </p>
        
                            <a href=""
                               class="blog-card-link">
        
                                Read Article
                                <i class="ri-arrow-right-line"></i>
        
                            </a>
        
                        </div>
        
                    </article>
        
                </div>
        
            @empty
        
                <div class="col-12 text-center">
                    <p>No blogs available at the moment.</p>
                </div>
        
            @endforelse
        
        </div>
        

    </div>

</section>


{{-- =========================================
    TRAVEL TIP SECTION
========================================= --}}
<section class="travel-tip-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="travel-tip-content">

                    <div class="blog-section-label">

                        <span></span>

                        <p>Travel Tips</p>

                    </div>

                    <h2>
                        Travel More.
                        <span>Worry Less.</span>
                    </h2>

                    <p>
                        A good trip begins with good planning.
                        From choosing the right accommodation
                        to discovering local attractions, a few
                        simple tips can make your journey easier
                        and more enjoyable.
                    </p>

                    <div class="travel-tips-list">

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Plan your itinerary</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Explore local food</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Discover local attractions</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Choose comfortable accommodation</span>
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="travel-tip-image">

                    <img
                        src="{{ asset('frontend/assets/image/blog5.jpg') }}"
                        alt="Nepal Travel"
                    >

                    <div class="travel-tip-note">

                        <i class="ri-map-pin-heart-line"></i>

                        <div>
                            <strong>Explore Nepal</strong>
                            <small>Create memories that last forever</small>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
    CTA
========================================= --}}
<section class="blog-cta-section">

    <div class="container">

        <div class="blog-cta-content">

            <div>

                <div class="blog-section-label">

                    <span></span>

                    <p>Your Journey Starts Here</p>

                </div>

                <h2>
                    Stay With Us & Explore Nepal
                </h2>

                <p>
                    Relax, explore and create wonderful memories
                    at The Hotel Tirupati.
                </p>

            </div>


            <div class="blog-cta-buttons">

                <a
                    href=""
                    class="blog-orange-btn"
                >
                    Explore Rooms
                    <i class="ri-arrow-right-line"></i>
                </a>

                <a
                    href="{{ route('frontend.contact') }}"
                    class="blog-outline-btn"
                >
                    Contact Us
                </a>

            </div>

        </div>

    </div>

</section>

@endsection
