@extends('admin.master')

@section('page-title')
Pending Purchase
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Purchase All Data </h4>
                            <a href="{{ Route('add.purchase') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Purchase</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th style="white-space: nowrap">Purchase No</th> 
                                        <th>Date</th> 
                                        <th>Supplier</th> 
                                        <th>Category</th> 
                                        <th>Qty</th>     
                                        <th>Product Name</th>     
                                        <th>Status</th>     
                                        <th>Action</th>
                                    </tr>
                                </thead>

                            <tbody>
                                @forelse($alldata as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td> 
                                    <td>{{ $item->purchase_no }}</td>
                                    <td style="white-space: nowrap">{{ date('d-m-y', strtotime($item->date)) }}</td>
                                    <td>{{ $item['supplier']['name'] }}</td>
                                    <td>{{ $item['category']['name'] }}</td>
                                    <td>{{ $item->buying_qty }}</td>
                                    <td>{{ $item['product']['name'] }}</td>
                                    <td>
                                        @if ($item->status == '0')
                                            <span class="btn btn-warning">Pending</span>
                                        @else
                                            <span class="btn btn-success">Approved</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap">
                                        @if ($item->status == '0')
                                            <a href="{{ Route('purchase.approved', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure to approved this??')">
                                                <i class="fas fa-check-circle"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-danger">No record found</td>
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