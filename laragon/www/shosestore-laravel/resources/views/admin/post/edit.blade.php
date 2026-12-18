@extends('admin.master')

@section('page-title')
Edit post
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Edit post</h2>
        </div>
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="grid simple">
                                <div class="grid-body no-border">
                                    <div class="row column-seperation">
                                        <div class="col-md-6">
                                            <h4>Basic Information</h4>    
                                            <form action="{{ route('post.update', $post->id) }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                
                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label class="form-label" for="title">Title</label>
                                                        <input name="title" id="title" type="text" class="form-control" placeholder="Title" value="{{ old('title', $post->title) }}" required>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label class="form-label" for="category_id">Category</label>
                                                        <select name="category_id" id="category_id" class="form-control">
                                                            <option value="">Select Category</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label class="form-label" for="slug">slug</label>
                                                        <input name="slug" id="slug" readonly type="text" class="form-control" placeholder="slug" value="{{ old('slug', $post->slug) }}">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label class="form-label" for="description">description</label>
                                                        <textarea name="description" id="description" class="form-control" placeholder="description">{{ old('description', $post->description) }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label class="form-label" for="post_image">Current Image</label>
                                                        @if($post->post_image)
                                                            <div style="margin-bottom: 10px;">
                                                                <img src="{{ asset('uploads/posts/' . $post->post_image) }}" alt="Post Image" width="100">
                                                            </div>
                                                        @endif
                                                        <input name="post_image" id="post_image" type="file" class="form-control">
                                                        <small class="text-muted">Leave blank if you don't want to change the image.</small>
                                                    </div>
                                                </div>

                                                <div class="form-actions" style="margin-top: 15px;">
                                                    <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Update </button>
                                                    <a href="{{ route('post.all') }}" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection