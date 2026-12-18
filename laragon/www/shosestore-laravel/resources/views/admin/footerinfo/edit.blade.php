@extends('admin.master')
@section('page-title')
Add footerinfo
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add footerinfo</h2>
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
                  <form action="{{ Route('footerinfo.update', $footerinfo->id) }}" method="post">
                    @csrf
                  <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="description" id="description" class="form-control" placeholder="description">{{ $footerinfo->description }}</textarea>
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="facebook_id_link" value="{{ $footerinfo->facebook_id_link }}" id="facebook_id_link" type="text"  class="form-control" placeholder="facebook id link">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="youtube_id_link" value="{{ $footerinfo->youtube_id_link }}" id="youtube_id_link" type="text"  class="form-control" placeholder="youtube id link">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="twitter_id_link" value="{{ $footerinfo->twitter_id_link }}" id="twitter_id_link" type="text"  class="form-control" placeholder="twitter id link">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="instagram_id_link" value="{{ $footerinfo->instagram_id_link }}" id="instagram_id_link" type="text"  class="form-control" placeholder="instagram id link">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="pinterest_id_link" value="{{ $footerinfo->pinterest_id_link }}" id="pinterest_id_link" type="text"  class="form-control" placeholder="pinterest id link">
                      </div>
                    </div>


                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('footerinfo.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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