@extends('admin.master')
@section('page-title')
Manage Header
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Manage Header</h2>
        </div>
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <a href="#" id="activeAll" class="btn btn-primary tip" data-toggle="tooltip" title="Active Selected"><i class="fa fa-eye"></i></a>
                            <a href="#" id="deactiveAll" class="btn btn-primary tip" data-toggle="tooltip" title="Deactive Selected"><i class="fa fa-eye-slash"></i></a>
                            <a href="#" id="deleteAll" class="btn btn-primary tip" data-toggle="tooltip" title="Delete Selected"><i class="fa fa-trash"></i></a>
                            <a href="{{ route('header.add') }}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
                        </div>
                    </div>
                        
                    <br>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width:1%">
                                    <div class="checkbox check-default">
                                        <input id="checkbox" type="checkbox" value="1" class="checkall">
                                        <label for="checkbox"></label>
                                    </div>
                                </th>
                                <th style="width:50%">Phone Number</th>
                                <th style="width:30%">Logo</th>
                                <th style="width:20%">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($headers as $header)
                                <tr>
                                    <td>
                                        <div class="checkbox check-default">
                                            <input id="checkbox{{ $header->id }}" type="checkbox" value="{{ $header->id }}">
                                            <label for="checkbox{{ $header->id }}"></label>
                                        </div>
                                    </td>
                                    <td>{{ $header->phone_number }}</td>
                                    <td>
                                        <!-- Fixed: Use $header->logo instead of $header->image -->
                                        <img src="{{ asset('storage/' . $header->logo) }}" width="80" alt="{{ $header->title }}">
                                    </td>
                                    <td>
                                        <a href="{{ route('header.edit', $header->id) }}" class="label label-info"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('header.delete', $header->id) }}" class="label label-important"><i class="fa fa-trash-o"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <span class="label label-danger">No Record Found</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection