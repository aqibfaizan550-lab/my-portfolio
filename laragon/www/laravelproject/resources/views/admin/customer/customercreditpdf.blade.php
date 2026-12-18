@extends('admin.master')

@section('page-title')
Print Invoice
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
                                        
                                        @php
                                            // Agar $alldata Collection (list) ho toh pehle item ko lein, warna direct object
                                            $invoice = is_a($alldata, 'Illuminate\Database\Eloquent\Collection') ? $alldata->first() : $alldata;
                                            
                                            // Invoice ID se Payment model fetch karein
                                            $payment = App\Models\Payment::where('invoice_id', $invoice->id ?? null)->first();
                                        @endphp

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="invoice-title">
                                                    <h4 class="float-end font-size-16">
                                                        <strong>Invoice No # {{ $invoice->invoice_no ?? ($invoice->invoiceDetails->name ?? 'N/A') }}</strong>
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
                                                    <div class="col-6 mt-4">
                                                        <address>
                                                            <strong>Order Date:</strong><br>
                                                            {{ isset($invoice->date) ? date('d-m-Y', strtotime($invoice->date)) : 'N/A' }}<br><br>
                                                        </address>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
        
                                        <div class="row">
                                            <div class="col-12">
                                                <div>
                                                    <div class="p-2">
                                                        <h3 class="font-size-16"><strong>Invoice summary</strong></h3>
                                                    </div>
                                                    <div class="">
                                                        <br><br>

                                                        <form action="{{ route('approval.store', $invoice->id ?? 0) }}" method="post">
                                                            @csrf
                                                            @forelse($alldata as $key => $item)
                                                            <table class="table table-white">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Sl</th>
                                                                        <th>Customer Name</th>
                                                                        <th>Invoice No</th>
                                                                        <th>Date</th>
                                                                        <th>Due Amount</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr>
                                                                    <td>{{ $key+1 }}</td>
                                                                    <td>{{ $item['customer']['name'] }}</td>
                                                                    <td>{{ $item['invoice']['invoice_no'] }}</td>
                                                                    <td>{{ $item['invoice']['date'] }}</td>
                                                                    <td>{{ $item->due_amount }}</td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                            @empty
                                                            <div class="label label-danger">No Record Found</div>
                                                            @endforelse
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