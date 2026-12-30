@section('seo')
    @include('frontend.seo', [
        'name' => $team_page->seo_title ?? '',
        'title' => $team_page->seo_title ?? $team_page->title,
        'description' => $team_page->meta_description ?? '',
        'keyword' => $team_page->meta_keywords ?? '',
        'schema' => $team_page->seo_schema ?? '',
        'created_at' => $team_page->created_at,
        'updated_at' => $team_page->updated_at,
    ])
@endsection
@extends('layouts.frontend.master')

@section('title', 'Our Team | The Hotel Tirupati')

@section('content')

    <!-- Page Banner -->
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
                    <p>The People Behind Our Hospitality</p>
                </div>

                <h1>
                    A Place of Comfort,
                    <span>Warmth & Hospitality</span>
                </h1>

                <p>
                    Welcome to The Hotel Tirupati, where comfortable stays,
                    delicious food and warm Nepali hospitality come together
                    to create memorable experiences.
                </p>

                <div class="about-breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <i class="ri-arrow-right-line"></i>
                    <span>Our Team</span>
                </div>

            </div>

        </div>

    </section>


    <!-- Our Team Section -->
    <section class="team-section section-padding">
        <div class="container">

            <div class="section-heading text-center">
                <span class="sub-title">OUR PEOPLE</span>

                <h2>Meet the Team Behind Your Experience</h2>

                <p>
                    At The Hotel Tirupati, our team is the heart of everything
                    we do. From welcoming you at the reception to preparing
                    delicious meals and ensuring your comfort, every member
                    is dedicated to making your stay memorable.
                </p>
            </div>
            <!-- Team Cards -->
            <div class="row g-4 justify-content-center">
                @forelse ($teams as $team)
                    <div class="col-lg-3 col-md-6">
                        <div class="team-card">

                            <div class="team-image">
                                <img src="{{ asset($team->image) }}" alt="{{ $team->name }}">

                                <div class="team-social">
                                    @if ($team->facebook)
                                        <a href="{{ $team->facebook }}" target="_blank">
                                            <i class="bi bi-facebook"></i>
                                        </a>
                                    @endif

                                    @if ($team->instagram)
                                        <a href="{{ $team->instagram }}" target="_blank">
                                            <i class="bi bi-instagram"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="team-info">
                                <h4>{{ $team->name }}</h4>
                                <span>{{ $team->position }}</span>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No team members available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
