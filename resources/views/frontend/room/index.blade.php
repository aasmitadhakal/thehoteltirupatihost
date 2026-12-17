@extends('layouts.frontend.master')

@section('content')
    {{-- =========================================
     ROOMS HERO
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

            <div class="rooms-hero-content">

                <div class="rooms-small-title">
                    <span></span>
                    <p>Our Rooms</p>
                </div>

                <h1>
                    Stay In
                    <span>Comfort</span>
                </h1>

                <p>
                    Relax in thoughtfully designed rooms with modern
                    comforts, warm hospitality and everything you need
                    for a pleasant stay.
                </p>

                <div class="rooms-breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="ri-arrow-right-line"></i>
                    <span>Rooms</span>
                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
     INTRO
========================================= --}}
    <section class="rooms-intro-section">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="rooms-intro-image">

                        <img src="{{ asset($stay_with_us->image_1) }}" alt="Comfortable Hotel Room">

                        <div class="rooms-image-note">

                            <i class="ri-hotel-bed-line"></i>

                            <div>
                                <strong>Comfortable Stay</strong>
                                <small>Relax • Rest • Enjoy</small>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="rooms-intro-content">

                        <div class="rooms-section-label">
                            <span></span>
                            <p>{{$stay_with_us->title}}</p>
                        </div>

                        <h2>
                            A Comfortable Place
                            <span>To Call Home</span>
                        </h2>

                        <p>
                          {{$stay_with_us->short_description}}
                        </p>
                        <div class="rooms-intro-features">

                            <div>
                                <i class="ri-wifi-line"></i>
                                <span>Free Wi-Fi</span>
                            </div>

                            <div>
                                <i class="ri-air-conditioning-line"></i>
                                <span>Air Conditioning</span>
                            </div>

                            <div>
                                <i class="ri-tv-line"></i>
                                <span>Smart TV</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
     ROOM LIST
========================================= --}}
    <section class="hotel-rooms-section">

        <div class="container">

            <div class="rooms-section-heading">

                <div class="rooms-section-label">
                    <span></span>
                    <p>Choose Your Room</p>
                </div>

                <h2>
                    Find Your Perfect Stay
                </h2>

                <p>
                    Comfortable rooms designed for relaxing nights
                    and memorable stays.
                </p>
            </div>

            <div class="row g-4 mt-4">

                @foreach ($rooms as $room)
                    <div class="col-lg-4 col-md-6">

                        <div class="hotel-room-card">

                            <div class="room-card-image">

                                <img src="{{ asset($room->image) }}" alt="{{ $room->title }}">

                                <span class="room-type-badge">
                                    {{ $room->field1 }}
                                </span>

                            </div>

                            <div class="room-card-content">

                                <h3>{{ $room->title }}</h3>

                                <p class="room-short-description">
                                    {{ $room->short_description }}
                                </p>

                                <div class="room-details">

                                    <span>
                                        <i class="ri-user-line"></i>
                                        {{ $room->capacity }} Guests
                                    </span>

                                    <span>
                                        <i class="ri-hotel-bed-line"></i>
                                        {{ $room->beds }} Beds
                                    </span>

                                    <span>
                                        <i class="ri-snowflake-line"></i>
                                        {{ $room->field2 }}
                                    </span>

                                </div>

                                <div class="room-card-bottom">

                                    <div class="room-price">

                                        <strong>
                                            ${{ $room->price }}
                                        </strong>

                                        <span>/ night</span>

                                    </div>

                                    <a href="{{ url('room-details/' . $room->slug) }}" class="room-book-btn">

                                        Book Now

                                        <i class="ri-arrow-right-line"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>
    </section>
    {{-- =========================================
     ROOM FACILITIES
========================================= --}}
    <section class="room-facilities-section">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="room-facilities-content">

                        <div class="rooms-section-label">

                            <span></span>

                            <p>{{$room_facilities->title}}</p>

                        </div>

                        <h2>
                            Everything You Need
                            <span>For A Relaxing Stay</span>
                        </h2>

                        <p>
                            {{$room_facilities->short_description}}
                        </p>


                        <div class="facilities-grid">

                            <div>
                                <i class="ri-wifi-line"></i>
                                <span>Free Wi-Fi</span>
                            </div>

                            <div>
                                <i class="ri-tv-line"></i>
                                <span>Television</span>
                            </div>

                            <div>
                                <i class="ri-air-conditioning-line"></i>
                                <span>Air Conditioning</span>
                            </div>

                            <div>
                                <i class="ri-cup-line"></i>
                                <span>Tea & Coffee</span>
                            </div>

                            <div>
                                <i class="ri-drop-line"></i>
                                <span>Hot Water</span>
                            </div>

                            <div>
                                <i class="ri-customer-service-2-line"></i>
                                <span>24/7 Support</span>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="room-facilities-image">

                        <img src="{{ asset($room_facilities->image_1) }}" alt="Hotel Room Facilities">

                        <div class="room-facility-floating">

                            <i class="ri-heart-3-fill"></i>

                            <div>
                                <strong>Feel At Home</strong>
                                <small>Relax • Rest • Enjoy</small>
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
    <section class="rooms-cta-section">

        <div class="container">

            <div class="rooms-cta-content">

                <div>

                    <div class="rooms-section-label">

                        <span></span>

                        <p>Your Comfortable Stay Awaits</p>

                    </div>

                    <h2>
                        Ready To Book Your Stay?
                    </h2>

                    <p>
                        Choose your room and experience warm hospitality
                        at The Hotel Tirupati.
                    </p>

                </div>


                <div class="rooms-cta-buttons">

                    <a href="#" class="room-orange-btn">

                        Book Your Room

                        <i class="ri-arrow-right-line"></i>

                    </a>

                    <a href="{{ route('frontend.contact') }}" class="room-outline-btn">

                        Contact Us

                    </a>

                </div>

            </div>

        </div>

    </section>
@endsection
