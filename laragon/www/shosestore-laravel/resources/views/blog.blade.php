@extends('frontend_layout.master');
@section('page-title')
Blog
@endsection
@section('main-content')
<main class="main">
    <div class="page-header text-center" style="background-image: url('/assets-front/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">Blog Classic<span>Blog</span></h1>
        </div><!-- End .container -->
    </div><!-- End .page-header -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Classic</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    @forelse($blogs as $blog)
                    <article class="entry">
                    <figure class="entry-media">
                        <a href="#">
                            @if (empty($blog->post_image) || $blog->post_image == 'No image found')
                                <img src="{{ asset('uploads/no-img.png') }}" width="873" height="420" alt="No Image Available">
                            @else
                                <img src="{{ asset('storage/' . $blog->post_image) }}" width="873" height="420" alt="{{ $blog->title }}">
                            @endif
                        </a>
                    </figure><!-- End .entry-media -->

                    <div class="entry-body">
                        <div class="entry-meta">
                            <span class="entry-author">
                                by <a href="#">{{ $blog->user->name ?? 'Admin' }}</a>
                            </span>
                            <span class="meta-separator">|</span>
                            <a href="#">{{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</a>
                        </div><!-- End .entry-meta -->

                        <h2 class="entry-title">
                            <a href="{{ Route('blog.single', $blog->slug) }}">{{ $blog->title }}</a>
                        </h2><!-- End .entry-title -->

                        @if(!empty($blog->category))
                        <div class="entry-cats">
                            in <a href="#">{{ $blog->category->category_name ?? $blog->category->title }}</a>
                        </div><!-- End .entry-cats -->
                        @endif

                        <div class="entry-content">
                            <p>{{ Str::limit(strip_tags($blog->description), 200) }}</p>
                            <a href="#" class="read-more">Continue Reading</a>
                        </div><!-- End .entry-content -->
                    </div><!-- End .entry-body -->
                    </article><!-- End .entry -->
                    @empty
                    <div class="alert alert-danger text-center">No record found</div>
                    @endforelse

                    {{ $blogs->links('vendor.pagination.custom') }}
                </div><!-- End .col-lg-9 -->

                <aside class="col-lg-3">
                    <div class="sidebar">
                        <div class="widget widget-search">
                            <h3 class="widget-title">Search</h3><!-- End .widget-title -->

                            <form action="/blog" method="GET">
                                <label for="ws" class="sr-only">Search in blog</label>
                                    <input type="text" name="q" class="form-control pull-right"
                                        placeholder="Search" value="{{ request()->get('q') ?? '' }}">
                                <button type="submit" class="btn"><i class="icon-search"></i><span class="sr-only">Search</span></button>
                            </form>
                        </div><!-- End .widget -->

                        <div class="widget widget-cats">
                            <h3 class="widget-title">Categories</h3><!-- End .widget-title -->

                            <ul>

                                @foreach($categories as $category)
                                    <li><a href="{{ route('category.single', $category->slug) }}">{{$category->title}}<span>{{ $category->posts_count }}</span></a></li>
                                @endforeach
                            </ul>
                        </div><!-- End .widget -->

                        <div class="widget">
                            <h3 class="widget-title">Popular Posts</h3><!-- End .widget-title -->

                            <ul class="posts-list">
                                @forelse($popular_post as $post)
                                <li>
                                    <figure>
                                        <a href="#">
                                        @if (empty($blog->post_image) || $blog->post_image == 'No image found')
                                            <img src="{{ asset('uploads/no-img.png') }}" width="80" height="80" alt="No Image Available">
                                        @else
                                            <img src="{{ asset('storage/' . $blog->post_image) }}" width="80" height="80" alt="{{ $blog->title }}">
                                        @endif
                                        </a>
                                    </figure>

                                    <div>
                                        <span>{{date_format($post->created_at, 'Y-M-D')}}</span>
                                        <h4><a href="#">{{$post->title}}</a></h4>
                                    </div>
                                </li>
                                @empty
                                <div class="label label-danger">No record found</div>
                                @endforelse
                            </ul><!-- End .posts-list -->
                        </div><!-- End .widget -->



                        <div class="widget widget-text">
                            <h3 class="widget-title">About Blog</h3><!-- End .widget-title -->

                            <div class="widget-text-content">
                                <p>This is our blog you can get information of our post in this blog page</p>
                            </div><!-- End .widget-text-content -->
                        </div><!-- End .widget -->
                    </div><!-- End .sidebar -->
                </aside><!-- End .col-lg-3 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .page-content -->
</main><!-- End .main -->
@endsection