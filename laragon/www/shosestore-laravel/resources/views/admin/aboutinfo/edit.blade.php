@extends('admin.master')
@section('page-title')
Add aboutinfo
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add aboutinfo</h2>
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
                  <form action="{{ Route('aboutinfo.update', $aboutinfo->id) }}" method="post">
                    @csrf
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="our_mission" id="our_mission"  class="form-control" style="width: 500px; height: 100px;" placeholder="our mission">{{$aboutinfo->our_mission}}</textarea>
                      </div>
                    </div>
                   
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="our_vision" id="our_vision"  class="form-control" style="width: 500px; height: 100px;" placeholder="our vision">{{$aboutinfo->our_vision}}</textarea>
                      </div>
                    </div>


                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="who_we_are" id="who_we_are"  class="form-control" style="width: 500px; height: 100px;" placeholder="who we are">{{$aboutinfo->who_we_are}}</textarea>
                      </div>
                    </div>


                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('aboutinfo.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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