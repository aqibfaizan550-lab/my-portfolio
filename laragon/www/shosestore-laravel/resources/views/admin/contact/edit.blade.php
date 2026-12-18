@extends('admin.master')
@section('page-title')
Add contact
@endsection
@section('main-content')
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Add contact</h2>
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
                  <form action="{{ Route('contact.update', $contact->id) }}" method="post">
                    @csrf
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="location" value="{{ $contact->location }}" id="location" class="form-control" placeholder="enter your office location">
                      </div>
                    </div>
                   
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="number" value="{{ $contact->number }}" id="number" class="form-control" placeholder="enter your number">
                      </div>
                    </div>


                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="email" required name="email" value="{{ $contact->email }}" id="email" class="form-control" placeholder="enter your email">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="facebook_id_link" value="{{ $contact->facebook_id_link }}" id="facebook_id_link" class="form-control" placeholder="enter your facebook id link">
                      </div>
                    </div>
                    
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="instagram_id_link" value="{{ $contact->instagram_id_link }}" id="instagram_id_link" class="form-control" placeholder="enter your instagram id link">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="twitter_id_link" value="{{ $contact->twitter_id_link }}" id="twitter_id_link" class="form-control" placeholder="enter your twitter id link">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="youtube_id_link" value="{{ $contact->youtube_id_link }}" id="youtube_id_link" class="form-control" placeholder="enter your youtube id link">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" required name="pinterest_id_link" value="{{ $contact->pinterest_id_link }}" id="pinterest_id_link" class="form-control" placeholder="enter your pinterest id link">
                      </div>
                    </div>


                    <div class="form-actions">
                          <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                          <a href="{{ Route('contact.all') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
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