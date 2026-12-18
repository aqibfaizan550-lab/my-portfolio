@extends('admin.Backend_layout.master')

@section('page_title')
Edit Media
@endsection

@section('breadcrumb')
<li><a href="#"><i class="fa fa-film"></i> Media</a></li>
<li><strong>Edit Media</strong></li>
@endsection

@section('main-content')
<section class="content">

  <!-- SELECT2 EXAMPLE -->
  <!-- form start -->
   <form name="formEdit" id="formEdit" method="POST" action="{{ Route('media.update', $media->id) }}" enctype="multipart/form-data">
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
                  <input type="text" name="title" class="form-control" id="title" placeholder="Title" value="{{ old('title',$media->title) }}">
                  @error('title')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('slug') has-error @enderror">
                <label for="slug">Slug <span class="text text-red">*</span></label>
                  <input type="text" name="slug" class="form-control" id="slug" placeholder="Slug" value="{{ old('slug',$media->slug) }}">
                  @error('slug')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('media_type') has-error @enderror">
                  <label>Media Type <span class="text text-red">*</span></label>
                  <select name="media_type" id="media_type" class="form-control" style="width: 100%;">
                    <option value="none">-- Select Media Type --</option>
                    <option value="slider"{{ old('media_type',$media->media_type) == 'slider' ? 'selected' : ''}}>Slider</option>
                    <option value="gallery"{{ old('media_type',$media->media_type) == 'gallery' ? 'selected' : '' }}>Gallery</option>
                  </select>
                  @error('media_type')
                  <div class="label label-danger">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              
            <div class="col-xs-6">
                <div class="form-group">
                  <label for="media_img">Media Image <span class="text text-red">*</span></label>
                  <input type="file" name="media_img" class="form-control" id="media_img">
                </div>
                <div class="form-group">
                  <label>Description</label>
                  <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter ...">{{ $media->description }}</textarea>
                  </div>
              </div>
        </div>

          <!-- row end -->

    </div>
    <!-- /.box-body -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ Route('media.all') }}" type="reset" class="btn btn-danger">Cancel</a>
      </div>
  </div>
  <!-- /.box -->

  <!-- form end -->
</form>
</section>
@endsection