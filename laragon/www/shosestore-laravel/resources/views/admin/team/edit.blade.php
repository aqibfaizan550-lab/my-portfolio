@extends('admin.master')
@section('page-title')
Add team
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add team</h2>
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
                  <form action="{{ Route('team.update', $team->id) }}" enctype="multipart/form-data" method="post">
                    @csrf

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="name" id="name" value="{{ $team->name }}" class="form-control" placeholder="name">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="designation" id="designation" value="{{ $team->designation }}" class="form-control" placeholder="designation">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="file" name="team_image" id="team_image" value="{{ $team->team_image }}" class="form-control">
                      </div>
                    </div>


                  <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="description" style="width: 500px; height: 100px;" id="description" class="form-control" placeholder="description">{{ $team->description }}</textarea>
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="facebook_id_link" id="facebook_id_link" value="{{ $team->facebook_id_link }}" type="text"  class="form-control" placeholder="facebook id link">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="youtube_id_link" id="youtube_id_link" value="{{ $team->youtube_id_link }}" type="text"  class="form-control" placeholder="youtube id link">
                      </div>
                    </div>


                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="instagram_id_link" id="instagram_id_link" value="{{ $team->instagram_id_link }}" type="text"  class="form-control" placeholder="instagram id link">
                      </div>
                    </div>



                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('team.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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