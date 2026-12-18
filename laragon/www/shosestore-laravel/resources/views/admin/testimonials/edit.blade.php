@extends('admin.master')
@section('page-title')
Add testimonial
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add testimonial</h2>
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
                  <form action="{{ Route('testimonials.update', $testimonials->id) }}" enctype="multipart/form-data" method="post">
                    @csrf
                  <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="comment" id="comment" class="form-control" placeholder="comment">{{ $testimonials->comment }}</textarea>
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="customer_name" id="customer_name" value="{{ $testimonials->customer_name }}" type="text"  class="form-control" placeholder="name">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="customer_image" id="customer_image" value="{{ $testimonials->customer_image }}" type="file"  class="form-control" placeholder="youtube id link">
                      </div>
                    </div>


                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('testimonials.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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