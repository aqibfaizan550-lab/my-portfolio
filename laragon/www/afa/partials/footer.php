<footer>
        <div class="footer-content">
            <ul>
            	<li><h4>Categories</h4></li>
                <?php
                    require_once 'config/dbc.php';
                    $getallcategories = mysqli_query($connection, "SELECT * FROM category WHERE status='ACTIVE'");
                    while($viewallcategories = mysqli_fetch_array($getallcategories)){
                ?>
                <li><a href="#"><?php echo $viewallcategories['title'];?></a></li>
                <?php } ?>
            </ul>
            
            <ul>
            	<li><h4>Latest SMS</h4></li>
                <?php
                    require_once 'config/dbc.php';
                    $getlatestsms = mysqli_query($connection, "SELECT * FROM message WHERE status='ACTIVE' ORDER BY id DESC LIMIT 5");
                    while($viewlatestsms = mysqli_fetch_array($getlatestsms)){
                ?>
                <li><a href="#"><?php echo $viewlatestsms['title'];?></a></li>
                <?php } ?>
            </ul>
            
            <ul class="endfooter">
            	<li><h4>Follow Us</h4></li>
                <li><a href="#">Facebook </a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Linked In</a></li>
                <li><a href="#">Pinterest</a></li>
                <li><a href="#">YouTube</a></li>
            </ul>
            
            <div class="clear"></div>
        </div>
        <div class="footer-bottom">
            <p>&copy; YourSite 2022. by Students of AFA</p>
         </div>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>