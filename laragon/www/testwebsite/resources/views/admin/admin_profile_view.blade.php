@extends('admin.master')
@section('page-title')
{{ Auth::user()->name }}
@endsection
@section('main-content')
<div class="main-content">
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="card"><br>
                    <center>
                    @if ($auth->profile_image == null)
                    <img class="rounded-circle avatar-xl" src="./upload/no-img.png" alt="Card image cap">
                    @else
                    <img class="rounded-circle avatar-xl" src="./upload/{{ $auth->profile_image }}" alt="Card image cap">
                    @endif
                    </center>
                    <div class="card-body">
                        <h4 class="card-title">Name : {{ Auth::user()->name }}</h4> <hr>
                        <h4 class="card-title">UserName : {{ Auth::user()->username }}</h4><hr>
                        <h4 class="card-title">Email : {{ Auth::user()->email }}</h4>

                        <a href="{{ Route('edit.profile') }}" class="btn btn-info btn-rounded p-2 waves-effect waves-light">Edit Profile</a>
                    </div>
                </div>
                </div>  
            </div>
        </div>
</div>
</div>
@endsection

<style>
.main-content{
    margin-left: 250px !important;  
}
</style>