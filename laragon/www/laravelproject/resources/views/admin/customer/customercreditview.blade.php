@extends('admin.master')

@section('page-title')
Customer Credit Details
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <div class="card-title">Customer Credit View</div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="invoice-title">
                                        <h4 class="float-end font-size-16">
                                            <strong>Invoice No # {{ $payment->invoice->invoice_no ?? 'N/A' }}</strong>
                                        </h4>
                                        <h3>
                                            <img src="/assets/images/logo-sm.png" alt="logo" height="24">
                                        </h3>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-6 mt-4">
                                            <address>
                                                <strong>Easy Shopping mall:</strong><br>
                                                Karachi jamshed road<br>
                                                support@email.com
                                            </address>
                                        </div>
                                        <div class="col-6 mt-4 text-end">
                                            <address>
                                                <strong>Order Date:</strong><br>
                                                {{ !empty($payment->invoice->date) ? date('d-m-Y', strtotime($payment->invoice->date)) : 'N/A' }}<br><br>
                                            </address>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Information Summary -->
                            <div class="p-2">
                                <h3 class="font-size-16"><strong>Customer Information</strong></h3>
                            </div>

                            <table class="table table-bordered mb-4">
                                <tr>
                                    <td><strong>Name:</strong> {{ $payment->customer->name ?? 'N/A' }}</td>
                                    <td><strong>Mobile:</strong> {{ $payment->customer->mobile_no ?? 'N/A' }}</td>
                                    <td><strong>Email:</strong> {{ $payment->customer->email ?? 'N/A' }}</td>
                                </tr>
                            </table>

                            <!-- Invoice Items Summary -->
                            <div class="p-2">
                                <h3 class="font-size-16"><strong>Invoice Summary</strong></h3>
                            </div>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Category</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Selling Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_sum = 0;
                                    @endphp

                                    @forelse($payment->invoice->invoice_detail ?? [] as $key => $detail)
                                        @php
                                            $total_sum += $detail->selling_price;
                                        @endphp
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $detail->category->name ?? 'N/A' }}</td>
                                            <td>{{ $detail->product->name ?? 'N/A' }}</td>
                                            <td>{{ $detail->selling_qty }}</td>
                                            <td>{{ $detail->unit_price }}</td>
                                            <td>{{ $detail->selling_price }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-danger">No items record found</td>
                                        </tr>
                                    @endforelse

                                    <!-- Sub Total -->
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Sub Total</strong></td>
                                        <td><strong>{{ $total_sum }}</strong></td>
                                    </tr>

                                    <!-- Discount Amount -->
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Discount</strong></td>
                                        <td><strong>{{ $payment->discount_amount ?? 0 }}</strong></td>
                                    </tr>

                                    <!-- Paid Amount -->
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Paid Amount</strong></td>
                                        <td><strong>{{ $payment->paid_amount ?? 0 }}</strong></td>
                                    </tr>

                                    <!-- Due Amount -->
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Due Amount</strong></td>
                                        <td><strong class="text-danger">{{ $payment->due_amount ?? 0 }}</strong></td>
                                    </tr>

                                    <!-- Grand Total -->
                                    <tr class="table-light">
                                        <td colspan="5" class="text-end"><h5 class="m-0"><strong>Grand Total</strong></h5></td>
                                        <td><h5 class="m-0 text-success"><strong>{{ $total_sum - ($payment->discount_amount ?? 0) }}</strong></h5></td>
                                    </tr>
                                </tbody>
                            </table>

                                     <!-- Updated Payment Details History Table -->
                            <div class="p-2 mt-4">
                                <h3 class="font-size-16"><strong>Paid Details History</strong></h3>
                            </div>

                            <table class="table table-bordered">
                                <thead>
                                    <tr class="table-light">
                                        <th>Sl</th>
                                        <th>Date</th>
                                        <th>Amount Paid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $payment_Details = App\Models\PaymentDetail::where('invoice_id', $payment->invoice_id)->get();
                                        $total_paid = 0;
                                    @endphp

                                    @forelse($payment_Details as $key => $detail)
                                        @php
                                            // Column name fallback check (dono columns check karega)
                                            $amount = $detail->current_paid_amount ?? $detail->paid_amount ?? 0;
                                            $total_paid += $amount;
                                        @endphp
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ !empty($detail->date) ? date('d-m-Y', strtotime($detail->date)) : 'N/A' }}</td>
                                            <td><strong>{{ number_format($amount, 2) }}</strong></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No payment details history found.</td>
                                        </tr>
                                    @endforelse

                                    <!-- Total History Row -->
                                    <tr class="table-light">
                                        <td colspan="2" class="text-end"><strong>Total Paid Amount:</strong></td>
                                        <td><strong class="text-success" style="font-size: 16px;">{{ number_format($total_paid, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="d-print-none mt-4">
                                <div class="float-end">
                                    <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light"><i class="fa fa-print"></i> Print</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</div>
@endsection