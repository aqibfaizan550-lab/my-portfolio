@extends('admin.master')
@section('page-title')
customer info
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>customer info</h2>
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
                  <form method="post">
                    @csrf
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required readonly name="cname" value="{{ $info->cname }}" id="cname" class="form-control" placeholder="enter your office cname">
                      </div>
                    </div>
                   
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required readonly name="cemail" value="{{ $info->cemail }}" id="cemail" class="form-control" placeholder="enter your cemail">
                      </div>
                    </div>


                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="email" required readonly name="csubject" value="{{ $info->csubject }}" id="csubject" class="form-control" placeholder="enter your csubject">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required readonly name="cphone" value="{{ $info->cphone }}" id="cphone" class="form-control" placeholder="enter your cphone">
                      </div>
                    </div>
                    
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea type="text" required readonly name="cmessage" id="cmessage" class="form-control">{{ $info->cmessage }}</textarea>
                      </div>
                    </div>


                    <div class="form-actions">
                          <a href="{{ Route('info.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Go back </a>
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