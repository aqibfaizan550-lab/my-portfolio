@extends('frontend_layout.master')
@section('page-title')
Product
@endsection
@section('main-content')
<main class="main">

    <div class="page-content">
        <div class="container">
            <div class="product-details-top">
                <div class="row">
                    <div class="col-md-6">
                        <div class="product-gallery product-gallery-vertical">
                                <figure class="product-main-image">
                                    @if ($product->product_image == 'No image found')
                                        <img src="{{ asset('uploads/no-img.png') }}" width="458" height="458" alt="{{ $product->title }}">
                                    @else
                                        <img src="{{ asset('storage/' . $product->product_image) }}" width="458" height="458" alt="{{ $product->title }}">
                                    @endif

                                    <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                        <i class="icon-arrows"></i>
                                    </a>
                                </figure><!-- End .product-main-image -->


                        </div><!-- End .product-gallery -->
                    </div><!-- End .col-md-6 -->

                    <div class="col-md-6">
                        <div class="product-details">
                            <h1 class="product-title">{{ $product->title }}</h1><!-- End .product-title -->


                            <div class="product-price">
                                ${{ $product->price }}
                            </div><!-- End .product-price -->

                            <div class="product-content">
                                <p>{{ $product->description }}</p>
                            </div><!-- End .product-content -->

                            <form action="{{ Route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" id="product_id" name="product_id" value="{{ $product->id }}">
                            <div class="details-filter-row details-row-size">
                                <label for="qty">Qty:</label>
                                <div class="product-details-quantity">
                                    <input type="number" id="qty" name="qty" class="form-control" value="1" min="1" max="10" step="1" data-decimals="0" required>
                                </div><!-- End .product-details-quantity -->
                            </div><!-- End .details-filter-row -->

                            <div class="product-details-action">
                                <button type="submit" class="btn-product btn-cart"><span>add to cart</span></button>

                            </div><!-- End .product-details-action -->
                            </form>

                            <div class="product-details-footer">
                                <div class="product-cat">
                                    <span>Category:</span>
                                    <a href="{{ Route('category.product', $product->category->slug) }}">{{$product->category->title}}</a>,
                                </div><!-- End .product-cat -->

                            </div><!-- End .product-details-footer -->
                        </div><!-- End .product-details -->
                    </div><!-- End .col-md-6 -->
                </div><!-- End .row -->
            </div><!-- End .product-details-top -->

            <div class="product-details-tab">
                <ul class="nav nav-pills justify-content-center" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Description</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                        <div class="product-desc-content">
                        {{ $product->description }}
                        </div><!-- End .product-desc-content -->
                    </div><!-- .End .tab-pane -->

                </div><!-- End .tab-content -->
            </div><!-- End .product-details-tab -->

            <h2 class="title text-center mb-4">You May Also Like</h2><!-- End .title text-center -->

            <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                data-owl-options='{
                    "nav": false, 
                    "dots": true,
                    "margin": 20,
                    "loop": false,
                    "responsive": {
                        "0": {
                            "items":1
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
                            "nav": true,
                            "dots": false
                        }
                    }
                }'>
                @forelse ($relatedproduct as $product)
                <div class="product product-7 text-center">
                    <figure class="product-media">
                        <a href="product.html">
                            @if ($product->product_image == 'No image found')
                            <img src="{{ asset('uploads/no-img.png') }}" width="280" height="280" alt="{{ $product->title }}">
                            @else
                            <img src="{{ asset('storage/' . $product->product_image) }}" width="280" height="280" alt="{{ $product->title }}">
                            @endif
                        </a>


                    </figure><!-- End .product-media -->

                    <div class="product-body">
                        <div class="product-cat">
                            <a href="#">{{$product->category->title}}</a>
                        </div><!-- End .product-cat -->
                        <h3 class="product-title"><a href="{{ Route('product.single', $product->slug) }}">{{$product->title}}</a></h3><!-- End .product-title -->
                        <div class="product-price">
                        ${{ $product->price }}
                        </div><!-- End .product-price -->

                    </div><!-- End .product-body -->
                </div><!-- End .product -->

                @empty
                <div class="label label-danger">
                    No record Found
                </div>
                @endforelse



            </div><!-- End .owl-carousel -->
        </div><!-- End .container -->
    </div><!-- End .page-content -->
</main><!-- End .main -->

@endsection
