@extends('admin.master')
@section('page-title')
Add footerlinks
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add footerlinks</h2>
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
                  <form action="{{ Route('footerlinks.update', $footerlink->id) }}" method="post">
                    @csrf
                  <div class="row form-row">
                      <div class="col-md-12">
                        <input name="page_name" id="page_name" value="{{ $footerlink->page_name }}" type="text"  class="form-control" placeholder="Title">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="page_link" id="page_link" value="{{ $footerlink->page_link }}" type="text"  class="form-control" placeholder="Slug">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <label for="Page Position">Page position</label>
                        <select name="position" id="position" class="form-control">
                          <option value="usefull_links" {{ strtolower($footerlink->position) == 'usefull_links' ? 'selected' : '' }}>Usefull Link</option>
                          <option value="my_account" {{ strtolower($footerlink->position) == 'my_account' ? 'selected' : '' }}>My account</option>
                          <option value="customer_service" {{ strtolower($footerlink->position) == 'customer_service' ? 'selected' : '' }}>Customer Services</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('footerlinks.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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