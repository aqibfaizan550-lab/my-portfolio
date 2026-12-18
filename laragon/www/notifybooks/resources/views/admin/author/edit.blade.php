@extends('admin.backend_layout.master')
@section('page_title')
  Edit Author
@endsection
@section('breadcrumb')
    <li><a href="#"><i class="fa fa-pencil"></i> Author</a></li>
    <li><strong>Edit Author</strong></li>
@endsection

@section('main-content')
<section class="content">

        <!-- SELECT2 EXAMPLE -->
        <!-- form start -->
         <form name="formEdit" id="formEdit" method="POST" action="{{ Route('author.update', $author->id)}}" enctype="multipart/form-data">
          @csrf
          @method('PUT')
        <div class="box box-primary">
          <!-- /.box-header -->
          <div class="box-body">
            <!-- row start -->
            <div class="row">
              <div class="col-xs-6">
                <div class="form-group @error('title') has-error @enderror">
                  <label for="title">Title <span class="text text-red">*</span></label>
                  <input type="text" name="title" class="form-control" id="title" placeholder="Title" value="{{ old('title', $author->title) }}">
                  @error('title')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group @error('slug') has-error @enderror">
                  <label for="slug">Slug <span class="text text-red">*</span></label>
                  <input type="text" name="slug" class="form-control" id="slug" placeholder="Slug" value="{{ old('slug', $author->slug) }}" readonly>
                  @error('slug')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-group @error('designation') has-error @enderror">
                  <label for="designation">Designation <span class="text text-red">*</span></label>
                  <input type="text" name="designation" class="form-control" id="designation" placeholder="Designation" value="{{ old('designation', $author->designation) }}">
                  @error('designation')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-group @error('dob') has-error @enderror">
                  <label for="dob">Date of birth: <span class="text text-red">*</span></label>
                  <input type="date" name="dob" class="form-control" id="dob" placeholder="Date of Birth" value="{{ old('dob', $author->dob) }}">
                  @error('dob')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group @error('email') has-error @enderror">
                  <label for="email">Email <span class="text text-red">*</span></label>
                  <input type="email" name="email" class="form-control" id="email" placeholder="Email" value="{{ old('email', $author->email) }}">
                  @error('email')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-group @error('country') has-error @enderror">
                  <label>Country <span class="text text-red">*</span></label>
                  <select name="country" id="country" class="form-control select2" style="width: 100%;">
                    <option value="none">-- Select Country --</option>
                    <option value="pakistan">Pakistan</option>
                    <option value="bangladesh">Bangladesh</option>
                  </select>
                   @error('country')
                    <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="phone">Phone</label>
                  <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone" value="{{$author->phone}}">
                </div>

                <div class="form-group">
                  <label>Description</label>
                  <textarea name="description" id="description" class="form-control" rows="5"
                    placeholder="Enter ...">{{$author->title}}</textarea>
                </div>
              </div>

              <div class="col-xs-6">
                <div class="form-group">
                  <label for="author_img">Author Image <span class="text text-red">*</span></label>
                  <input type="file" name="author_img" class="form-control" id="author_img">
                </div>
                <div class="form-group">
                  <label for="facebook_id">Facebook ID</label>
                  <input type="text" name="facebook_id" class="form-control" id="facebook_id" placeholder="Facebook ID" value="{{$author->facebook_id}}">
                </div>

                <div class="form-group">
                  <label for="twitter_id">Twitter ID</label>
                  <input type="text" name="twitter_id" class="form-control" id="twitter_id" placeholder="Twitter ID" value="{{$author->twitter_id}}">
                </div>

                <div class="form-group">
                  <label for="youtube_id">YouTube ID</label>
                  <input type="text" name="youtube_id" class="form-control" id="youtube_id" placeholder="YouTube ID" value="{{$author->youtube_id}}">
                </div>
                <div class="form-group">
                  <label for="pinterest_id">Pinterest ID</label>
                  <input type="text" name="pinterest_id" class="form-control" id="pinterest_id"
                    placeholder="Pinterest ID" value="{{$author->pinterest_id}}">
                </div>
                <div class="form-group">
                  <label>Author Feature</label>
                  <select name="author_feature" id="author_feature" class="form-control select2" style="width: 100%;">
                    <option value="no" {{ $author->author_feature == 'no' ? 'selected' : '' }}>NO</option>
                    <option value="yes" {{ $author->author_feature == 'yes' ? 'selected' : '' }}>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- row end -->

          </div>
          <!-- /.box-body -->
          <div class="box-footer">
            <button type="update" class="btn btn-primary">Update</button>
            <a href="{{ Route('author.all') }}" class="btn btn-danger">Cancel</a>
          </div>
        </div>
        <!-- /.box -->

        <!-- form end -->

      </section>
@endsection
