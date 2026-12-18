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
                  <form action="{{ Route('category.update', $category->id) }}" method="post">
                    @csrf
                  <div class="row form-row">
                      <div class="col-md-12">
                        <input name="title" id="title" value="{{ $category->title }}" type="text"  class="form-control" placeholder="Title">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="slug" readonly id="slug" value="{{ $category->slug }}" type="text"  class="form-control" placeholder="Slug">
                      </div>
                    </div>
                           <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('category.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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