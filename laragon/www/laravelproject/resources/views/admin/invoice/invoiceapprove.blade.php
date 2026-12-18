@extends('admin.master')

@section('page-title')
Invoice Approve
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            @php
                            $payment = App\Models\Payment::where('invoice_id', $invoice->id)->first();
                            @endphp
                            <h4 class="card-title"># Invoice No{{ $invoice->invoice_no }} - {{ date('d-m-y', strtotime($invoice->date)) }}</h4>
                            <a href="{{ Route('pending.invoice') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;"><i class="fas fa-list"></i> Pending Product Listing</a>
                            
                            <table class="table table-dark">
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

                                <table class="table table-dark">
                                    <thead>
                                        <tr>
                                            <th>sl</th>
                                            <th>category</th>
                                            <th>Product Name</th>
                                            <th style="background-color: purple;">Current Stock</th>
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
                                                <td style="background-color: purple;">{{ $detail['product']['quantity'] ?? 0 }}</td>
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
                                            <td><strong>{{ $total_sum }}</strong></td>
                                        </tr>

                                        <!-- Discount Amount -->
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Discount</strong></td>
                                            <td><strong>{{ $payment->discount_amount ?? 0 }}</strong></td>
                                        </tr>

                                        <!-- Paid Amount -->
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Paid Amount</strong></td>
                                            <td><strong>{{ $payment->paid_amount ?? 0 }}</strong></td>
                                        </tr>

                                        <!-- Due Amount -->
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Due Amount</strong></td>
                                            <td><strong>{{ $payment->due_amount ?? 0 }}</strong></td>
                                        </tr>

                                        <!-- Grand Total -->
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Grand Total</strong></td>
                                            <td><strong>{{ $total_sum - ($payment->discount_amount ?? 0) }}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <button type="submit" class="btn btn-info">Approve Invoice</button>
                            </form>

                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</div>
@endsection