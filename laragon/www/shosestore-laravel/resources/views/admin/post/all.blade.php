@extends('admin.master')
@section('page-title')
Manage post
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Manage post</h2>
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
                            <a href="{{ route('post.add') }}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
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
                                <th style="width:20%">Category</th>
                                <th style="width:20%">post Image</th>
                                <th style="width:10%">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>
                                        <div class="checkbox check-default">
                                            <input id="checkbox{{ $post->id }}" type="checkbox" value="{{ $post->id }}">
                                            <label for="checkbox{{ $post->id }}"></label>
                                        </div>
                                    </td>
                                    <td>{{ $post->title }}</td>
                                    <td>{{ $post->category->title }}</td>
                                    <td>
                                        <!-- Fixed: Use $product->product_image instead of $product->image -->
                                            @if(trim($post->post_image) == 'No image found' || empty($post->post_image))
                                                <img src="{{ asset('uploads/no-img.png') }}" width="100" height="100" alt="No Image Available">
                                            @else
                                                <img src="{{ asset('storage/' . $post->post_image) }}" width="100" height="100" alt="{{ $product->title ?? 'Product Image' }}">
                                            @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('post.edit', $post->id) }}" class="label label-info"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('post.delete', $post->id) }}" class="label label-important"><i class="fa fa-trash-o"></i></a>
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