@extends('frontend_layout.master')

@section('page-title')
Order Success
@endsection

@section('main-content')
<style>
    .thankyou-wrapper { background-color: #f8f6f3; padding: 50px 0; }
    .thankyou-card { background: #ffffff; border-radius: 16px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
    .thankyou-title { font-size: 32px; font-weight: 800; color: #111; margin-bottom: 12px; line-height: 1.2; }
    .thankyou-desc { color: #666; font-size: 14px; margin-bottom: 30px; }
    .billing-section-title { font-size: 18px; font-weight: 700; margin-bottom: 15px; color: #111; }
    .billing-table th, .billing-table td { border: none; padding: 6px 0; font-size: 14px; }
    .billing-table th { width: 90px; color: #111; font-weight: 700; }
    .billing-table td { color: #555; }
    .btn-track { background-color: #ff6b61; color: #fff; border-radius: 25px; padding: 12px 28px; font-weight: 600; border: none; display: inline-block; margin-top: 25px; transition: 0.3s ease; }
    .btn-track:hover { background-color: #e0554c; color: #fff; text-decoration: none; }
    .receipt-box { background-color: #f5f5f5; border-radius: 12px; padding: 25px; position: relative; }
    .receipt-title { font-size: 20px; font-weight: 800; margin-bottom: 20px; color: #111; }
    .meta-label { font-size: 11px; color: #888; text-transform: uppercase; display: block; margin-bottom: 2px; }
    .meta-val { font-size: 13px; font-weight: 700; color: #111; }
    .receipt-item { display: flex; align-items: center; margin-bottom: 15px; }
    .receipt-item img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; margin-right: 12px; }
    .receipt-item-info h6 { font-size: 14px; font-weight: 700; margin: 0; color: #111; }
    .receipt-item-info span { font-size: 12px; color: #777; }
    .receipt-item-price { margin-left: auto; font-weight: 700; font-size: 14px; color: #111; }
    .summary-divider { border-top: 1px solid #e0e0e0; margin: 15px 0; }
    .calc-row { display: flex; justify-content: space-between; font-size: 13px; color: #666; margin-bottom: 8px; }
    .calc-row.total-row { font-size: 16px; font-weight: 800; color: #111; margin-top: 10px; }
</style>

<div class="thankyou-wrapper">
    <div class="container">
        <div class="thankyou-card">
            <div class="row align-items-center">
                
                <!-- Dynamic Billing Address Section -->
                <div class="col-lg-6 mb-4 mb-lg-0 pr-lg-5">
                    <h1 class="thankyou-title">Thank you for your purchase!</h1>
                    <p class="thankyou-desc">
                        Your order will be processed within 24 hours during working days. We will notify you by email once your order has been shipped.
                    </p>

                    <h5 class="billing-section-title">Billing address</h5>
                    <table class="table billing-table">
                        <tr>
                            <th>Name</th>
                            <td>{{ $billing->first_name }} {{ $billing->last_name }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>
                                {{ $billing->state }}, {{ $billing->city }},<br>
                                {{ $billing->post_code ?? '' }} {{ $billing->country }}
                            </td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $billing->phone }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $billing->email_adress }}</td>
                        </tr>
                    </table>

                    <a href="{{ url('/') }}" class="btn-track">Back to Home</a>
                </div>

                <!-- Dynamic Order Summary Section -->
                <div class="col-lg-6 pl-lg-4">
                    <div class="receipt-box">
                        <h4 class="receipt-title">Order Summary</h4>
                        
                        <!-- Dynamic Metadata -->
                        <div class="row mb-4">
                            <div class="col-4">
                                <span class="meta-label">Date</span>
                                <span class="meta-val">{{ $billing->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="col-4">
                                <span class="meta-label">Order Number</span>
                                <span class="meta-val">{{ $orderId }}</span>
                            </div>
                            <div class="col-4">
                                <span class="meta-label">Payment Method</span>
                                <span class="meta-val">Cash On Delivery</span>
                            </div>
                        </div>

                        <!-- Dynamic Product List Loop -->
                        @foreach($cartDetails as $item)
                            <div class="receipt-item">
                                @if ($item['product_image'] == 'No image found')
                                    <img src="{{ asset('uploads/no-img.png') }}" alt="No Image">
                                @else
                                    <img src="{{ asset('storage/' . $item['product_image']) }}" alt="{{ $item['product_title'] }}">
                                @endif
                                <div class="receipt-item-info">
                                    <h6>{{ $item['product_title'] }}</h6>
                                    <span>Qty: {{ $item['qty'] }}</span>
                                </div>
                                <div class="receipt-item-price">${{ number_format($item['item_total'], 2) }}</div>
                            </div>
                        @endforeach

                        <div class="summary-divider"></div>

                        <!-- Dynamic Calculations -->
                        <div class="calc-row">
                            <span>Sub Total</span>
                            <span id="subtotal" data-value="{{ $grandTotal }}">${{ number_format($grandTotal, 2) }}</span>
                        </div>

                        <div class="calc-row">
                            <span>Tax (10%)</span>
                            <span id="tax-amount">$0.00</span>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="calc-row total-row">
                            <span>Order Total</span>
                            <span id="order-total">${{ number_format($grandTotal, 2) }}</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.min.js"></script>
<script>
// $(document).ready(function() {
//     // Direct JavaScript/jQuery calculation
//     let subtotal = parseFloat($('#subtotal').data('value')) || 0;
    
//     let tax = subtotal * 0.10;
//     let total = subtotal + tax;

//     $('#tax-amount').text('$' + tax.toFixed(2));
//     $('#order-total').text('$' + total.toFixed(2));
// });

$(document).ready(function(){
    let subtotal = parseFloat($('#subtotal')).data('value') || 0;
    let tax = subtotal * 0.10;
    let total = subtotal + tax;

    $("#tax-amount").text('$', tax.toFixed(2));
    $("#order-total").text('$', total.toFixed(2));
})
</script>
@endsection