@extends('admin.Backend_layout.master')

@section('page_title')
Create Media
@endsection

@section('breadcrumb')

<li><a href="#"><i class="fa fa-film"></i> Media</a></li>
<li><strong>Create Media</strong></li>

@endsection

@section('main-content')

<section class="content">

  <!-- SELECT2 EXAMPLE -->
  <!-- form start -->
    <form name="formCreate" id="formEdit" method="POST" action="{{ Route('media.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="box box-primary">
    <!-- /.box-header -->
    <div class="box-body">
      <!-- row start -->
      <div class="row"> 
            <div class="col-xs-6">
              
              <div class="form-group @error('title') has-error @enderror">
                <label for="title">Title <span class="text text-red">*</span></label>
                  <input type="text" name="title" class="form-control" id="title" placeholder="Title">
                  @error('title')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('slug') has-error @enderror">
                <label for="slug">Slug <span class="text text-red">*</span></label>
                  <input type="text" name="slug" class="form-control" id="slug" placeholder="Slug">
                  @error('slug')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>
                <div class="form-group @error('media_type') has-error @enderror">
                  <label>Media Type <span class="text text-red">*</span></label>
                  <select name="media_type" id="media_type" class="form-control" style="width: 100%;">
                    <option value="none">-- Select Media Type --</option>
                    <option value="slider" >Slider</option>
                    <option value="gallery">Gallery</option>
                  </select>
                  @error('media_type')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>
              </div>
              
            <div class="col-xs-6 @error('media_img') has-error @enderror">
                <div class="form-group">
                  <label for="media_img">Media Image <span class="text text-red">*</span></label>
                  <input type="file" name="media_img" class="form-control" id="media_img">
                  @error('media_img')
                  <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>
                <div class="form-group">
                  <label>Description</label>
                  <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter ..."></textarea>
                  </div>
              </div>
        </div>

          <!-- row end -->

    </div>
    <!-- /.box-body -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="{{ Route('media.all') }}" type="reset" class="btn btn-danger">Cancel</a>
      </div>
  </div>
  <!-- /.box -->

  <!-- form end -->
</form>
</section>
@endsection