@extends('admin.master')
@section('page-title')
Edit Product
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Edit Product</h2>
        </div>
        
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="grid simple">
                    <div class="grid-title no-border">
                        <h4>Product <span class="semi-bold">Information</span></h4>
                    </div>
                    <div class="grid-body no-border">
                        <form action="{{ route('product.update', $alldata->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Title -->
                            <div class="form-group">
                                <label class="form-label" for="title">Product Title <span class="text-danger">*</span></label>
                                <input name="title" id="title" value="{{ $alldata->title }}" type="text" class="form-control" placeholder="Enter Product Title" required>
                            </div>

                            <!-- Slug & Price Row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="slug">Slug (Auto-generated)</label>
                                        <input name="slug" readonly id="slug" value="{{ $alldata->slug }}" type="text" class="form-control" style="background-color: #f5f5f5;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="price">Price ($)</label>
                                        <input name="price" id="price" value="{{ $alldata->price }}" type="text" class="form-control" placeholder="e.g. 1000">
                                    </div>
                                </div>
                            </div>

                            <!-- Category & Target Audience Row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="category_id">Category</label>
                                        <select name="category_id" id="category_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ $alldata->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="for">Target Audience (For)</label>
                                        <select name="for" id="for" class="form-control">
                                            <option value="">Select Gender/Age Group</option>
                                            <option value="men" {{ strtolower($alldata->for) == 'men' ? 'selected' : '' }}>Men</option>
                                            <option value="women" {{ strtolower($alldata->for) == 'women' ? 'selected' : '' }}>Women</option>
                                            <option value="kids" {{ strtolower($alldata->for) == 'kids' ? 'selected' : '' }}>Kids</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock & Parent Category Row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="stock">Stock Availability</label>
                                        <select name="stock" id="stock" class="form-control">
                                            <option value="">-- Select Stock Type --</option>
                                            <option value="stock" {{ strtolower($alldata->stock) == 'stock' ? 'selected' : '' }}>In Stock</option>
                                            <option value="out_of_stock" {{ strtolower($alldata->stock) == 'out_of_stock' ? 'selected' : '' }}>Out Of Stock</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="parent_category">Parent Category</label>
                                        <select name="parent_category" id="parent_category" class="form-control">
                                            <option value="">Select Parent Category</option>
                                            <option value="top_selling" {{ strtolower($alldata->parent_category) == 'top_selling' ? 'selected' : '' }}>Top Selling</option>
                                            <option value="on_sale" {{ strtolower($alldata->parent_category) == 'on_sale' ? 'selected' : '' }}>On Sale</option>
                                            <option value="top_rated" {{ strtolower($alldata->parent_category) == 'top_rated' ? 'selected' : '' }}>Top Rated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Write product description here...">{{ $alldata->description }}</textarea>
                            </div>

                            <!-- Image Upload & Preview -->
                            <div class="form-group">
                                <label class="form-label" for="product_image">Product Image</label>
                                @if($alldata->product_image)
                                    <div style="margin-bottom: 10px;">
                                        <img src="{{ asset('storage/' . $alldata->product_image) }}" width="100" class="img-thumbnail" alt="Current Image">
                                        <small class="text-muted block">Current Image</small>
                                    </div>
                                @endif
                                <input name="product_image" id="product_image" type="file" class="form-control">
                            </div>

                            <!-- Buttons -->
                            <div class="form-actions" style="margin-top: 20px;">
                                <button class="btn btn-primary btn-cons" type="submit"><i class="fa fa-save"></i> Update Product </button>
                                <a href="{{ route('product.all') }}" class="btn btn-default btn-cons"><i class="fa fa-times"></i> Cancel </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection