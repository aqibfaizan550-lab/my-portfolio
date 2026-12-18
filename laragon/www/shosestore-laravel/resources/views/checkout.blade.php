@extends('frontend_layout.master')
@section('page-title')
Checkout
@endsection
@section('main-content')
<main class="main">
    <div class="page-header text-center" style="background-image: url('assets-front/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">Checkout<span>Shop</span></h1>
        </div><!-- End .container -->
    </div><!-- End .page-header -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="checkout">
            <div class="container">
                <div class="checkout-discount">
                </div><!-- End .checkout-discount -->
                    <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    {{-- Order ID dynamic pass karne ke liye --}}
                    <input type="hidden" name="order_id" value="{{ request()->query('order_id') }}">

                    <div class="row">
                        <div class="col-lg-9">
                            <h2 class="checkout-title">Billing Details</h2><!-- End .checkout-title -->
                            
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="first_name">First Name *</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name" required>
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name" required>
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <label for="company_name">Company Name (Optional)</label>
                            <input type="text" class="form-control" name="company_name" id="company_name">

                            <label for="country">Country *</label>
                            <input type="text" class="form-control" name="country" id="country" required>

                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="city">Town / City *</label>
                                    <input type="text" class="form-control" name="city" id="city" required>
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label for="state">State / County *</label>
                                    <input type="text" class="form-control" name="state" id="state" required>
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="post_code">Postcode / ZIP *</label>
                                    <input type="text" class="form-control" name="post_code" id="post_code">
                                </div><!-- End .col-sm-6 -->

                                <div class="col-sm-6">
                                    <label for="phone">Phone *</label>
                                    <input type="tel" class="form-control" name="phone" id="phone" required>
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->

                            <label for="email_adress">Email address *</label>
                            <input type="email" class="form-control" name="email_adress" id="email_adress" required>

                        </div><!-- End .col-lg-9 -->

                        <aside class="col-lg-3">
                            <div class="summary">
                                <h3 class="summary-title">Your Order</h3><!-- End .summary-title -->

                                <table class="table table-summary">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($cartDetails as $item)
                                            <tr>
                                                <td>
                                                    <a href="#">{{ $item['product_title'] }}</a>
                                                    <small class="d-block text-muted">Qty: {{ $item['qty'] }}</small>
                                                </td>
                                                <td>${{ number_format($item['item_total'], 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">No order items found.</td>
                                            </tr>
                                        @endforelse

                                        <tr class="summary-subtotal">
                                            <td>Subtotal:</td>
                                            <td>${{ number_format($grandTotal, 2) }}</td>
                                        </tr><!-- End .summary-subtotal -->

                                        <tr class="summary-total">
                                            <td>Total:</td>
                                            <td>${{ number_format($grandTotal, 2) }}</td>
                                        </tr><!-- End .summary-total -->
                                    </tbody>
                                </table><!-- End .table table-summary -->

                                <button type="submit" class="btn btn-outline-primary-2 btn-order btn-block">
                                    <span class="btn-text">Place Order</span>
                                    <span class="btn-hover-text">Proceed to Checkout</span>
                                </button>
                            </div><!-- End .summary -->
                        </aside><!-- End .col-lg-3 -->
                    </div><!-- End .row -->
                    </form>
            </div><!-- End .container -->
        </div><!-- End .checkout -->
    </div><!-- End .page-content -->
</main><!-- End .main -->
@endsection