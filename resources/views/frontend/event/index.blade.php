@section('seo')
    @include('frontend.seo', [
        'name' => $event_page->seo_title ?? '',
        'title' => $event_page->seo_title ?? $event_page->title,
        'description' => $event_page->meta_description ?? '',
        'keyword' => $event_page->meta_keywords ?? '',
        'schema' => $event_page->seo_schema ?? '',
        'created_at' => $event_page->created_at,
        'updated_at' => $event_page->updated_at,
    ])
@endsection
@extends('layouts.frontend.master')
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
            <p>Welcome to The Hotel Tirupati</p>
        </div>

        <h1>
            More Than a Stay,
            <span>A Place to Feel at Home</span>
        </h1>

        <p>
            From our humble beginnings in 2062 BS to becoming
            a welcoming destination in Chitwan, The Hotel Tirupati
            is built on family values, warm hospitality and a passion
            for serving our guests with comfort, delicious food
            and memorable experiences.
        </p>

        <div class="about-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <i class="ri-arrow-right-line"></i>
            <span>About Us</span>
        </div>

    </div>

</div>

</section>

    <div class="container py-5">

        <div class="row g-4">
            @foreach ($events as $event)
                @php
                    $eventDate = \Carbon\Carbon::parse($event->date);
                    $today = now()->startOfDay();
                    $isExpired = $eventDate->lt($today);
    
                    $formattedDate = $eventDate->format('d M Y');
                    $formattedTime = \Carbon\Carbon::parse($event->time)->format('h:i A');
                @endphp
    
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1500">
                    <div class="event-modern-card shadow-sm">
    
                        <!-- DATE BOX -->
                        <div class="event-date-box {{ $isExpired ? 'expired-bg' : 'upcoming-bg' }}">
                            <h4>{{ $eventDate->format('d') }}</h4>
                            <span>{{ $eventDate->format('M') }}</span>
                        </div>
    
                        <!-- IMAGE -->
                        <div class="event-modern-img">
                            <img src="{{ asset($event->image) }}" alt="{{ $event->name }}">
                        </div>
    
                        <!-- CONTENT -->
                        <div class="event-modern-content">
                            <h3>{{ $event->name }}</h3>
    
                            <p class="event-short-desc">
                                {!! Str::words(strip_tags($event->description ?? ''), 20, '...') !!}
                            </p>
    
                            <ul class="event-meta">
                                <li><i class="fas fa-clock"></i> {{ $formattedTime }} onwards</li>
                                <li><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</li>
                            </ul>
    
                            <a href="{{ route('frontend.eventsingle', $event->slug) }}" class="btn btn-modern">
                                Learn More
                            </a>
                        </div>
    
                    </div>
                </div>
    
            @endforeach
        </div>
    
    </div>
    
@endsection
