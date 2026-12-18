@extends('admin.master')
@section('page-title')
All Category
@endsection
@section('main-content')
        <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Manage Category</h2>
        </div>
        <!-- END PAGE TITLE -->
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="col-md-14">
            <div class="grid simple ">
                <div class="grid-body no-border">
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <a href="#" id="activeAll" class="btn btn-primary tip" data-toggle="tooltip" title="Active Selected"><i class="fa fa-eye"></i></a>
                            <a href="#" id="deactiveAll" class="btn btn-primary tip" data-toggle="tooltip" title="Deactive Selected"><i class="fa fa-eye-slash"></i></a>
                            <a href="#" id="deleteAll" class="btn btn-primary tip" data-toggle="tooltip" title="Delete Selected"><i class="fa fa-trash"></i></a>
                            <a href="{{Route('category.add')}}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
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
                                <th style="width:40%">Title</th>
                                <th style="width:40%">slug</th>
                                <th style="width:10%">Manage</th>
                            </tr>
                        </thead>
                        @forelse($categories as $category)
                        <tbody>
                            <tr>
                                <td>
                                    <div class="checkbox check-default">
                                        <input id="checkbox" type="checkbox" value="1" class="checkall">
                                        <label for="checkbox"></label>
                                    </div>
                                </td>
                                <td>{{$category->title}}</td>
                                <td>{{$category->slug}}</td>
                                <td>
                                    <a href="{{ Route('category.edit', $category->id) }}" class="label label-info"> <i class="fa fa-edit"></i></a>
                                    <a href="{{ Route('category.delete', $category->id) }}" class="label label-important "> <i class="fa fa-trash-o"></i></a>
                                </td>
                            </tr>
                        </tbody>
                        @empty

                        <div class="label label-danger">
                            No Record Found
                        </div>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
@endsection