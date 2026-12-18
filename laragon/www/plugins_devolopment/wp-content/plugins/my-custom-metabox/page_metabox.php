<?php 
    $post_id = isset($post->ID) ? $post->ID : "";

    $title = get_post_meta($post_id, "pmeta_title", true);
    $description = get_post_meta($post_id, "pmeta_description", true);

?>
<p>
    <label for="">Title</label>
    <input type="text" id="pmeta_title" name="pmeta_title" value="<?php echo $title; ?>" placeholder="Meta title...">
</p>

<p>
    <label for="">Description</label>
    <input type="text" id="pmeta_description" value="<?php echo $description; ?>" name="pmeta_description" placeholder="Meta description...">
</p>