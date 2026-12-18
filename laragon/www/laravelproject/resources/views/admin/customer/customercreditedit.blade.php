@extends('admin.master')

@section('page-title')
Edit Customer Credit
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <div class="card-title">Edit Customer Credit</div>
                            <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="invoice-title">
                                                    <h4 class="float-end font-size-16"><strong>Invoice No # {{ $payment->invoice->invoice_no }}</strong></h4>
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
                                                            {{ date('d-m-y', strtotime($payment->invoice->date)) }}<br><br>
                                                        </address>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
        
                                        <div class="row">
                                            <div class="col-12">

                                                <!-- Single Form Start -->
                                                <form action="{{ route('customer.credit.update', $payment->invoice_id) }}" method="post">
                                                    @csrf
                                                    <div>
                                                        <div class="p-2">
                                                            <h3 class="font-size-16"><strong>Invoice summary</strong></h3>
                                                        </div>
                                                        <div class="">
                                                            <table class="table table-white">
                                                                <tr>
                                                                    <td><p class="mb-0">Name: <br><strong>{{ $payment['customer']['name'] ?? 'N/A' }}</strong></p></td>
                                                                    <td><p class="mb-0">mobile: <br><strong>{{ $payment['customer']['mobile_no'] ?? 'N/A' }}</strong></p></td>
                                                                    <td><p class="mb-0">email: <br><strong>{{ $payment['customer']['email'] ?? 'N/A' }}</strong></p></td>
                                                                </tr>
                                                            </table>
                                                            <br><br>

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

                                                                    @forelse($payment->invoice->invoice_detail ?? [] as $key => $detail)
                                                                        @php
                                                                            $total_sum += $detail->selling_price;
                                                                        @endphp
                                                                        <tr>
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

                                                                    <!-- Grand Total -->
                                                                    <tr class="table-light">
                                                                        <td colspan="6" class="text-end"><h4 class="m-0 font-size-18"><strong>Grand Total</strong></h4></td>
                                                                        <td><h4 class="m-0 font-size-18 text-success"><strong>{{ $total_sum - ($payment->discount_amount ?? 0) }}</strong></h4></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>

                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <label for="paid_status">Paid status</label>
                                                                    <!-- FIXED: name="paid_status" (small 's') -->
                                                                    <select name="paid_status" id="paid_status" class="form-select">
                                                                        <option value="partial_paid">partial paid</option>
                                                                        <option value="full_paid">full paid</option>
                                                                        <option value="full_due">full due</option>
                                                                    </select>

                                                                    <input type="text" name="paid_amount" id="paid_amount" class="form-control paid_amount" style="display: none;" placeholder="Enter Paid amount">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label for="date" class="form-label">Date</label>
                                                                    <input class="form-control" type="date" name="date" id="date" value="{{ date('Y-m-d') }}">
                                                                </div>
                                        
                                                                <div class="col-md-3">
                                                                    <button type="submit" style="margin-top: 30px;" class="btn btn-info">Invoice Update</button>
                                                                </div>                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <!-- Form End -->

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $(document).on('change', "#paid_status", function(){
            var paid_status = $(this).val();

            if(paid_status == 'partial_paid'){
                $('.paid_amount').show();
            } else {
                $('.paid_amount').hide();
            }
        });

        $('#paid_status').trigger('change');
    });
</script>