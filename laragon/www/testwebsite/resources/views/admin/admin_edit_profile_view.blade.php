@extends('admin.admin_profile_view')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
@section('page-title')
Edit {{ Auth::user()->name }}
@endsection
@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit profile</h4>
                        <form method="POST" action="{{ Route('store.profile') }}" enctype="multipart/form-data">           
                            @csrf                 
                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">name</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="name" value="{{ $editdata->name }}"  name="name">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">email</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="email" value="{{ $editdata->email }}"  name="email">
                            </div>
                        </div>
        
                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">username</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="name" value="{{ $editdata->username }}"  name="username">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Profile Image</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" name="profile_image" id="image">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-10">
                                <img id="showimage" src="{{ (!empty($editdata->profile_image)) ? url('upload/admin_image/'.$editdata->profile_image) : url('upload/no_image.jpg') }}" class="avatar-lg rounded" alt="profile image" style="width: 100px; height: 100px;">
                            </div>
                        </div>

                        <input type="submit" class="btn btn-rounded btn-info" value="Update Button">
                        </form>
                    </div>
                </div>
                </div>
        </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader(); 
            
            reader.onload = function(e){
                $('#showimage').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(e.target.files[0]); 
        });
    });
</script>
@endsection