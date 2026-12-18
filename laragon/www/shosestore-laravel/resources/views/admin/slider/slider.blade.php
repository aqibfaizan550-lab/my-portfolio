@extends('admin.master')
@section('page-title')
Manage Slider
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Manage Slider</h2>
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
                            <a href="{{ route('slider.add') }}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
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
                                <th style="width:30%">Title</th>
                                <th style="width:20%">Keyword</th>
                                <th style="width:20%">Tagline</th>
                                <th style="width:20%">Slider Image</th>
                                <th style="width:10%">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sliders as $slider)
                                <tr>
                                    <td>
                                        <div class="checkbox check-default">
                                            <input id="checkbox{{ $slider->id }}" type="checkbox" value="{{ $slider->id }}">
                                            <label for="checkbox{{ $slider->id }}"></label>
                                        </div>
                                    </td>
                                    <td>{{ $slider->title }}</td>
                                    <td>{{ $slider->keyword }}</td>
                                    <td>{{ $slider->tagline }}</td>
                                    <td>
                                        <!-- Fixed: Use $slider->slider_image instead of $slider->image -->
                                        <img src="{{ asset('storage/' . $slider->slider_image) }}" width="80" alt="{{ $slider->title }}">
                                    </td>
                                    <td>
                                        <a href="{{ route('slider.edit', $slider->id) }}" class="label label-info"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('slider.delete', $slider->id) }}" class="label label-important"><i class="fa fa-trash-o"></i></a>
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