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

                                                        <h1 class="text-center">Search Result for: <strong>{{ $supplier_info->name ?? 'N/A' }}</strong></h1>
                                                        <br>

                                                        <table class="table table-white">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sl</th>
                                                                    <th>Supplier Name</th>
                                                                    <th>Category Name</th>
                                                                    <th>Product Name</th>
                                                                    <th class="text-end">Current Stock</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $total_stock = 0;
                                                                @endphp

                                                                @forelse($alldata as $key => $item)
                                                                    @php
                                                                        $prod_item = App\Models\Product::find($item->id);
                                                                        $supplier = App\Models\Supplier::find($prod_item->supplier_id ?? null);
                                                                        $category = App\Models\Category::find($item->category_id);
                                                                        $total_stock += ($item->quantity ?? 0);
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $key + 1 }}</td>
                                                                        <td>{{ $supplier->name ?? 'N/A' }}</td>
                                                                        <td>{{ $category->name ?? 'N/A' }}</td>
                                                                        <td>{{ $item->name }}</td>
                                                                        <td class="text-end">
                                                                            <span class="badge text-black font-size-13">{{ $item->quantity ?? 0 }}</span>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="5" class="text-center text-danger">No record found</td>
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