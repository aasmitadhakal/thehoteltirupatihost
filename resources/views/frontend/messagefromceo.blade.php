@section('seo')
    @include('frontend.seo', [
        'name' => $message_page->seo_title ?? '',
        'title' => $message_page->seo_title ?? $message_page->title,
        'description' => $message_page->meta_description ?? '',
        'keyword' => $message_page->meta_keywords ?? '',
        'schema' => $message_page->seo_schema ?? '',
        'created_at' => $message_page->created_at,
        'updated_at' => $message_page->updated_at,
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
                <p>Leadership & Vision</p>
            </div>

            <h1>
                A Message from Our
                <span>Chief Executive Officer</span>
            </h1>

            <p>
                At The Hotel Tirupati, our vision is to make every guest
                feel at home through exceptional hospitality, comfortable
                accommodation and quality service. Your trust inspires us
                to grow, improve and create memorable experiences every day.
            </p>

            <div class="about-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="ri-arrow-right-line"></i>
                <span>Message from CEO</span>
            </div>

        </div>

    </div>

</section>

{{-- about us section --}}
<section class="about-us-section py-5">
    <div class="container">
        <div class="row">
            {{-- Image --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center position-relative">
                <div class="about-us-img">
                    <img src="{{ asset($message_page->image_1) }}" alt="{{ $message_page->title }}">
                </div>
                <div class="about-background"> </div>
            </div>
            {{-- Content --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="about-content-container">
                    <h3 class="my-2">{{ $message_page->title ?? 'About us' }}</h3>
                    <div class="text-css-counter pt-4 text-justify">
                        {!! $message_page->description !!}
                    </div>
                    <a class="d-flex align-items-center justify-content-md-start justify-content-center "
                        href="{{ route('frontend.about') }}">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
