@extends('admin.master')
@section('page-title')
Add faq
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add faq</h2>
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
                  <form action="{{ Route('faq.update', $faq->id) }}" method="post">
                    @csrf
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="question" id="question" class="form-control" placeholder="question">{{ $faq->question }}</textarea>
                      </div>
                    </div>
                   
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="answer" id="answer" class="form-control" placeholder="answer">{{ $faq->answer }}</textarea>
                      </div>
                    </div>


                    <div class="row form-row">
                      <div class="col-md-12">
                        <select name="faq_category" id="faq_category" class="form-control select2">
                          <option value="">Select Category</option>
                          @foreach ($categories as $category)
                              <option value="{{ $category->id }}" {{ (isset($faq) && $faq->faq_category == $category->id) ? 'selected' : '' }}>
                                  {{ $category->title ?? $category->name }}
                              </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('faq.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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