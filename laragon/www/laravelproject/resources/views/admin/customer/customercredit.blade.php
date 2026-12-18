@extends('admin.master')

@section('page-title')
All Customer
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Customer All Data </h4>
                            <a href="{{ Route('customer.credit.pdf') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Print Customer</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Customer Name</th> 
                                        <th>Invocie No</th> 
                                        <th>Date</th> 
                                        <th>Due Amount</th> 
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($alldata as $key => $item)
                                    <tr>
                                        <td> {{ $key + 1 }} </td>
                                        
                                        <!-- Customer Name -->
                                        <td> {{ $item->customer->name ?? 'N/A' }} </td> 
                                        
                                        <!-- Invoice No (Ya Invoice Name) -->
                                        <!-- Invoice No -->
                                        <td> {{ $item->invoice->invoice_no ?? ($item['invoice']['invoice_no'] ?? 'N/A') }} </td>                                        
                                        <!-- Date -->
                                        <td> 
                                            {{ isset($item->invoice->date) ? date('d-m-Y', strtotime($item->invoice->date)) : 'N/A' }} 
                                        </td> 
                                        
                                        <!-- Due Amount -->
                                        <td> {{ $item->due_amount ?? '0' }} </td> 
                                        
                                        <td>
                                            <a href="{{ route('customer.credit.edit', $item->invoice_id) }}" class="btn btn-info sm">Edit</a>        
                                            
                                            <a href="{{ route('customer.credit.view', $item->id) }}" class="btn btn-danger sm view-btn" title="Delete Data">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">No record found</td>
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