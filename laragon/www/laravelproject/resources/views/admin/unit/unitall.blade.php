@extends('admin.master')

@section('page-title')
All Unit
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Unit All Data </h4>
                            <a href="{{ route('add.unit') }}" class="btn btn-dark waves-light waves-effect btn-rounded" style="float: right;">Add Unit</a>

                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th width="15%">Sl</th>
                                        <th>Unit Name</th> 
                                        <th width="20%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($unit as $key => $item)
                                    <tr>
                                        <td> {{ $item->id }} </td>
                                        <td> {{ $item->name }} </td> 
                                        <td>
                                            <a href="{{ route('unit.edit', $item->id) }}" class="btn btn-info">Edit</a>        
                                            
                                            <!-- class="delete-btn" checked -->
                                            <a href="{{ route('unit.delete', $item->id) }}" class="btn btn-danger sm delete-btn" title="Delete Data" onclick="return confirm('are you sure you want to delete this?')">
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