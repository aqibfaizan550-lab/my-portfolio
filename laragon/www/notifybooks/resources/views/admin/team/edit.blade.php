@extends('admin.Backend_layout.master')

@section('page_title')
Edit Team
@endsection

@section('breadcrumb')

<li><a href="#"><i class="fa fa-user-plus"></i> Team</a></li>
<li><strong>Edit Team</strong></li>

@endsection

@section('main-content')
<section class="content">
<!-- SELECT2 EXAMPLE -->
<!-- form start -->
<form name="editform" id="editform" method="POST" action="{{ Route('team.update', $team->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')
<div class="box box-primary">
<!-- /.box-header -->
<div class="box-body">
    <!-- row start -->
    <div class="row">
        <div class="col-xs-6">

            <div class="form-group @error('fullname') has-error @enderror">
                <label for="fullname">Fullname <span class="text text-red">*</span></label>
                <input type="text" name="fullname" class="form-control" id="fullname" placeholder="Fullname" value="{{ old('fullname', $team->fullname) }}">
                @error('fullname')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('designation') has-error @enderror">
                <label for="designation">Designation <span class="text text-red">*</span></label>
                <input type="text" name="designation" class="form-control" id="designation" placeholder="Designation" value="{{ old('designation', $team->designation) }}">
                @error('designation')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Telephone</label>
                <input type="text" name="telephone" class="form-control" id="telephone" placeholder="Telephone" value="{{  $team->telephone }}">
            </div>

            <div class="form-group">
                <label for="mobile">Mobile</label>
                <input type="text" name="mobile" class="form-control" id="mobile" placeholder="Mobile" value="{{ $team->mobile }}">
            </div>

            <div class="form-group @error('email') has-error @enderror">
                <label for="email">Email <span class="text text-red">*</span></label>
                <input type="text" name="email" class="form-control" id="email" placeholder="Email" value="{{ old('email', $team->email) }}">
                @error('email')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter ...">{{ $team->description }}</textarea>
            </div> -->
        </div>

        <div class="col-xs-6">
            <div class="form-group">
                <label for="team_img">Team Image <span class="text text-red">*</span></label>
                <input type="file" name="team_img" class="form-control" id="team_img">
            </div>

            <div class="form-group @error('facebook_id') has-error @enderror">
                <label for="facebook_id">Facebook ID <span class="text text-red">*</span></label>
                <input type="text" name="facebook_id" class="form-control" id="facebook_id" placeholder="Facebook ID" value="{{ old('facebook_id', $team->facebook_id) }}">
                @error('facebook_id')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('twitter_id') has-error @enderror">
                <label for="twitter_id">Twitter ID <span class="text text-red">*</span></label>
                <input type="text" name="twitter_id" class="form-control" id="twitter_id" placeholder="Twitter ID" value="{{ old('twitter_id', $team->twitter_id) }}">
                @error('twitter_id')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('pinterest_id') has-error @enderror">
                <label for="pinterest_id">Pinterest ID <span class="text text-red">*</span></label>
                <input type="text" name="pinterest_id" class="form-control" id="pinterest_id" placeholder="Pinterest ID"  value="{{ old('pinterest_id', $team->pinterest_id) }}">
                @error('pinterest_id')
                <span class="label label-danger">{{ $message }}</span>
                @enderror
            </div>

            
        </div>
    </div>
    <!-- row end -->
</div>
<!-- /.box-body -->
<div class="box-footer">
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ Route('team.all') }}" type="reset" class="btn btn-danger">Cancel</a>
</div>
</div>
<!-- /.box -->
<!-- form end -->
</form>
</section>
@endsection
