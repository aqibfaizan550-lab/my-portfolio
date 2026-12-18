@extends('admin.Backend_layout.master')

@section('page_title')
Create Category 
@endsection

@section('breadcrumb')
<li><a href="#"><i class="fa fa-list"></i>  Category</a></li>
<li><strong>Create Category</strong></li>
@endsection

@section('main-content')
<section class="content">

  <!-- SELECT2 EXAMPLE -->
  <!-- form start -->
   <form name="formCreate" id="formCreate" method="POST" action="{{ Route('category.store') }}" enctype="multipart/form-data">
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
        <a href="{{ Route('category.all') }}" type="reset" class="btn btn-danger">Cancel</a>
      </div>
  </div>
  <!-- /.box -->

  <!-- form end -->
  </form>
</section>
@endsection