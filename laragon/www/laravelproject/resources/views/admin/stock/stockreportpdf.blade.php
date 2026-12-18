@extends('admin.master')

@section('page-title')
Stock Wise Report
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <div class="card-title">
                                <a href="{{ route('stock.report.wise') }}" class="btn btn-dark waves-effect waves-light btn-rounded d-print-none" style="float: right;">
                                    <i class="fa fa-arrow-left"></i> Back
                                </a>
                                <h4>Stock Report</h4>
                            </div>
                            <br> 
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="invoice-title">
                                                        <h4 class="float-end font-size-16">
                                                            <strong>Date: {{ date('d-m-Y') }}</strong>
                                                        </h4>
                                                        <h3>
                                                            <img src="{{ asset('assets/images/logo-sm.png') }}" alt="logo" height="24">
                                                        </h3>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-6 mt-4">
                                                            <address>
                                                                <strong>Easy Shopping Mall</strong><br>
                                                                Karachi Jamshed Road<br>
                                                                support@email.com
                                                            </address>
                                                        </div>
                                                        <div class="col-6 mt-4 text-end">
                                                            <address>
                                                                <strong>Report Type:</strong><br>
                                                                @if(request('search_by') == 'supplier')
                                                                    Supplier Wise
                                                                @elseif(request('search_by') == 'product')
                                                                    Product Wise
                                                                @else
                                                                    All Stock
                                                                @endif
                                                            </address>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
            
                                            <div class="row">
                                                <div class="col-12">
                                                    <div>
                                                        <div class="p-2">
                                                            <h3 class="font-size-16"><strong>Supplier Details</strong></h3>
                                                        </div>
                                                       
                                                        @php
                                                            $supplier_info = null;
                                                            if(request('search_by') == 'supplier') {
                                                                $supplier_info = App\Models\Supplier::find(request('supplier_id'));
                                                            } elseif(request('search_by') == 'product' && isset($alldata[0])) {
                                                                $prod = App\Models\Product::find($alldata[0]->id);
                                                                $supplier_info = App\Models\Supplier::find($prod->supplier_id ?? null);
                                                            }
                                                        @endphp

                                                        <br>

                                                        <table id="datatable"
                                                            class="table table-bordered dt-responsive nowrap"
                                                            style="width:100%;">

                                                            <thead>
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Product Name</th>
                                                                    <th>Supplier</th>
                                                                    <th>Category</th>
                                                                    <th>Unit</th>
                                                                    <th>In Qty</th>
                                                                    <th>Out Qty</th>
                                                                    <th>Stock</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>

                                                                @forelse($alldata as $key => $item)

                                                                @php

                                                                // Total Purchase Qty
                                                                $buying_total = App\Models\Purchase::where('product_id', $item->id)
                                                                                ->sum('buying_qty');

                                                                // Total Sold Qty
                                                                $selling_total = App\Models\InvoiceDetail::where('product_id', $item->id)
                                                                                ->sum('selling_qty');

                                                                @endphp

                                                                <tr>

                                                                    <td>{{ $key + 1 }}</td>

                                                                    <td>{{ $item->name }}</td>

                                                                    <td>{{ optional($item->supplier)->name ?? 'N/A' }}</td>

                                                                    <td>{{ optional($item->category)->name ?? 'N/A' }}</td>

                                                                    <td>{{ optional($item->unit)->name ?? 'N/A' }}</td>

                                                                    <td>{{ $buying_total }}</td>

                                                                    <td>{{ $selling_total }}</td>

                                                                    <td>{{ $item->quantity }}</td>

                                                                </tr>

                                                                @empty

                                                                <tr>
                                                                    <td colspan="8" class="text-center text-danger">
                                                                        No Record Found
                                                                    </td>
                                                                </tr>

                                                                @endforelse

                                                            </tbody>

                                                        </table>


                                                        <div class="d-print-none mt-4">
                                                            <div class="float-end">
                                                                <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light">
                                                                    <i class="fa fa-print"></i> Print
                                                                </a>
                                                                <a href="javascript:window.print()" class="btn btn-primary waves-effect waves-light ms-2">Download</a>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
            
                                        </div>
                                    </div>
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