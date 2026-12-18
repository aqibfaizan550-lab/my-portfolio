@extends('frontend_layout.master')
@section('page-title')
Category
@endsection
@section('main-content')
<div class="container">
    <h2>Category: {{ $category->title }}</h2>
    
    <div class="row">
        @forelse($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card">
                    @if (empty($post->product_image) || $post->product_image == 'No image found')
                        <img src="{{ asset('uploads/no-img.png') }}" width="240" height="240" alt="No Image Available">
                    @else
                        <img src="{{ asset('storage/' . $post->product_image) }}" width="240" height="240" alt="{{ $post->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ Str::limit($post->description, 100) }}</p>
                        <a href="" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="alert alert-warning">Is category mein filhal koi products nahi hain.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center">
        {{ $posts->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection