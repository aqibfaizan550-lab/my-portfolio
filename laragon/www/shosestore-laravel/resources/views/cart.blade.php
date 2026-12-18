@extends('frontend_layout.master')
@section('page-title')
Cart
@endsection
@section('main-content')
<main class="main">
    <div class="page-header text-center" style="background-image: url('assets-front/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">Shopping Cart<span>Shop</span></h1>
        </div><!-- End .container -->
    </div><!-- End .page-header -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="cart">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <table class="table table-cart table-mobile">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($cartItems as $cart)
                                <tr>
                                    <td class="product-col">
                                        <div class="product">
                                            <figure class="product-media">
                                                <a href="#">
                                                    @if (optional($cart->product)->product_image == 'No image found' || !optional($cart->product)->product_image)
                                                        <img src="{{ asset('uploads/no-img.png') }}" alt="No image found" width="60" height="60">
                                                    @else
                                                        <img src="{{ asset('storage/' . $cart->product->product_image) }}" alt="{{ $cart->product->title }}" width="60" height="60">
                                                    @endif
                                                </a>
                                            </figure>

                                            <h3 class="product-title">
                                                <a href="#">{{ optional($cart->product)->title ?? 'Product Removed' }}</a>
                                            </h3><!-- End .product-title -->
                                        </div><!-- End .product -->
                                    </td>
                                    <td class="price-col">${{ number_format($cart->price ?? optional($cart->product)->price, 2) }}</td>
                                    <td class="quantity-col">
                                        <div class="cart-product-quantity">
                                            <input type="text" class="form-control" name="qty" value="{{ $cart->qty }}" min="1" readonly>
                                        </div><!-- End .cart-product-quantity -->
                                    </td>
                                    <td class="total-col">${{ number_format(($cart->price ?? optional($cart->product)->price) * $cart->qty, 2) }}</td>
                                    <td class="remove-col"><a href="{{ Route('cart.remove', $cart->id) }}" class="btn-remove"><i class="icon-close"></i></a></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center p-3">No record Found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table><!-- End .table table-wishlist -->


                    </div><!-- End .col-lg-9 -->
                    @php
                        $grandTotal = $cartItems->sum(function($item) {
                            return ($item->price ?? optional($item->product)->price) * $item->qty;
                        });
                    @endphp
                    <aside class="col-lg-3">
                        <div class="summary summary-cart">
                            <h3 class="summary-title">Cart Total</h3>

                            <table class="table table-summary">
                                <tbody>
                                    <tr class="summary-subtotal">
                                        <td>Subtotal:</td>
                                        <td>${{ number_format($grandTotal, 2) }}</td>
                                    </tr>

                                    <tr class="summary-total">
                                        <td>Total:</td>
                                        <td>${{ number_format($grandTotal, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>

                        <form action="{{ route('proceed.store') }}" method="POST">
                            @csrf

                            @foreach($cartItems as $item)
                                <div class="cart-item">
                                    <!-- Product ID hidden input (Must be array format []) -->
                                    <input type="hidden" name="product_id[]" value="{{ $item->product_id }}">

                                    <!-- Quantity input (Must be array format []) -->
                                    <input type="hidden" name="total_qty[]" value="{{ $item->qty }}">
                                    
                                    <p>{{ $item->product->title }}</p>
                                </div>
                            @endforeach

                            <!-- Grand Total (Single field) -->
                            <input type="hidden" name="total" value="{{ $grandTotal }}">

                            <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
                        </form>
                        </div>
                    </aside>
                </div><!-- End .row -->
            </div><!-- End .container -->
        </div><!-- End .cart -->
    </div><!-- End .page-content -->
</main><!-- End .main -->
@endsection