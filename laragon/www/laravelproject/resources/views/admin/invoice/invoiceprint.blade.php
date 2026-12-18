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
                            <h4 class="card-title">Invoice print Data </h4>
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
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($printdata as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td> 

                                        <td>{{ $item->payment->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $item->invoice_no ?? 'N/A' }}</td> 
                                        <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                        <td>{{ $item->description }}</td>

                                        <!-- Payment total amount -->
                                        <td>{{ $item->payment->total_amount ?? ($item->payment->estimated_amount ?? 'N/A') }}</td>

                                        <td>
                                            <a href="{{ Route('print.page', $item->id) }}" class="btn btn-danger">
                                                <i class="fa-solid fa-print"></i> Print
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