@extends('admin.master')

@section('page-title')
Dashboard Overview
@endsection

@section('main-content')

@php
    use App\Models\Product;
    use App\Models\Category;

    $totalProducts = Product::count();
    $totalCategories = Category::count();
    $lowStockCount = Product::where('stock', 'stock')->count();
    $outOfStockCount = Product::where('stock', 'out_of_stock')->count();
    
    // Saare products record fetch karne ke liye
    $products = Product::latest()->get();
@endphp

<div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Dashboard Overview</h2>
        </div>
        <!-- END PAGE TITLE -->

        <!-- BEGIN PLACE PAGE CONTENT HERE -->
        <div class="row">
            <!-- Total Products -->
            <div class="col-md-3 col-vsm-6">
                <div class="tiles blue m-b-10">
                    <div class="tiles-body">
                        <div class="tiles-title text-black">TOTAL PRODUCTS</div>
                        <div class="heading"><span class="animate-number">{{ $totalProducts }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="col-md-3 col-vsm-6">
                <div class="tiles red m-b-10">
                    <div class="tiles-body">
                        <div class="tiles-title text-black">In Stock</div>
                        <div class="heading"><span class="animate-number">{{ $lowStockCount }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Total Categories -->
            <div class="col-md-3 col-vsm-6">
                <div class="tiles green m-b-10">
                    <div class="tiles-body">
                        <div class="tiles-title text-black">TOTAL CATEGORIES</div>
                        <div class="heading"><span class="animate-number">{{ $totalCategories }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Out of Stock -->
            <div class="col-md-3 col-vsm-6">
                <div class="tiles purple m-b-10">
                    <div class="tiles-body">
                        <div class="tiles-title text-black">OUT OF STOCK</div>
                        <div class="heading"><span class="animate-number">{{ $outOfStockCount }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS TABLE -->
        <div class="row m-t-20">
            <div class="col-md-12">
                <div class="grid simple ">
                    <div class="grid-title no-border">
                        <h4>All <span class="semi-bold">Products</span></h4>
                    </div>
                    <div class="grid-body no-border">
                        <table class="table table-hover no-more-tables">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('uploads/products/' . $product->image) }}" width="50" height="50" style="object-fit:cover; border-radius:4px;" />
                                        @else
                                            <span class="label">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->title ?? $product->name }}</td>
                                    <td>PKR {{ number_format($product->price, 2) }}</td>
                                    <td>
                                        @if($product->stock == 'stock')
                                            <span class="label label-success">In Stock</span>
                                        @else
                                            <span class="label label-important">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary btn-xs btn-mini"><i class="fa fa-edit"></i> Edit</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>

@endsection