
@extends('layouts.frontend.master')

@section('title', $roomsingle->title . ' | The Hotel Tirupati')

@section('content')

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

        <div class="about-hero-content">

            <div class="about-small-title">
                <span></span>
                <p>About {{$roomsingle->title}}</p>
            </div>
            {{-- <h1>
                A Place of Comfort,
                <span>Warmth & Hospitality</span>
            </h1> --}}
            <div class="about-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="ri-arrow-right-line"></i>
                <a href="{{ route('frontend.room') }}">Room</a>
                <i class="ri-arrow-right-line"></i>
                <span>{{$roomsingle->title}}</span>
            </div>
        </div>
    </div>
</section>
<section class="room-details-section">

    <div class="container">

        <!-- Breadcrumb -->
        {{-- <div class="room-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ url('/rooms') }}">Rooms</a>
            <i class="bi bi-chevron-right"></i>
            <span>{{ $roomsingle->title }}</span>
        </div> --}}


        <!-- Room Heading -->
        <div class="room-detail-heading">

            <div>
                <span class="room-subtitle">THE HOTEL TIRUPATI</span>

                <h1>{{ $roomsingle->title }}</h1>

                <p>
                    <i class="bi bi-geo-alt"></i>
                    Pulchowk, Bharatpur, Chitwan
                </p>
            </div>

            <div class="room-price">
                <span>Starting From</span>
                <h3>
                    NPR {{ number_format($roomsingle->price) }}
                    <small>/ Night</small>
                </h3>
            </div>

        </div>


        <!-- Room Images -->
        <div class="room-gallery">

            <div class="room-gallery-main">
                @if($roomsingle->image)
                    <img src="{{ asset($roomsingle->image) }}"
                         alt="{{ $roomsingle->title }}">
                @endif
            </div>

            <div class="room-gallery-secondary">
                @if($roomsingle->image_1)
                    <img src="{{ asset($roomsingle->image_1) }}"
                         alt="{{ $roomsingle->title }} interior">
                @else
                    <img src="{{ asset($roomsingle->image) }}"
                         alt="{{ $roomsingle->title }}">
                @endif
            </div>

        </div>


        <!-- Main Content -->
        <div class="row g-5 room-detail-body">

            <!-- Left Content -->
            <div class="col-lg-8">

                <div class="room-description">

                    <span class="room-subtitle">WELCOME TO YOUR ROOM</span>

                    <h2>Comfort, Relaxation & Warm Hospitality</h2>

                    <p class="room-intro">
                        {{ $roomsingle->short_description }}
                    </p>

                    <div class="room-full-description">
                        {{-- {!! nl2br(e($roomsingle->description)) !!} --}}
                        {!! $roomsingle->description !!}
                    </div>

                </div>


                <!-- Room Highlights -->
                <div class="room-highlights">

                    <h3>Room Highlights</h3>

                    <div class="row g-3">

                        <div class="col-md-4 col-6">
                            <div class="highlight-item">
                                <i class="bi bi-people"></i>
                                <div>
                                    <span>Capacity</span>
                                    <h6>{{ $roomsingle->capacity }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="highlight-item">
                                <i class="bi bi-moon-stars"></i>
                                <div>
                                    <span>Beds</span>
                                    <h6>{{ $roomsingle->beds }}</h6>
                                </div>
                            </div>
                        </div>

                        @if($roomsingle->field1)
                            <div class="col-md-4 col-6">
                                <div class="highlight-item">
                                    <i class="bi bi-stars"></i>
                                    <div>
                                        <span>Feature</span>
                                        <h6>{{ $roomsingle->field1 }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($roomsingle->field2)
                            <div class="col-md-4 col-6">
                                <div class="highlight-item">
                                    <i class="bi bi-house"></i>
                                    <div>
                                        <span>Additional</span>
                                        <h6>{{ $roomsingle->field2 }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                </div>


                <!-- Facilities -->
                <div class="room-facilities">

                    <h3>Room Facilities & Services</h3>

                    <div class="row g-3">

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-wifi"></i>
                                <span>Free Wi-Fi</span>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-snow"></i>
                                <span>Comfortable Rooms</span>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-tv"></i>
                                <span>TV</span>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-cup-hot"></i>
                                <span>Room Service</span>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-car-front"></i>
                                <span>Parking Facility</span>
                            </div>
                        </div>

                        <div class="col-md-4 col-6">
                            <div class="facility-item">
                                <i class="bi bi-telephone"></i>
                                <span>Guest Assistance</span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>


            <!-- Right Booking Card -->
            <div class="col-lg-4">

                <div class="room-booking-card">

                    <span class="room-subtitle">BOOK YOUR STAY</span>

                    <h3>Enjoy a Comfortable Stay</h3>

                    <p>
                        Make your visit to Chitwan special with comfortable
                        accommodation and warm hospitality at The Hotel Tirupati.
                    </p>

                    <div class="booking-price">
                        <span>Room Price</span>
                        <h2>
                            NPR {{ number_format($roomsingle->price) }}
                            <small>/ night</small>
                        </h2>
                    </div>

                    <a href="{{ url('/contact') }}" class="room-book-btn">
                        Enquire Now
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="tel:+9855057881" class="room-call-btn">
                        <i class="bi bi-telephone"></i>
                        Call for Reservation
                    </a>

                    <div class="booking-note">
                        <i class="bi bi-shield-check"></i>
                        Your comfort is our priority.
                    </div>

                </div>

            </div>

        </div>


        <!-- Bottom CTA -->
        <div class="room-bottom-cta">

            <div>
                <span>THE HOTEL TIRUPATI</span>
                <h2>Your Perfect Stay in Chitwan</h2>
                <p>
                    Experience comfort, delicious food and warm hospitality.
                    We look forward to welcoming you!
                </p>
            </div>

            <a href="{{ url('/contact') }}">
                Contact Us
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>

</section>

@endsection
