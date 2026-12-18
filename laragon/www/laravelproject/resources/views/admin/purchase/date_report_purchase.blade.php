@extends('admin.master')

@section('page-title')
date purchase
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">purchase date Data </h4>
                            <button class="btn btn-info" type="text">{{ $startDate }}</button> -
                            <button class="btn btn-success" type="text">{{ $endDate }}</button>
                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Purchase No</th> 
                                    <th>Supplier Name</th> 
                                    <th>Category</th> 
                                    <th>Product</th> 
                                    <th>Qty</th> 
                                    <th>Unit Price</th> 
                                    <th>Total Price</th> 
                                    <th>Date</th> 
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($alldata as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td> 
                                    <td>{{ $item->purchase_no ?? 'N/A' }}</td> 
                                    <td>{{ $item->supplier->name ?? 'N/A' }}</td>
                                    <td>{{ $item->category->name ?? 'N/A' }}</td>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td>{{ $item->buying_qty }}</td>
                                    <td>{{ $item->unit_price }}</td>
                                    <td>{{ $item->buying_price }}</td>
                                    <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-danger">No purchase record found</td>
                                </tr>
                                @endforelse
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</div>
@endsection