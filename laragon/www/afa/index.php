    <?php include 'partials/header.php';  ?>
    <div id="body">
		<section id="content">
	    <article>
			<h2>Introduction to Notify Sms</h2>
			<p>Lorem ipsum, dolor sit amet consectetur adipisicing, elit. Commodi inventore necessitatibus distinctio dolore placeat sunt, eaque animi beatae minus odio eveniet ipsa suscipit nemo magni magnam excepturi minima assumenda odit repellendus aliquam, id? Doloremque consequatur rem eum sequi officiis aspernatur voluptatibus eius sunt vel possimus, </p>		
		</article>
		<?php
			require_once 'config/dbc.php';
			$getallsms = mysqli_query($connection, "SELECT * FROM sms WHERE status='ACTIVE' ORDER BY id DESC LIMIT 20");
			while($viewallsms = mysqli_fetch_array($getallsms)){
		?>
		<article class="expanded">
			<h2><?php echo $viewallsms['title'];?></h2>
			<div class="article-info">
				Posted on <time datetime="2013-05-14"><?php echo $viewallsms['create_date'];?></time> 
				Posted by <a href="#" rel="author"><?php echo $viewallsms['member_id'];?></a>
				Posted in <a href="#" rel="author"><?php echo $viewallsms['category_id'];?></a>
			</div>
			<p><?php echo substr($viewallsms['content'], '0', '120'); ?>...</p>
		<a href="#" class="button">Read more</a>
		</article>
		<?php } ?>
        </section>
        
    <?php include 'partials/sidebar.php';  ?>
    <?php include 'partials/footer.php';  ?>

    