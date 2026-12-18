@extends('admin.master')
@section('page-title')
Add Category
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add Category</h2>
        </div>
        <!-- END PAGE TITLE -->
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
        <div class="col-md-12">
          <div class="grid simple">
            <div class="grid-title no-border">
            </div>
            <div class="grid-body no-border">
              <div class="row column-seperation">
                <div class="col-md-6">
                  <h4>Basic Information</h4>    
                <form action="{{ route('slider.update', $slider->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Agar Web.php me Route::put(...) hai -->

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="title" id="title" value="{{ $slider->title }}" type="text" class="form-control" placeholder="Title">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="keyword" id="keyword" value="{{ $slider->keyword }}" type="text" class="form-control" placeholder="keyword">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="tagline" id="tagline" value="{{ $slider->tagline }}" type="text" class="form-control" placeholder="tagline">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="slider_image" id="slider_image" type="file" class="form-control">
                      </div>
                    </div>

                    <div class="form-actions">
                      <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                      <a href="{{ route('slider.all') }}" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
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
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>

@endsection