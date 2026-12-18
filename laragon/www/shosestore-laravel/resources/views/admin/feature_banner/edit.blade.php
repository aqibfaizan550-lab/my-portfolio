@extends('admin.master')

@section('page-title')
Edit Feature Banner
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Edit Feature Banner ({{ strtoupper($banner->banner_type) }})</h2>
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
                                            <h4>Update Information</h4>    
                                            <form action="{{ route('admin.feature_banner.update', $banner->id) }}" method="post" enctype="multipart/form-data">
                                                @csrf

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Title *</label>
                                                        <input name="title" id="title" value="{{ $banner->title }}" type="text" class="form-control" placeholder="Title" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Subtitle</label>
                                                        <input name="subtitle" id="subtitle" value="{{ $banner->subtitle }}" type="text" class="form-control" placeholder="Subtitle">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Discount Text</label>
                                                        <input name="discount_text" id="discount_text" value="{{ $banner->discount_text }}" type="text" class="form-control" placeholder="Discount Text">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Button Text</label>
                                                        <input name="button_text" id="button_text" value="{{ $banner->button_text }}" type="text" class="form-control">
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-6">
                                                        <label>Button Link</label>
                                                        <input name="button_link" id="button_link" value="{{ $banner->button_link }}" type="text" class="form-control">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="1" {{ $banner->status == 1 ? 'selected' : '' }}>Active</option>
                                                            <option value="0" {{ $banner->status == 0 ? 'selected' : '' }}>Inactive</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label>Change Image</label>
                                                        <input name="image" id="image" type="file" class="form-control">
                                                        @if($banner->image)
                                                            <br>
                                                            <img src="{{ asset('storage/' . $banner->image) }}" width="100" alt="{{ $banner->title }}">
                                                        @endif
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