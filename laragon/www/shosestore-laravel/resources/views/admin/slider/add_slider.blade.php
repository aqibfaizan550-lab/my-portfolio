@extends('admin.master')
@section('page-title')
Add slider
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Add slider</h2>
        </div>
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="grid simple">
                                <div class="grid-body no-border">
                                    <div class="row column-seperation">
                                        <div class="col-md-6">
                                            <h4>Basic Information</h4>    
                                            <form action="{{ route('slider.store') }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <input name="title" id="title" type="text" class="form-control" placeholder="Title" required>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <input name="keyword" id="keyword" type="text" class="form-control" placeholder="keyword">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <input name="tagline" id="tagline" type="text" class="form-control" placeholder="tagline">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <!-- Name must be slider_image to match Controller -->
                                                        <input name="slider_image" id="slider_image" type="file" class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="form-actions">
                                                    <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                                                    <a href="{{ route('slider.all') }}" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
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
    </div>
</div>
@endsection