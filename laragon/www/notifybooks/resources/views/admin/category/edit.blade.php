@extends('admin.Backend_layout.master')

@section('page_title')
   Edit Category 
@endsection

@section('breadcrumb')
<li><a href="#"><i class="fa fa-list"></i>  Category</a></li>
<li><strong> Edit Category</strong></li>
@endsection

@section('main-content')
<section class="content">

      <!-- SELECT2 EXAMPLE -->
      <!-- form start -->
       <form name="formEdit" id="formEdit" method="POST" action="{{ Route('category.update', $category->id) }}" enctype="multipart/form-data">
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
                      <input type="text" name="title" class="form-control" id="title" placeholder="Title" value="{{ old('title', $category->title) }}">
                        @error('title')
                        <span class="label label-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="form-group @error('slug') has-error @enderror">
                    <label for="slug">Slug <span class="text text-red">*</span></label>
                      <input type="text" name="slug" class="form-control" id="slug" placeholder="Slug" value="{{ old('slug', $category->slug) }}">
                        @error('slug')
                        <span class="label label-danger">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter ...">{{ $category->description }}</textarea>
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