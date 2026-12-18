<?php 
  require 'config/dbc.php';
  $id = $_GET['id'];
  $query = mysqli_query($connection, "SELECT * FROM sms WHERE id=$id");
  $row = mysqli_fetch_array($query);
?>

  <?php include "config/guard.php"; ?>

<!--begin header here -->  
  <?php include "partials/header.php"; ?>
<!--end header here -->    


<!--begin sidebar here -->  
  <?php include "partials/siderbar.php"; ?>
<!--end sidebar here -->
     <!-- BEGIN PAGE CONTAINER-->
    <form name="formedit" id="formedit" method="POST" action="update_sms.php">
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Edit SMS</h2>
        </div>
        <!-- END PAGE TITLE -->
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
        <div class="col-md-12">
          <div class="grid simple">
            <div class="grid-title no-border">
              &nbsp;
            </div>
            <div class="grid-body no-border">
              <div class="row column-seperation">
                <div class="col-md-6">
                  <h4>Basic Information</h4>            
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="create_date" id="create_date" type="text"  class="form-control" placeholder="Create Date" value="<?php echo $row['create_date']?>">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <select name="category_id" id="category_id" class="form-control">
                          <option value="0">--select categories--</option>
                          <?php 
                            require 'config/dbc.php';
                            $getAllCategories = mysqli_query($connection, "SELECT * FROM category") or die(mysqli_error($connection));
                            while ($viewAllCategories = mysqli_fetch_array($getAllCategories)) {
                          ?>
                          <option value="<?php echo $viewAllCategories['id']; ?>" <?php echo ($viewAllCategories['id'] == $row['category_id']) ? 'selected' : null; ?>><?php echo $viewAllCategories['title']; ?></option>
                          <?php } ?>
                        </select>

                        
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="title" id="title" type="text"  class="form-control" placeholder="Title" value="<?php echo $row['title']?>">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input name="slug" id="slug" type="text"  class="form-control" placeholder="Slug" value="<?php echo $row['slug']?>">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="content" id="content" rows="8" class="form-control" placeholder="SMS"><?php echo $row['content']?></textarea>
                      </div>
                    </div>
                </div>
                <div class="col-md-6">
        
                  <h4>Meta Information</h4>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <textarea name="meta_description" id="meta_description" rows="8" class="form-control" placeholder="Meta Descriptions"><?php echo $row['meta_description']?></textarea>
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="meta_keyword" id="meta_keyword" class="form-control tagsinput" data-a-sign="$" data-role="tagsinput" value="<?php echo $row['slug']?>">
                      </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
       <div class="form-actions">
          <button class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Update</button>
          <a href="sms.php" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
        </div>
        </div>
      </div>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
</form>
<script>
          var frmvalidator = new Validator("formedit");
          frmvalidator.addValidation("create_date", "req", "date sholudnt be empty");
          frmvalidator.addValidation("category_id", "dontselect=0", "date sholudnt be empty");
          frmvalidator.addValidation("title", "req", "title sholudnt be empty");
          frmvalidator.addValidation("slug", "req", "slug sholudnt be empty");
        </script>
     <!-- END PAGE CONTAINER -->
</div>
<!-- END CONTENT --> 
</body>
</html>

