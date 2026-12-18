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
                            <a href="{{ Route('add.customer') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Customer</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Customer Name</th> 
                                        <th>Customer Number</th> 
                                        <th>Customer Adress</th> 
                                        <th>Customer Email</th> 
                                        <th>Customer Image</th> 
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($customer as $key => $item)
                                    <tr>
                                        <td> {{ $item->id }} </td>
                                        <td> {{ $item->name }} </td> 
                                        <td> {{ $item->mobile_no }} </td> 
                                        <td> {{ $item->email }} </td> 
                                        <td> {{ $item->adress }} </td> 
                                        <td>
                                        @if (empty($item->customer_image) || $item->customer_image == null)
                                            <img src="{{ asset('upload/admin_image/no-img.png') }}" class="avatar-sm rounded" alt="{{ $item->name }}" style="width: 50px; height: 50px;">
                                        @else
                                            <img src="{{ asset($item->customer_image) }}" class="avatar-sm rounded" alt="{{ $item->name }}" style="width: 50px; height: 50px;">
                                        @endif
                                        </td> 
                                        <td>
                                            <a href="{{ Route('customer.edit', $item->id  ) }}" class="btn btn-info">Edit</a>        
                                            
                                            <!-- class="delete-btn" checked -->
                                            <a href="{{ Route('customer.delete', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to delete this?')">
                                                <i class="fas fa-trash-alt"></i>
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