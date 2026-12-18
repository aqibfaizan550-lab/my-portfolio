@extends('admin.master')
@section('page-title')
Add Product
@endsection

@section('main-content')
<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Add Product</h2>
        </div>
        
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="grid simple">
                    <div class="grid-title no-border">
                        <h4>Product <span class="semi-bold">Information</span></h4>
                    </div>
                    <div class="grid-body no-border">
                        <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Title -->
                            <div class="form-group">
                                <label class="form-label" for="title">Product Title <span class="text-danger">*</span></label>
                                <input name="title" id="title" type="text" class="form-control" placeholder="Enter Product Title" required>
                            </div>

                            <!-- Slug & Price Row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="slug">Slug (Auto-generated)</label>
                                        <input name="slug" readonly id="slug" type="text" class="form-control" placeholder="auto-slug" style="background-color: #f5f5f5;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="price">Price ($)</label>
                                        <input name="price" id="price" type="text" class="form-control" placeholder="e.g. 1000">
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
                                                <option value="{{ $category->id }}">{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="for">Target Audience (For)</label>
                                        <select name="for" id="for" class="form-control">
                                            <option value="">Select Gender/Age Group</option>
                                            <option value="men">Men</option>
                                            <option value="women">Women</option>
                                            <option value="kids">Kids</option>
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
                                            <option value="stock">In Stock</option>
                                            <option value="out_of_stock">Out Of Stock</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="parent_category">Parent Category</label>
                                        <select name="parent_category" id="parent_category" class="form-control">
                                            <option value="">Select Parent Category</option>
                                            <option value="top_selling">Top Selling</option>
                                            <option value="on_trend">On Trend</option>
                                            <option value="top_rated">Top Rated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Write product description here..."></textarea>
                            </div>

                            <!-- Image Upload -->
                            <div class="form-group">
                                <label class="form-label" for="product_image">Product Image <span class="text-danger">*</span></label>
                                <input name="product_image" id="product_image" type="file" class="form-control" required>
                            </div>

                            <!-- Buttons -->
                            <div class="form-actions" style="margin-top: 20px;">
                                <button class="btn btn-success btn-cons" type="submit"><i class="fa fa-save"></i> Save Product </button>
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