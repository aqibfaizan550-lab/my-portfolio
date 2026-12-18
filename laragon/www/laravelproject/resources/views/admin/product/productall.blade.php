@extends('admin.master')

@section('page-title')
All Product
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Product All Data </h4>
                            <a href="{{ Route('add.product') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Product</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Product Name</th> 
                                        <th>Supplier</th> 
                                        <th>Category</th> 
                                        <th>Unit</th>     
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($product as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td> 
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->supplier->name ?? 'N/A' }}</td>
                                        <td>{{ $item->category->name ?? 'N/A' }}</td>
                                        <td>{{ $item->unit->name ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ Route('product.edit', $item->id) }}" class="btn btn-info">Edit</a>        
                                            <a href="{{ Route('product.delete', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to delete this?')">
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