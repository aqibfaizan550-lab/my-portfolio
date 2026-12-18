@extends('admin.master')

@section('page-title')
Pending Invoice
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Invoice Pending Data </h4>
                            <a href="{{ Route('add.invoice') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Product</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Customer Name</th> 
                                        <th>invoice No</th> 
                                        <th>Date</th> 
                                        <th>Description</th>     
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($alldata as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td> 

                                        @php
                                            $payment = DB::table('payments')->where('invoice_id', $item->id)->first();
                                            $customer = $payment ? DB::table('customers')->where('id', $payment->customer_id)->first() : null;
                                        @endphp

                                        <td>{{ $customer->name ?? 'N/A' }}</td>
                                        <td>{{ $item->invoice_no ?? 'N/A' }}</td> 
                                        <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                        <td>{{ $item->description }}</td>

                                        <td>{{ $payment->total_amount ?? 'N/A' }}</td>
                                        
                                        <td>
                                            @if ($item->status == '0')
                                                <button class="btn btn-warning">Pending</button>
                                                @else
                                                <button class="btn btn-success">Approval</button>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ Route('invoice.approved', $item->id) }}" class="btn btn-dark sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to approved this?')">
                                                <i class="fas fa-check-circle"></i>
                                            </a>

                                            <a href="{{ Route('invoice.delete', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to delete this?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No record found</td>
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