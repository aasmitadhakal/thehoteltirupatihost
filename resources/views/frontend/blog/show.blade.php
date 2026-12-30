@section('seo')
    @include('frontend.seo', [
        'name' => $blogsingle->seo_title ?? '',
        'title' => $blogsingle->seo_title ?? $blogsingle->title,
        'description' => $blogsingle->meta_description ?? '',
        'keyword' => $blogsingle->meta_keywords ?? '',
        'schema' => $blogsingle->seo_schema ?? '',
        'created_at' => $blogsingle->created_at,
        'updated_at' => $blogsingle->updated_at,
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

        <div class="blog-hero-content">

            <div class="blog-small-title">
                <span></span>
                <p>Our Blog</p>
            </div>

            <h1>
               {{-- {{}} --}}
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


<section class="blog-detail-section">
    <div class="container blog-detail-wrapper">
        <div class="row">

            {{-- Main Blog Content --}}
            <div class="col-lg-8">

                {{-- Blog Image --}}
                @if($blogsingle->image)
                    <img
                        src="{{ asset($blogsingle->image) }}"
                        alt="{{ $blogsingle->title }}"
                        class="blog-main-image">
                @endif

                {{-- Blog Meta --}}
                <div class="blog-meta">
                    <span>
                        <i class="fa fa-calendar"></i>
                        {{ $blogsingle->created_at->format('F d, Y') }}
                    </span>

                    <span>
                        <i class="fa fa-eye"></i>
                        {{ number_format($blogsingle->views) }} Views
                    </span>
                </div>

                {{-- Blog Title --}}
                <h1 class="blog-detail-title">
                    {{ $blogsingle->title }}
                </h1>

                {{-- Short Description --}}
                @if($blogsingle->short_description)
                    <div class="blog-short-description">
                        {{ $blogsingle->short_description }}
                    </div>
                @endif

                {{-- Full Blog Description --}}
                <div class="blog-content">
                    {!! $blogsingle->description !!}
                </div>

                {{-- Back to Blog --}}
                <a href="{{ route('frontend.blog') }}" class="blog-back-btn">
                    <i class="fa fa-arrow-left"></i>
                    Back to Blogs
                </a>

            </div>


            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="blog-sidebar">

                    <h4 class="blog-sidebar-title">
                        Recent Articles
                    </h4>

                    @forelse($blogs as $blog)
                        <div class="recent-blog-item">

                            <a href="{{ route('frontend.blogsingle', $blog->slug) }}">
                                <img
                                    src="{{ asset($blog->image) }}"
                                    alt="{{ $blog->title }}">
                            </a>

                            <div>
                                <h6>
                                    <a href="{{ route('frontend.blogsingle', $blog->slug) }}">
                                        {{ Str::limit($blog->title, 55) }}
                                    </a>
                                </h6>

                                <small>
                                    <i class="fa fa-calendar"></i>
                                    {{ $blog->created_at->format('M d, Y') }}
                                </small>
                            </div>

                        </div>
                    @empty
                        <p>No other articles available.</p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</section>

@endsection