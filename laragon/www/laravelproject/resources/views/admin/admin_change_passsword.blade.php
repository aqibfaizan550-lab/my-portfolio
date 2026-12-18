@extends('admin.master')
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

                        <h4 class="card-title">Change Password</h4><br><br>

                        @if (count($errors))
                            @foreach ($errors->all() as $error)
                            <p class="alert alert-danger alert-dismessel fade show">{{ $error }}</p>
                            @endforeach
                        @endif
                        <form method="POST" action="{{ Route('update.password') }}" enctype="multipart/form-data">           
                            @csrf                 
                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">old password</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="name" name="old_password" id="old_password">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">new password</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="name" name="new_password" id="new_password">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="example-text-input" class="col-sm-2 col-form-label">confirm password</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="name" name="confirm_password" id="confirm_password">
                            </div>
                        </div>


                        <input type="submit" class="btn btn-rounded btn-info" value="Change Password">
                        </form>
                    </div>
                </div>
                </div>
        </div>
        </div>
    </div>
</div>

@endsection