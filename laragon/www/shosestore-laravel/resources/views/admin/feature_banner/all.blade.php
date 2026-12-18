@extends('admin.master')

@section('page-title')
Manage Feature Banners
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Manage Feature Banners</h2>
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
                            <a href="{{ route('admin.feature_banner.add') }}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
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
                                <th style="width:15%">Slot Position</th>
                                <th style="width:20%">Title</th>
                                <th style="width:20%">Subtitle</th>
                                <th style="width:15%">Image</th>
                                <th style="width:10%">Status</th>
                                <th style="width:19%">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($banners as $banner)
                                <tr>
                                    <td>
                                        <div class="checkbox check-default">
                                            <input id="checkbox{{ $banner->id }}" type="checkbox" value="{{ $banner->id }}">
                                            <label for="checkbox{{ $banner->id }}"></label>
                                        </div>
                                    </td>
                                    <td><span class="label label-info">{{ strtoupper($banner->banner_type) }}</span></td>
                                    <td>{{ $banner->title }}</td>
                                    <td>{{ $banner->subtitle ?? 'N/A' }}</td>
                                    <td>
                                        @if($banner->image)
                                            <img src="{{ asset('storage/' . $banner->image) }}" width="80" alt="{{ $banner->title }}">
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($banner->status == 1)
                                            <span class="label label-success">Active</span>
                                        @else
                                            <span class="label label-important">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.feature_banner.edit', $banner->id) }}" class="label label-info"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('admin.feature_banner.delete', $banner->id) }}" onclick="return confirm('Are you sure?')" class="label label-important"><i class="fa fa-trash-o"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <span class="label label-important">No Record Found</span>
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