@extends('admin.master')

@section('page-title')
print Invoice
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <div class="card-title">Print Invoice</div>
                            <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="invoice-title">
                                                    <h4 class="float-end font-size-16"><strong>Invoice No # {{ $invoice->invoice_no }}</strong></h4>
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
                                                    <div class="col-6 mt-4 ">
                                                        <address>
                                                            <strong>Order Date:</strong><br>
                                                            {{ date('d-m-y', strtotime($invoice->date)) }}<br><br>
                                                        </address>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
        
                                        <div class="row">
                                            <div class="col-12">
                                                <div>
                                                    @php
                                                    $payment = App\Models\Payment::where('invoice_id', $invoice->id)->first();
                                                    @endphp
                                                    
                                                    <div class="p-2">
                                                        <h3 class="font-size-16"><strong>Invoice summary</strong></h3>
                                                    </div>
                                                    <div class="">
                                                        <table class="table table-white">
                                                            <tr>
                                                                <td><p class="mb-0">Name: <strong>{{ $payment['customer']['name'] ?? 'N/A' }}</strong></p></td>
                                                                <td><p class="mb-0">mobile: <strong>{{ $payment['customer']['mobile'] ?? 'N/A' }}</strong></p></td>
                                                                <td><p class="mb-0">email: <strong>{{ $payment['customer']['email'] ?? 'N/A' }}</strong></p></td>
                                                                <td><p class="mb-0">customer Info:</p></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="4">
                                                                    <p class="mb-0">Description: <strong>{{ $invoice->description }}</strong></p>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <br><br>

                                                        <form action="{{ Route('approval.store', $invoice->id) }}" method="post">
                                                            @csrf

                                                            <table class="table table-white">
                                                                <thead>
                                                                    <tr>
                                                                        <th>sl</th>
                                                                        <th>category</th>
                                                                        <th>Product Name</th>
                                                                        <th>Current Stock</th>
                                                                        <th>quantity</th>
                                                                        <th>unit price</th>
                                                                        <th>selling price</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @php
                                                                        $total_sum = 0;
                                                                    @endphp

                                                                    @forelse($invoice->invoice_detail ?? [] as $key => $detail)
                                                                        @php
                                                                            $total_sum += $detail->selling_price;
                                                                        @endphp
                                                                        <tr>
                                                                            <!-- Hidden inputs -->
                                                                            <input type="hidden" name="category_id[]" value="{{ $detail->category_id }}">
                                                                            <input type="hidden" name="product_id[]" value="{{ $detail->product_id }}">
                                                                            <input type="hidden" name="selling_qty[{{ $detail->id }}]" value="{{ $detail->selling_qty }}">

                                                                            <td>{{ $key + 1 }}</td>
                                                                            <td>{{ $detail->category->name ?? 'N/A' }}</td>
                                                                            <td>{{ $detail->product->name ?? 'N/A' }}</td>
                                                                            <td>{{ $detail['product']['quantity'] ?? 0 }}</td>
                                                                            <td>{{ $detail->selling_qty }}</td>
                                                                            <td>{{ $detail->unit_price }}</td>
                                                                            <td>{{ $detail->selling_price }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="7" class="text-center text-danger">No record found</td>
                                                                        </tr>
                                                                    @endforelse

                                                                    <!-- Sub Total -->
                                                                    <tr>
                                                                        <td colspan="6" class="text-end"><strong>Sub total</strong></td>
                                                                        <td><strong style="font-weight: 700; font-size: 15px;">{{ $total_sum }}</strong></td>
                                                                    </tr>

                                                                    <!-- Discount Amount -->
                                                                    <tr>
                                                                        <td colspan="6" class="text-end"><strong>Discount</strong></td>
                                                                        <td><strong style="font-weight: 700; font-size: 15px;">{{ $payment->discount_amount ?? 0 }}</strong></td>
                                                                    </tr>

                                                                    <!-- Paid Amount -->
                                                                    <tr>
                                                                        <td colspan="6" class="text-end"><strong>Paid Amount</strong></td>
                                                                        <td><strong style="font-weight: 700; font-size: 15px;">{{ $payment->paid_amount ?? 0 }}</strong></td>
                                                                    </tr>

                                                                    <!-- Due Amount -->
                                                                    <tr>
                                                                        <td colspan="6" class="text-end"><strong>Due Amount</strong></td>
                                                                        <td><strong style="font-weight: 700; font-size: 15px;">{{ $payment->due_amount ?? 0 }}</strong></td>
                                                                    </tr>

                                                                    <!-- Grand Total (Bara aur numaya) -->
                                                                    <tr class="table-light">
                                                                        <td colspan="6" class="text-end"><h4 class="m-0 font-size-18"><strong>Grand Total</strong></h4></td>
                                                                        <td><h4 class="m-0 font-size-18 text-success"><strong>{{ $total_sum - ($payment->discount_amount ?? 0) }}</strong></h4></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>

                                                        </form>                                                        
                                                        <div class="d-print-none">
                                                            <div class="float-end">
                                                                <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light"><i class="fa fa-print"></i></a>
                                                                <a href="#" class="btn btn-primary waves-effect waves-light ms-2">Download</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
        
                                            </div>
                                        </div> <!-- end row -->
        
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</div>
@endsection