<?php if ( post_password_required() )  return; ?>
<?php if ( comments_open() ) : ?>
<div id="comments" class="row">
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-title">
                <h4>What other's say about : How ThePhone thriller..</h4>
                <hr>
            </div><!-- end widget-title -->

            <div class="comments">
                <div class="well">
                    <?php foreach ($comments as $comment) : ?>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object img-circle" src="<?php echo get_avatar_url( $comment ); ?>"
                                    alt="<?php echo comment_author(); ?>">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><?php echo comment_author(); ?></h4>
                            <div class="time-comment clearfix">
                                <small class="pull-left"><?php echo comment_date(); ?></small>
                            </div><!-- end time-comment -->
                            <?php if($comment->comment_approved == 0 ) : ?>
                            <p><?php _e('Your comment is awaiting moderation', 'notifylaptops'); ?>
                            </p>
                            <?php endif;?>
                            <p><?php comment_text(); ?></p>
                        </div>
                    </div><!-- end media -->
                    <?php endforeach;?>

                </div><!-- end well -->
            </div><!-- end collapse -->
        </div><!-- end widget -->
    </div><!-- end col -->
</div><!-- end row -->

    <div class="row">
            <div class="col-md-12">
                <div class="widget">
                    <div class="widget-title">
                        <h4>Leave a Comment</h4>
                        <hr>
        </div><!-- end widget-title -->

                <div class="commentform">
                <form name="commentform" id="commentform" method="POST" 
                action="<?php echo site_url( 'wp-comments-post.php' ); ?>" class="row">
                <input type="hidden" name="comment_post_ID" id="comment_post_ID" value="<?php echo $post->ID; ?>">
                    <div class="col-md-12 col-sm-12">
                        <label>Comment <span class="required">*</span></label>
                        <textarea name="comment" id="comment" class="form-control" placeholder=""></textarea>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <label>Name <span class="required">*</span></label>
                        <input name="author" id="author" type="text" class="form-control" placeholder="">
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <label>Email <span class="required">*</span></label>
                        <input name="email" id="email" type="email" class="form-control" placeholder="">
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label>Website</label>
                        <input name="url" id="url" type="text" class="form-control" placeholder="">
                    </div>

                    <div class="col-md-12 col-sm-12">
                        <input type="submit" value="Send Comment" class="btn btn-primary" />
                    </div>
                </form>
            </div><!-- end newsletter -->
        </div><!-- end widget -->
    </div><!-- end col -->
</div><!-- end row -->
<?php endif; ?>