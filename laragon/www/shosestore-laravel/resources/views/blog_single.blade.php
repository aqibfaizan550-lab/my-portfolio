@extends('frontend_layout.master')
@section('page-title')
{{ $blogs->title }}
@endsection
@section('main-content')
<main class="main">
    <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Fullwidth With Sidebar</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->

    <div class="page-content">
        <div class="container">
            <figure class="entry-media">
                <div class="owl-carousel owl-simple owl-light owl-nav-inside" data-toggle="owl">
                @if (empty($blogs->post_image) || $blogs->post_image == 'No image found')
                    <img src="{{ asset('uploads/no-img.png') }}" style="height: 400px;" alt="No Image Available">
                @else
                    <img src="{{ asset('storage/' . $blogs->post_image) }}" style="height: 400px;" alt="{{ $blogs->title }}">
                @endif
                </div><!-- End .owl-carousel -->
            </figure><!-- End .entry-media -->
            <div class="row">
                <div class="col-lg-12">
                    <article class="entry single-entry">
                        <div class="entry-body">
                            <div class="entry-meta">
                                <span class="entry-author">
                                    by <a href="#">{{$blogs->user->name ?? 'admin'}}</a>
                                </span>
                                <span class="meta-separator">|</span>
                                <a href="#">{{date_format($blogs->created_at, 'Y-M-D')}}</a>
                                <span class="meta-separator">|</span>
                                <a href="#">2 Comments</a>
                            </div><!-- End .entry-meta -->

                            <h2 class="entry-title entry-title-big">
                                {{$blogs->title}}
                            </h2><!-- End .entry-title -->

                            <div class="entry-cats">
                                in <a href="#">{{$blogs->category->title}}</a>,
                            </div><!-- End .entry-cats -->

                            <div class="entry-content editor-content">
                                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Phasellus hendrerit. Pellentesque aliquet nibh nec urna. In nisi neque, aliquet vel, dapibus id, mattis vel, nisi. Sed pretium, ligula sollicitudin laoreet viverra, tortor libero sodales leo, eget blandit nunc tortor eu nibh. Nullam mollis. Ut justo. Suspendisse potenti.</p>

                                <p>Sed egestas, ante et vulputate volutpat, eros pede semper est, vitae luctus metus libero eu augue. Morbi purus libero, faucibus adipiscing, commodo quis, gravida id, est. Sed lectus. Praesent elementum hendrerit tortor. Sed semper lorem at felis. Vestibulum volutpat, lacus a <a href="#">ultrices sagittis</a>, mi neque euismod dui, eu pulvinar nunc sapien ornare nisl. Phasellus pede arcu, dapibus eu, fermentum et, dapibus sed, urna.</p>

                                <div class="pb-1"></div><!-- End .pb-1 -->

                                <p>Morbi purus libero, faucibus adipiscing, commodo quis, gravida id, est. Sed lectus. Praesent elementum hendrerit tortor. Sed semper lorem at felis. Vestibulum volutpat, lacus a ultrices sagittis, mi neque euismod dui, eu pulvinar nunc sapien ornare nisl. Phasellus pede arcu, dapibus eu, fermentum et, dapibus sed, urna. Morbi interdum mollis sapien. Sed ac risus. Phasellus lacinia, magna a ullamcorper laoreet, lectus arcu pulvinar risus, vitae facilisis libero dolor a purus. </p>

                                <div class="pb-1"></div><!-- End .pb-1 -->

                                <h3>Morbi interdum mollis sapien.</h3>

                                <p>Sed pretium, ligula sollicitudin laoreet viverra, tortor libero sodales leo, eget blandit nunc tortor eu nibh. Nullam mollis. Ut justo. Suspendisse potenti. Sed egestas, ante et vulputate volutpat, eros pede semper est, vitae luctus metus libero eu augue. Morbi purus libero, faucibus adipiscing, commodo quis, gravida id, est. Sed lectus. </p>

                                <p>Praesent <a href="#">elementum hendrerit</a> tortor. Sed semper lorem at felis. Vestibulum volutpat, lacus a ultrices sagittis, mi neque euismod dui, eu pulvinar nunc sapien ornare nisl. Phasellus pede arcu, dapibus eu, fermentum et, dapibus sed, urna.</p>
                            </div><!-- End .entry-content -->

                            <div class="entry-footer row no-gutters flex-column flex-md-row">

                        </div><!-- End .entry-body -->

                        <div class="entry-author-details">

                            <div class="author-body">
                                <div class="author-header row no-gutters flex-column flex-md-row">
                                    <div class="col">
                                        <h4><a href="#">{{ $blogs->user->name ?? 'Admin' }}</a></h4>
                                    </div><!-- End .col -->
                                    <div class="col-auto mt-1 mt-md-0">
                                        <a href="#" class="author-link">View all posts by {{$blogs->user->name ?? 'Admin'}} <i class="icon-long-arrow-right"></i></a>
                                    </div><!-- End .col -->
                                </div><!-- End .row -->

                            </div><!-- End .author-body -->
                        </div><!-- End .entry-author-details-->
                    </article><!-- End .entry -->



                    <div class="related-posts">
                        <h3 class="title">Related Posts</h3><!-- End .title -->
                        
                        <div class="owl-carousel owl-simple" data-toggle="owl" 
                            data-owl-options='{
                                "nav": false, 
                                "dots": true,
                                "margin": 20,
                                "loop": false,
                                "responsive": {
                                    "0": {
                                        "items":1
                                    },
                                    "480": {
                                        "items":2
                                    },
                                    "768": {
                                        "items":3
                                    }
                                }
                            }'>
                            
                            @forelse($relatedPosts as $related)
                                <article class="entry entry-grid">
                                    <figure class="entry-media">
                                        <a href="{{ route('blog.single', $related->slug) }}">
                                            @if (empty($related->post_image) || $related->post_image == 'No image found')
                                                <img src="{{ asset('uploads/no-img.png') }}" style="height: 300px;" alt="No Image Available">
                                            @else
                                                <img src="{{ asset('storage/' . $related->post_image) }}" style="height: 300px;" alt="{{ $related->title }}">
                                            @endif
                                        </a>
                                    </figure><!-- End .entry-media -->

                                    <div class="entry-body">
                                        <div class="entry-meta">
                                            <a href="#">{{ $related->created_at->format('M d, Y') }}</a>
                                            <span class="meta-separator">|</span>
                                            <a href="#">{{ $related->comments_count ?? 0 }} Comments</a>
                                        </div><!-- End .entry-meta -->

                                        <h2 class="entry-title">
                                            <a href="{{ route('blog.single', $related->slug) }}">{{ $related->title }}</a>
                                        </h2><!-- End .entry-title -->

                                        <div class="entry-cats">
                                            in <a href="#">{{ $related->category->title }}</a>
                                        </div><!-- End .entry-cats -->
                                    </div><!-- End .entry-body -->
                                </article><!-- End .entry -->
                            @empty
                                <p class="text-center w-100">Is category mein koi aur related post nahi mil saki.</p>
                            @endforelse

                        </div><!-- End .owl-carousel -->
                    </div><!-- End .related-posts -->

                    <div class="comments">
                        <h3 class="title"><span id="comment-count-num">{{ $comment_count }}</span> Comments</h3>

                        <ul id="comments-list">
                            @forelse($comments as $comment)
                            <li>
                                <div class="comment">
                                    <div class="comment-body">
                                        <div class="comment-user">
                                            <h4><a href="#">{{ $comment->name }}</a></h4>
                                            <span class="comment-date">{{ date_format($comment->created_at, 'd-m-Y') }}</span>
                                        </div>
                                        <div class="comment-content">
                                            <p>{{ $comment->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @empty
                            <li id="no-comments-msg">
                                <div class="label label-danger">
                                    No comment in this post
                                </div>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="reply">
                        <div class="heading">
                            <h3 class="title">Leave A Reply</h3><!-- End .title -->
                            <p class="title-desc">Your email address will not be published. Required fields are marked *</p>
                        </div><!-- End .heading -->

                        <form action="{{ Route('comment.store') }}" method="POST" id="comment-form">
                            @csrf
                            <input type="hidden" name="post_id" id="post_id" value="{{ $blogs->id }}">
                            <label for="comment" class="sr-only">Comment</label>
                            <textarea name="comment" id="comment" cols="30" rows="4" class="form-control" required placeholder="Comment *"></textarea>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="sr-only">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required placeholder="Name *">
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="sr-only">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="Email *">
                                </div>
                            </div>

                            <button type="submit" id="submit-btn" class="btn btn-outline-primary-2">
                                <span>POST COMMENT</span>
                                <i class="icon-long-arrow-right"></i>
                            </button>
                        </form>
                    </div><!-- End .reply -->
                </div><!-- End .col-lg-9 -->


            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .page-content -->
</main><!-- End .main -->

@endsection
@section('script')
<script>
$(document).ready(function() {
    $('#comment-form').on('submit', function(e) {
        e.preventDefault(); 
        e.stopPropagation();

        let form = $(this);
        let formData = form.serialize();
        let submitBtn = $('#submit-btn');
        let btnText = submitBtn.find('span');
        let originalText = btnText.text();

        submitBtn.prop('disabled', true);
        btnText.text('POSTING...');

        $.ajax({
            url: form.attr('action'),
            type: "POST",
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                $('#no-comments-msg').remove();

                let newCommentHTML = `
                    <li>
                        <div class="comment">
                            <div class="comment-body">
                                <div class="comment-user">
                                    <h4><a href="#">${response.name}</a></h4>
                                    <span class="comment-date">${response.created_at}</span>
                                </div>
                                <div class="comment-content">
                                    <p>${response.comment}</p>
                                </div>
                            </div>
                        </div>
                    </li>
                `;

                $('#comments-list').append(newCommentHTML);

                let countElem = $('#comment-count-num');
                let currentCount = parseInt(countElem.text()) || 0;
                countElem.text(currentCount + 1);

                form[0].reset();
                submitBtn.prop('disabled', false);
                btnText.text(originalText);
            },
            error: function(xhr) {
                alert('Something went wrong. Please try again.');
                submitBtn.prop('disabled', false);
                btnText.text(originalText);
            }
        });
    });
});
</script>
@endsection