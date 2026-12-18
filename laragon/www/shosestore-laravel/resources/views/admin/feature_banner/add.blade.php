@extends('admin.master')

@section('page-title')
Add Feature Banner
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Add Feature Banner</h2>
        </div>
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="grid simple">
                                <div class="grid-body no-border">
                                    <div class="row column-seperation">
                                        <div class="col-md-12">
                                            <h4>Basic Information</h4>    
                                            <form action="{{ route('admin.feature_banner.store') }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                
                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Banner Slot Position *</label>
                                                        <select name="banner_type" class="form-control" required>
                                                            <option value="">Select Slot</option>
                                                            <option value="banner_1">Banner 1 (Top Left)</option>
                                                            <option value="banner_2">Banner 2 (Top Right)</option>
                                                            <option value="banner_3">Banner 3 (Bottom Large)</option>
                                                            <option value="banner_4">Banner 4 (Extra Slot)</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Title *</label>
                                                        <input name="title" id="title" type="text" class="form-control" placeholder="Title" required>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Subtitle</label>
                                                        <input name="subtitle" id="subtitle" type="text" class="form-control" placeholder="Subtitle">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Discount Text</label>
                                                        <input name="discount_text" id="discount_text" type="text" class="form-control" placeholder="e.g. up to 70% off">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Button Text</label>
                                                        <input name="button_text" id="button_text" type="text" class="form-control" value="SHOP NOW">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Button Link</label>
                                                        <input name="button_link" id="button_link" type="text" class="form-control" placeholder="e.g. /category/shoes">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Banner Image *</label>
                                                        <input name="image" id="image" type="file" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="1">Active</option>
                                                            <option value="0">Inactive</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-actions">
                                                    <button id="submit" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
                                                    <a href="{{ route('admin.feature_banner.all') }}" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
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