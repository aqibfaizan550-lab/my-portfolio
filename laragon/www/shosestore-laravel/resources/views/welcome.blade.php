@extends('frontend_layout.master')
@section('page-title')
Home
@endsection
<style>
    .banner img,
    .intro-slide img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        object-position: center !important;
    }

    .banner {
        position: relative;
        overflow: hidden;
    }

    .banner-overlay img {
        display: block;
    }

    .banner-group .banner {
        background-color: #f4f4f4;
    }

    .banner-group .col-sm-6 .banner {
        max-height: 250px; 
    }

    .banner-group .banner-middle {
        max-height: 510px; /* Restricts right banner from expanding too far down */
        height: 100%;
    }
</style>

@section('main-content')
<main class="main">
    <div class="container">
        <div class="intro-slider-container slider-container-ratio mb-2">
            <div class="intro-slider owl-carousel owl-simple owl-light owl-nav-inside" data-toggle="owl" data-owl-options='{"nav": false, "dots": true}'>
                @forelse($sliders as $slider)
                    <div class="intro-slide">
                        <figure class="slide-image">
                            <picture>
                                {{-- Mobile Image --}}
                                @if(!empty($slider->slider_mobile_image))
                                    <source media="(max-width: 480px)" srcset="{{ asset('storage/' . $slider->slider_mobile_image) }}">
                                @endif

                                {{-- Main Desktop Image --}}
                                @if(!empty($slider->slider_image))
                                    <img src="{{ asset('storage/' . $slider->slider_image) }}" width="1170" height="500" alt="{{ $slider->title ?? 'Slider Image' }}">
                                @else
                                    <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                @endif
                            </picture>
                        </figure><!-- End .slide-image -->

                        <div class="intro-content">
                            @if(!empty($slider->keyword))
                                <div class="intro-keyword text-white">from {{ $slider->keyword }}</div>
                            @endif

                            @if(!empty($slider->title))
                                <h1 class="intro-title text-white">{!! $slider->title !!}</h1>
                            @endif

                            @if(!empty($slider->tagline))
                                <h3 class="intro-tagline text-white">{{ $slider->tagline }}</h3>
                            @endif

                            <a href="category.html" class="btn btn-white-primary btn-round">
                                <span>SHOP NOW</span>
                                <i class="icon-long-arrow-right"></i>
                            </a>
                        </div><!-- End .intro-content -->
                    </div><!-- End .intro-slide -->
                @empty
                    <div class="alert alert-warning text-center my-3">
                        No Sliders Found
                    </div>
                @endforelse
            </div><!-- End .intro-slider owl-carousel -->
            <span class="slider-loader"></span>
        </div><!-- End .intro-slider-container -->
    </div><!-- End .container -->

        {{-- Dynamic Banners Section --}}
        @php
            $banners = collect($featureBanners ?? $feature_banners ?? [])->values();
        @endphp

        @if($banners->isNotEmpty())
        <div class="banner-group mb-4">
            <div class="container">
                <div class="row">
                    {{-- Left Column (Banners 1, 2, and 3) --}}
                    <div class="col-lg-8">
                        <div class="row">
                            {{-- Banner 1 --}}
                            @if($b1 = $banners->get(0))
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <div class="banner banner-overlay">
                                    <a href="{{ $b1->button_link ?? '#' }}">
                                        <img src="{{ asset('storage/' . $b1->image) }}" alt="{{ $b1->title ?? 'Banner' }}">
                                    </a>
                                    <div class="banner-content banner-content-right">
                                        @if(!empty($b1->subtitle))
                                            <h4 class="banner-subtitle"><a href="{{ $b1->button_link ?? '#' }}">{{ $b1->subtitle }}</a></h4>
                                        @endif
                                        @if(!empty($b1->title))
                                            <h3 class="banner-title text-white"><a href="{{ $b1->button_link ?? '#' }}">{!! $b1->title !!}</a></h3>
                                        @endif
                                        <a href="{{ $b1->button_link ?? '#' }}" class="btn btn-outline-white banner-link btn-round">
                                            {{ $b1->button_text ?? 'Discover Now' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- Banner 2 --}}
                            @if($b2 = $banners->get(1))
                            <div class="col-sm-6">
                                <div class="banner banner-overlay banner-overlay-light">
                                    <a href="{{ $b2->button_link ?? '#' }}">
                                        <img src="{{ asset('storage/' . $b2->image) }}" alt="{{ $b2->title ?? 'Banner' }}">
                                    </a>
                                    <div class="banner-content">
                                        @if(!empty($b2->subtitle))
                                            <h4 class="banner-subtitle bright-black"><a href="{{ $b2->button_link ?? '#' }}">{{ $b2->subtitle }}</a></h4>
                                        @endif
                                        @if(!empty($b2->title))
                                            <h3 class="banner-title"><a href="{{ $b2->button_link ?? '#' }}">{!! $b2->title !!}</a></h3>
                                        @endif
                                        @if(!empty($b2->discount_text))
                                            <div class="banner-text"><a href="{{ $b2->button_link ?? '#' }}">{{ $b2->discount_text }}</a></div>
                                        @endif
                                        <a href="{{ $b2->button_link ?? '#' }}" class="btn btn-outline-gray banner-link btn-round">
                                            {{ $b2->button_text ?? 'Shop Now' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div><!-- End .row -->

                        {{-- Banner 3 (Large Bottom) --}}
                        @if($b3 = $banners->get(2))
                        <div class="banner banner-large banner-overlay mt-2">
                            <a href="{{ $b3->button_link ?? '#' }}">
                                <img src="{{ asset('storage/' . $b3->image) }}" 
                                                                style="width: 772px !important; height: 250px !important; object-fit: cover;" 
                                                                alt="{{ $b4->title ?? 'Banner' }}">
                            </a>
                            <div class="banner-content">
                                @if(!empty($b3->subtitle))
                                    <h4 class="banner-subtitle text-white"><a href="{{ $b3->button_link ?? '#' }}">{{ $b3->subtitle }}</a></h4>
                                @endif
                                @if(!empty($b3->title))
                                    <h3 class="banner-title text-white"><a href="{{ $b3->button_link ?? '#' }}">{!! $b3->title !!}</a></h3>
                                @endif
                                @if(!empty($b3->discount_text))
                                    <div class="banner-text text-white"><a href="{{ $b3->button_link ?? '#' }}">{{ $b3->discount_text }}</a></div>
                                @endif
                                <a href="{{ $b3->button_link ?? '#' }}" class="btn btn-outline-white banner-link btn-round">
                                    {{ $b3->button_text ?? 'Shop Now' }}
                                </a>
                            </div>
                        </div>
                        @endif
                    </div><!-- End .col-lg-8 -->

                    {{-- Right Column (Banner 4 - Tall Side Banner) --}}
                    @if($b4 = $banners->get(3))
                    <div class="col-lg-4 mt-2 mt-lg-0">
                        <div class="banner banner-middle banner-overlay">
                            <a href="{{ $b4->button_link ?? '#' }}">
                                <img src="{{ asset('storage/' . $b4->image) }}" style="width: 772px; height: 250px;" alt="{{ $b4->title ?? 'Banner' }}">
                            </a>
                            <div class="banner-content banner-content-bottom">
                                @if(!empty($b4->subtitle))
                                    <h4 class="banner-subtitle text-white"><a href="{{ $b4->button_link ?? '#' }}">{{ $b4->subtitle }}</a></h4>
                                @endif
                                @if(!empty($b4->title))
                                    <h3 class="banner-title text-white"><a href="{{ $b4->button_link ?? '#' }}">{!! $b4->title !!}</a></h3>
                                @endif
                                @if(!empty($b4->discount_text))
                                    <div class="banner-text text-white"><a href="{{ $b4->button_link ?? '#' }}">{{ $b4->discount_text }}</a></div>
                                @endif
                                <a href="{{ $b4->button_link ?? '#' }}" class="btn btn-outline-white banner-link btn-round">
                                    {{ $b4->button_text ?? 'Discover Now' }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div><!-- End .row -->
            </div><!-- End .container -->
        </div><!-- End .banner-group -->
        @endif
        <div class="icon-boxes-container icon-boxes-separator bg-transparent">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6 col-lg-3">
                            <div class="icon-box icon-box-side">
                                <span class="icon-box-icon text-primary">
                                    <i class="icon-rocket"></i>
                                </span>

                                <div class="icon-box-content">
                                    <h3 class="icon-box-title">Free Shipping</h3><!-- End .icon-box-title -->
                                    <p>Orders $50 or more</p>
                                </div><!-- End .icon-box-content -->
                            </div><!-- End .icon-box -->
                        </div><!-- End .col-sm-6 col-lg-3 -->
                        
                        <div class="col-sm-6 col-lg-3">
                            <div class="icon-box icon-box-side">
                                <span class="icon-box-icon text-primary">
                                    <i class="icon-rotate-left"></i>
                                </span>

                                <div class="icon-box-content">
                                    <h3 class="icon-box-title">Free Returns</h3><!-- End .icon-box-title -->
                                    <p>Within 30 days</p>
                                </div><!-- End .icon-box-content -->
                            </div><!-- End .icon-box -->
                        </div><!-- End .col-sm-6 col-lg-3 -->

                        <div class="col-sm-6 col-lg-3">
                            <div class="icon-box icon-box-side">
                                <span class="icon-box-icon text-primary">
                                    <i class="icon-info-circle"></i>
                                </span>

                                <div class="icon-box-content">
                                    <h3 class="icon-box-title">Get 20% Off 1 Item</h3><!-- End .icon-box-title -->
                                    <p>when you sign up</p>
                                </div><!-- End .icon-box-content -->
                            </div><!-- End .icon-box -->
                        </div><!-- End .col-sm-6 col-lg-3 -->

                        <div class="col-sm-6 col-lg-3">
                            <div class="icon-box icon-box-side">
                                <span class="icon-box-icon text-primary">
                                    <i class="icon-life-ring"></i>
                                </span>

                                <div class="icon-box-content">
                                    <h3 class="icon-box-title">We Support</h3><!-- End .icon-box-title -->
                                    <p>24/7 amazing services</p>
                                </div><!-- End .icon-box-content -->
                            </div><!-- End .icon-box -->
                        </div><!-- End .col-sm-6 col-lg-3 -->
                    </div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .icon-boxes-container -->

            <div class="bg-light pt-5 pb-10 mb-3">
                <div class="container">
                    <div class="heading heading-center mb-3">
                        <h2 class="title-lg">Best Product</h2><!-- End .title -->

                        <ul class="nav nav-pills justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="new-all-link" data-toggle="tab" href="#new-all-tab" role="tab" aria-controls="new-all-tab" aria-selected="true">All</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="new-women-link" data-toggle="tab" href="#new-women-tab" role="tab" aria-controls="new-women-tab" aria-selected="false">Women's</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="new-men-link" data-toggle="tab" href="#new-men-tab" role="tab" aria-controls="new-men-tab" aria-selected="false">Men's</a>
                            </li>
                        </ul>
                    </div><!-- End .heading -->

                    <div class="tab-content tab-content-carousel">
                        <div class="tab-pane tab-pane-shadow p-0 fade show active" id="new-all-tab" role="tabpanel" aria-labelledby="new-all-link">
                            <div class="owl-carousel owl-simple carousel-equal-height" data-toggle="owl" 
                                data-owl-options='{
                                    "nav": false, 
                                    "dots": true,
                                    "margin": 0,
                                    "loop": false,
                                    "responsive": {
                                        "0": {
                                            "items":2
                                        },
                                        "480": {
                                            "items":2
                                        },
                                        "768": {
                                            "items":3
                                        },
                                        "992": {
                                            "items":4
                                        },
                                        "1200": {
                                            "items":4,
                                            "nav": true
                                        }
                                    }
                                }'>

                                @forelse($products as $product)
                                <div class="product product-3 text-center">
                                    <figure class="product-media">
                                        <a href="{{Route('product.single', $product->slug)}}">
                                            @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                            @else
                                                <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                            @endif
                                        </a>

                                        <div class="product-action-vertical">
                                            <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                        </div><!-- End .product-action-vertical -->
                                    </figure><!-- End .product-media -->

                                    <div class="product-body">
                                        <div class="product-cat">
                                            <a href="#">{{ $product->category->title }}</a>,
                                        </div><!-- End .product-cat -->
                                        <h3 class="product-title"><a href="{{ Route('product.single',$product->slug) }}">{{$product->title}}</a></h3><!-- End .product-title -->
                                        <div class="product-price">
                                            <span class="price">Rs/ {{number_format($product->price)}}</span>
                                        </div><!-- End .product-price -->
                                    </div><!-- End .product-body -->

                                </div><!-- End .product -->
                                @empty
                                <div class="label label-danger">
                                    No product Found
                                </div>
                                @endforelse
                            </div><!-- End .owl-carousel -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane tab-pane-shadow p-0 fade" id="new-women-tab" role="tabpanel" aria-labelledby="new-women-link">
                            <div class="owl-carousel owl-simple carousel-equal-height" data-toggle="owl" 
                                data-owl-options='{
                                    "nav": false, 
                                    "dots": true,
                                    "margin": 0,
                                    "loop": false,
                                    "responsive": {
                                        "0": {
                                            "items":2
                                        },
                                        "480": {
                                            "items":2
                                        },
                                        "768": {
                                            "items":3
                                        },
                                        "992": {
                                            "items":4
                                        },
                                        "1200": {
                                            "items":4,
                                            "nav": true
                                        }
                                    }
                                }'>
                                @forelse($women_product as $product)
                                <div class="product product-3 text-center">
                                    <figure class="product-media">
                                        <a href="{{Route('product.single', $product->slug)}}">
                                            @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                            @else
                                                <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                            @endif
                                        </a>

                                        <div class="product-action-vertical">
                                            <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                        </div><!-- End .product-action-vertical -->
                                    </figure><!-- End .product-media -->

                                    <div class="product-body">
                                        <div class="product-cat">
                                            <a href="#">{{ $product->category->title }}</a>,
                                        </div><!-- End .product-cat -->
                                        <h3 class="product-title"><a href="{{Route('product.single', $product->slug)}}">{{$product->title}}</a></h3><!-- End .product-title -->
                                        <div class="product-price">
                                            <span class="price">Rs/ {{number_format($product->price)}}</span>
                                        </div><!-- End .product-price -->
                                    </div><!-- End .product-body -->

                                </div><!-- End .product -->
                                @empty
                                <div class="label label-danger">
                                    No product Found
                                </div>
                                @endforelse
                            </div><!-- End .owl-carousel -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane tab-pane-shadow p-0 fade" id="new-men-tab" role="tabpanel" aria-labelledby="new-men-link">
                            <div class="owl-carousel owl-simple carousel-equal-height" data-toggle="owl" 
                                data-owl-options='{
                                    "nav": false, 
                                    "dots": true,
                                    "margin": 0,
                                    "loop": false,
                                    "responsive": {
                                        "0": {
                                            "items":2
                                        },
                                        "480": {
                                            "items":2
                                        },
                                        "768": {
                                            "items":3
                                        },
                                        "992": {
                                            "items":4
                                        },
                                        "1200": {
                                            "items":4,
                                            "nav": true
                                        }
                                    }
                                }'>
                                @forelse($men_product as $product)
                                <div class="product product-3 text-center">
                                    <figure class="product-media">
                                        <a href="{{Route('product.single', $product->slug)}}">
                                            @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                            @else
                                                <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                            @endif
                                        </a>

                                        <div class="product-action-vertical">
                                            <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                        </div><!-- End .product-action-vertical -->
                                    </figure><!-- End .product-media -->

                                    <div class="product-body">
                                        <div class="product-cat">
                                            <a href="#">{{ $product->category->title }}</a>,
                                        </div><!-- End .product-cat -->
                                        <h3 class="product-title"><a href="{{Route('product.single', $product->slug)}}">{{$product->title}}</a></h3><!-- End .product-title -->
                                        <div class="product-price">
                                            <span class="price">Rs/ {{number_format($product->price)}}</span>
                                        </div><!-- End .product-price -->
                                    </div><!-- End .product-body -->

                                </div><!-- End .product -->
                                @empty
                                <div class="label label-danger">
                                    No product Found
                                </div>
                                @endforelse
                            </div><!-- End .owl-carousel -->
                        </div><!-- .End .tab-pane -->
                    </div><!-- End .tab-content -->
                </div><!-- End .container -->
            </div><!-- End .bg-light -->

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-sm-6 col-md-4">
                        <div class="banner banner-cat">
                            <a href="#">
                                <img src="/assets-front/images/demos/demo-10/banners/banner-5.jpg" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-overlay text-center">
                                <h3 class="banner-title font-weight-normal">Women's</h3><!-- End .banner-title -->
                                <h4 class="banner-subtitle">{{$women_count}} Products</h4><!-- End .banner-subtitle -->
                                <a href="category.html" class="banner-link">SHOP NOW</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-md-4 -->

                    <div class="col-sm-6 col-md-4">
                        <div class="banner banner-cat">
                            <a href="#">
                                <img src="/assets-front/images/demos/demo-10/banners/banner-6.jpg" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-overlay text-center">
                                <h3 class="banner-title font-weight-normal">Men's</h3><!-- End .banner-title -->
                                <h4 class="banner-subtitle">{{$men_count}} Products</h4><!-- End .banner-subtitle -->
                                <a href="category.html" class="banner-link">SHOP NOW</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-md-4 -->

                    <div class="col-sm-6 col-md-4">
                        <div class="banner banner-cat">
                            <a href="#">
                                <img src="/assets-front/images/demos/demo-10/banners/banner-7.jpg" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-overlay text-center">
                                <h3 class="banner-title font-weight-normal">Kid's</h3><!-- End .banner-title -->
                                <h4 class="banner-subtitle">{{$kid_count}} Products</h4><!-- End .banner-subtitle -->
                                <a href="category.html" class="banner-link">SHOP NOW</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-md-4 -->
                </div><!-- End .row -->
            </div><!-- End .container -->

            <div class="mb-4"></div><!-- End .mb-4 -->

            <div class="container">
                <div class="heading heading-center mb-3">
                    <h2 class="title-lg mb-2">Top Selling Products</h2><!-- End .title-lg text-center -->

                    <ul class="nav nav-pills justify-content-center" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="top-all-link" data-toggle="tab" href="#top-all-tab" role="tab" aria-controls="top-all-tab" aria-selected="true">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="top-women-link" data-toggle="tab" href="#top-women-tab" role="tab" aria-controls="top-women-tab" aria-selected="false">Women's</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="top-men-link" data-toggle="tab" href="#top-men-tab" role="tab" aria-controls="top-men-tab" aria-selected="false">Men's</a>
                        </li>
                    </ul>
                </div><!-- End .heading -->

                <div class="tab-content">
                    <div class="tab-pane p-0 fade show active" id="top-all-tab" role="tabpanel" aria-labelledby="top-all-link">
                        <div class="products just-action-icons-sm">
                            <div class="row">
                                        @forelse($top_products as $product)
                                        <div class="col-6 col-md-4 col-lg-3 col-xl-5col">
                                        
                                        <div class="product product-3 text-center">
                                            <figure class="product-media">
                                                <a href="{{Route('product.single', $product->slug)}}">
                                                    @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                        <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                                    @else
                                                        <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                                    @endif
                                                </a>

                                                <div class="product-action-vertical">
                                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                </div><!-- End .product-action-vertical -->
                                            </figure><!-- End .product-media -->

                                            <div class="product-body">
                                                <div class="product-cat">
                                                    <a href="#">{{ $product->category->title }}</a>,
                                                </div><!-- End .product-cat -->
                                                <h3 class="product-title"><a href="{{Route('product.single', $product->slug)}}">{{$product->title}}</a></h3><!-- End .product-title -->
                                                <div class="product-price">
                                                    <span class="price">Rs/ {{number_format($product->price)}}</span>
                                                </div><!-- End .product-price -->
                                            </div><!-- End .product-body -->

                                        </div><!-- End .product -->
                                        </div><!-- End .col-6 col-md-4 col-lg-3 -->

                                        @empty
                                        <div class="label label-danger">
                                            No product Found
                                        </div>
                                        @endforelse
                                    <!-- End .product -->

                            </div><!-- End .row -->
                        </div><!-- End .products -->
                    </div><!-- .End .tab-pane -->
                    <div class="tab-pane p-0 fade" id="top-women-tab" role="tabpanel" aria-labelledby="top-women-link">
                        <div class="products just-action-icons-sm">
                            <div class="row">
                                        @forelse($women_top_products as $product)
                                        <div class="col-6 col-md-4 col-lg-3 col-xl-5col">
                                        <div class="product product-3 text-center">
                                            <figure class="product-media">
                                                <a href="{{Route('product.single', $product->slug)}}">
                                                    @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                        <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                                    @else
                                                        <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                                    @endif
                                                </a>

                                                <div class="product-action-vertical">
                                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                </div><!-- End .product-action-vertical -->
                                            </figure><!-- End .product-media -->

                                            <div class="product-body">
                                                <div class="product-cat">
                                                    <a href="#">{{ $product->category->title }}</a>,
                                                </div><!-- End .product-cat -->
                                                <h3 class="product-title"><a href="{{Route('product.single', $product->slug)}}">{{$product->title}}</a></h3><!-- End .product-title -->
                                                <div class="product-price">
                                                    <span class="price">Rs/ {{number_format($product->price)}}</span>
                                                </div><!-- End .product-price -->
                                            </div><!-- End .product-body -->

                                        </div><!-- End .product -->
                                        </div><!-- End .col-6 col-md-4 col-lg-3 -->
                                        @empty
                                        <div class="label label-danger">
                                            No product Found
                                        </div>
                                        @endforelse


                            </div><!-- End .row -->
                        </div><!-- End .products -->
                    </div><!-- .End .tab-pane -->
                    <div class="tab-pane p-0 fade" id="top-men-tab" role="tabpanel" aria-labelledby="top-men-link">
                        <div class="products just-action-icons-sm">
                            <div class="row">
                                        @forelse($men_top_products as $product)
                                        <div class="col-6 col-md-4 col-lg-3 col-xl-5col">

                                            <div class="product product-3 text-center">
                                                <figure class="product-media">
                                                    <a href="{{Route('product.single', $product->slug)}}">
                                                        @if(trim($product->product_image) == 'No image found' || empty($product->product_image))
                                                            <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                                        @else
                                                            <img src="{{ asset('storage/' . $product->product_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                                        @endif
                                                    </a>

                                                    <div class="product-action-vertical">
                                                        <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                    </div><!-- End .product-action-vertical -->
                                                </figure><!-- End .product-media -->

                                                <div class="product-body">
                                                    <div class="product-cat">
                                                        <a href="#">{{ $product->category->title }}</a>,
                                                    </div><!-- End .product-cat -->
                                                    <h3 class="product-title"><a href="{{Route('product.single', $product->slug)}}">{{$product->title}}</a></h3><!-- End .product-title -->
                                                    <div class="product-price">
                                                        <span class="price">Rs/ {{number_format($product->price)}}</span>
                                                    </div><!-- End .product-price -->
                                                </div><!-- End .product-body -->

                                            </div><!-- End .product -->
                                        </div><!-- End .col-6 col-md-4 col-lg-3 -->

                                        @empty
                                        <div class="label label-danger">
                                            No product Found
                                        </div>
                                        @endforelse



                            </div><!-- End .row -->
                        </div><!-- End .products -->
                    </div><!-- .End .tab-pane -->
                </div><!-- End .tab-content -->

                <div class="more-container text-center mt-5">
                    <a href="category.html" class="btn btn-outline-lightgray btn-more btn-round"><span>View more products</span><i class="icon-long-arrow-right"></i></a>
                </div><!-- End .more-container -->
            </div><!-- End .container -->

            <div class="mb-5"></div><!-- End .mb5 -->


            <div class="blog-posts">
                <div class="container">
                    <h2 class="title-lg text-center mb-4">From Our Blog</h2><!-- End .title-lg text-center -->

                    <div class="owl-carousel owl-simple mb-4" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "items": 3,
                            "margin": 20,
                            "loop": false,
                            "responsive": {
                                "0": {
                                    "items":1
                                },
                                "520": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                }
                            }
                        }'>
                        @forelse($posts as $post)
                        <article class="entry">
                            <figure class="entry-media">
                                <a href="{{Route('blog.single', $post->slug)}}">
                                    @if(trim($post->post_image) == 'No image found' || empty($post->post_image))
                                        <img src="{{ asset('uploads/no-img.png') }}" width="1170" height="500" alt="No Image Available">
                                    @else
                                        <img src="{{ asset('storage/' . $post->post_image) }}" width="1170" height="500" alt="{{ $product->title ?? 'Product Image' }}">
                                    @endif
                                </a>
                            </figure><!-- End .entry-media -->

                            <div class="entry-body text-center">
                                <div class="entry-meta">
                                    <a href="#">{{ $post->created_at->format('d-m-Y') }}</a>
                                </div><!-- End .entry-meta -->

                                <h3 class="entry-title">
                                    <a href="{{ Route('blog.single', $post->slug) }}">{{$post->title}}</a>
                                </h3><!-- End .entry-title -->

                                <div class="entry-content">
                                <p>{{ Str::limit($post->description, '120') }}</p>
                                <a href="{{Route('blog.single', $post->slug)}}" class="read-more">READ MORE</a>
                                </div><!-- End .entry-content -->
                            </div><!-- End .entry-body -->
                        </article><!-- End .entry -->
                        @empty
                        <div class="label label-danger">
                            There is No Post Available because you don't enter any post
                        </div>
                        @endforelse
                    </div><!-- End .owl-carousel -->

                    <div class="more-container text-center mt-1">
                        <a href="{{Route('blog.page')}}" class="btn btn-outline-lightgray btn-more btn-round"><span>View more articles</span><i class="icon-long-arrow-right"></i></a>
                    </div><!-- End .more-container -->
                </div><!-- End .container -->
            </div><!-- End .blog-posts -->
        </main><!-- End .main -->
@endsection

