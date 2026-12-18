@extends('layouts.frontend.master')

@section('content')

{{-- =========================================
     MENU HERO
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

        <div class="menu-hero-content">

            <div class="menu-small-title">
                <span></span>
                <p>Our Food Menu</p>
            </div>

            <h1>
                Taste the
                <span>Best</span>
            </h1>

            <p>
                Enjoy delicious Nepali, local and continental dishes
                prepared with fresh ingredients and served with
                warmth and care.
            </p>

            <div class="menu-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="ri-arrow-right-line"></i>
                <span>Menu</span>
            </div>

        </div>

    </div>

</section>


{{-- =========================================
     MENU INTRO
========================================= --}}
<section class="menu-intro-section">

    <div class="container">

        <div class="row align-items-center g-5">

            {{-- IMAGE --}}
            <div class="col-lg-6">

                <div class="menu-intro-image">

                    <img
                        src="{{ asset($food_menu->image_1) }}"
                        alt="Hotel Tirupati Food"
                    >

                    <div class="menu-image-note">

                        <i class="ri-restaurant-line"></i>

                        <div>
                            <strong>Fresh & Delicious</strong>
                            <small>Prepared With Care</small>
                        </div>

                    </div>

                </div>

            </div>


            {{-- CONTENT --}}
            <div class="col-lg-6">

                <div class="menu-intro-content">

                    <div class="menu-section-label">
                        <span></span>
                        <p>{{$food_menu->title}}</p>
                    </div>

                    <h2>
                        Good Food,
                        <span>Good Mood</span>
                    </h2>

                    <p>
                        {{$food_menu->short_description}}
                    </p>

                  

                    <div class="menu-intro-features">

                        <div>
                            <i class="ri-restaurant-2-line"></i>
                            <span>Fresh Ingredients</span>
                        </div>

                        <div>
                            <i class="ri-heart-3-line"></i>
                            <span>Made With Care</span>
                        </div>

                        <div>
                            <i class="ri-leaf-line"></i>
                            <span>Authentic Flavors</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     MENU CATEGORY
========================================= --}}
<section class="hotel-menu-section">

    <div class="container">

        <div class="menu-section-heading">

            <div class="menu-section-label">
                <span></span>
                <p>Explore Our Menu</p>
            </div>

            <h2>
                Something Delicious
                <span>For Everyone</span>
            </h2>

            <p>
                Discover our selection of freshly prepared dishes,
                local favorites and refreshing beverages.
            </p>

        </div>


        {{-- CATEGORY BUTTONS --}}
        <div class="menu-category-tabs">

            <button type="button" class="active" data-filter="all">
                All
            </button>
        
            @foreach($menuTypes as $type)
                <button type="button" data-filter="{{ Str::slug($type) }}">
                    {{ $type }}
                </button>
            @endforeach
        
        </div>


        {{-- =====================================
             MENU CARDS
        ====================================== --}}
        <div class="row g-4 mt-3">

            <div class="row g-4 mt-3" id="menuItems">

                @forelse($menus as $menu)
            
                    <div class="col-lg-4 col-md-6 menu-item"
                         data-category="{{ Str::slug($menu->type ?? '') }}">
            
                        <div class="menu-food-card">
            
                            <div class="menu-food-image">
            
                                <img src="{{ asset($menu->image) }}"
                                     alt="{{ $menu->title }}">
            
                                <span class="menu-food-category">
                                    {{ $menu->type }}
                                </span>
            
                            </div>
            
                            <div class="menu-food-content">
            
                                <div class="menu-food-title">
                                    <h3>{{ $menu->title }}</h3>
            
                                    <strong>
                                        Rs. {{ number_format($menu->price) }}
                                    </strong>
                                </div>
            
                                <p>{{ $menu->short_description }}</p>
            
                            </div>
            
                        </div>
            
                    </div>
            
                @empty
            
                    <div class="col-12 text-center">
                        <p>No menu items available.</p>
                    </div>
            
                @endforelse
            
            </div>

        </div>

    </div>

</section>


{{-- =========================================
     CHEF / FOOD EXPERIENCE
========================================= --}}
{{-- <section class="food-experience-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="food-experience-image">

                    <img
                        src="{{ asset('frontend/assets/image/food.jpg') }}"
                        alt="Fresh Hotel Food"
                    >

                    <div class="food-experience-note">

                        <i class="ri-heart-3-fill"></i>

                        <div>
                            <strong>Made With Love</strong>
                            <small>Fresh • Tasty • Delicious</small>
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="food-experience-content">

                    <div class="menu-section-label">

                        <span></span>

                        <p>Our Food Promise</p>

                    </div>

                    <h2>
                        Fresh Food,
                        <span>Happy Guests</span>
                    </h2>

                    <p>
                        We carefully select fresh ingredients to
                        ensure every meal served at The Hotel
                        Tirupati is delicious and satisfying.
                    </p>

                    <p>
                        Whether you are enjoying a traditional Nepali
                        meal or your favorite continental dish, our
                        team prepares every plate with attention
                        and care.
                    </p>


                    <div class="food-promise-list">

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Fresh Ingredients</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Authentic Flavors</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Prepared With Care</span>
                        </div>

                        <div>
                            <i class="ri-checkbox-circle-fill"></i>
                            <span>Friendly Service</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section> --}}


{{-- =========================================
     CTA
========================================= --}}
<section class="menu-cta-section">

    <div class="container">

        <div class="menu-cta-content">

            <div>

                <div class="menu-section-label">

                    <span></span>

                    <p>Your Table Awaits</p>

                </div>

                <h2>
                    Come Taste The Goodness
                </h2>

                <p>
                    Enjoy delicious food, warm hospitality and
                    wonderful moments at The Hotel Tirupati.
                </p>

            </div>


            <div class="menu-cta-buttons">

                <a href="{{ route('frontend.contact') }}"
                   class="menu-orange-btn">

                    Contact Us

                    <i class="ri-arrow-right-line"></i>

                </a>

                <a href="{{ url('/') }}"
                   class="menu-outline-btn">

                    Back To Home

                </a>

            </div>

        </div>

    </div>

</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    
        const buttons = document.querySelectorAll('.menu-category-tabs button');
        const items = document.querySelectorAll('.menu-item');
    
        buttons.forEach(button => {
    
            button.addEventListener('click', function () {
    
                // Remove active class from all buttons
                buttons.forEach(btn => btn.classList.remove('active'));
    
                // Add active class to clicked button
                this.classList.add('active');
    
                const selectedCategory = this.dataset.filter;
    
                // Filter menu items
                items.forEach(item => {
    
                    const itemCategory = item.dataset.category;
    
                    if (
                        selectedCategory === 'all' ||
                        itemCategory === selectedCategory
                    ) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
    
                });
    
            });
    
        });
    
    });
    </script>
@endsection