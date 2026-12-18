@extends('admin.master')

@section('page-title')
All Supplier
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Supplier All Data </h4>
                            <a href="{{ route('add.supplier') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Supplier</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Supplier Name</th> 
                                        <th>Supplier Number</th> 
                                        <th>Supplier Adress</th> 
                                        <th>Supplier Email</th> 
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($supplier as $key => $item)
                                    <tr>
                                        <td> {{ $item->id }} </td>
                                        <td> {{ $item->name }} </td> 
                                        <td> {{ $item->mobile_no }} </td> 
                                        <td> {{ $item->email }} </td> 
                                        <td> {{ $item->adress }} </td> 
                                        <td>
                                            <a href="{{ route('edit.supplier', $item->id) }}" class="btn btn-info">Edit</a>        
                                            
                                            <!-- class="delete-btn" checked -->
                                            <a href="{{ route('delete.supplier', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to delete this?')">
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