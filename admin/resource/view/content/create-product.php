<?php
## ===*=== [C]ALLING CONTROLLER ===*=== ##
include("app/Http/Controllers/Controller.php");
include("app/Models/Eloquent.php");

## ===*=== [O]BJECT DEFINED ===*=== ##
$control = new Controller;
$eloquent = new Eloquent;

## ===*=== [F]ETCH CATEGORY DATA ===*=== ##
$columnName = "*";
$tableName = "categories";
$categoryList = $eloquent->selectData($columnName, $tableName);

$error_message = "";
$success_message = "";

## ===*=== [I]NSERT PRODUCT DATA ===*=== ##
if(isset($_POST['create_product']))
{
    // Validate file upload first
    if(!isset($_FILES['product_master_image']) || $_FILES['product_master_image']['error'] !== UPLOAD_ERR_OK) {
        $error_message = "Please select a valid image file.";
    }
    else if(empty($_FILES['product_master_image']['name'])) {
        $error_message = "Please select an image file.";
    }
    else {
        // Generate new image file name
        $filemasname = "PRODUCT_" . date("YmdHis") . "_" . $_FILES['product_master_image']['name'];
        
        // Image file validation
        $prodmstrResult = $control->checkImage($_FILES['product_master_image']['type'], 
                                              $_FILES['product_master_image']['size'], 
                                              $_FILES['product_master_image']['error']);
        
        if($prodmstrResult == 1)
        {
            // Prepare data for insertion
            $tableName = "products";
            $columnValue = array();
            $columnValue["category_id"] = $_POST['category_id'];
            $columnValue["subcategory_id"] = $_POST['subcategory_id'];
            $columnValue["product_name"] = $_POST['product_name'];
            $columnValue["product_summary"] = $_POST['product_summary'];
            $columnValue["product_details"] = $_POST['product_details'];
            $columnValue["product_quantity"] = $_POST['product_quantity'];
            $columnValue["product_price"] = $_POST['product_price'];
            $columnValue["product_status"] = $_POST['product_status'];
            $columnValue["product_featured"] = $_POST['product_featured'];
            $columnValue["product_master_image"] = $filemasname;
            $columnValue["product_tags"] = $_POST['product_tag'];
            $columnValue["created_at"] = date("Y-m-d H:i:s");
            
            // Insert product data
            $createProduct = $eloquent->insertData($tableName, $columnValue);
            
            if($createProduct > 0)
            {
                // Move uploaded file to directory
                $upload_path = $GLOBALS['PRODUCT_DIRECTORY'] . $filemasname;
                if(move_uploaded_file($_FILES['product_master_image']['tmp_name'], $upload_path)) {
                    $success_message = "Product created successfully!";
                } else {
                    $error_message = "Product created but image upload failed.";
                }
            }
            else {
                $error_message = "Failed to insert product data into database.";
            }
        }
        else {
            $error_message = "Invalid image file. Please check file type, size and format.";
        }
    }
}
?>

<!--=*= CREATE PRODUCT SECTION START =*=-->
<div class="wrapper">
    <div class="row">
        <div class="col-lg-12">
            <ul class="breadcrumb panel">
                <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active">Create Product</li>
            </ul>
            <section class="panel">
                <header class="panel-heading">
                    CREATE PRODUCTS
                </header>
                <div class="panel-body">
                    
                    <?php 
                        // Display success/error messages
                        if(isset($_POST['create_product'])) 
                        {
                            if(!empty($success_message)) {
                                echo '<div class="alert alert-success fade in"> 
                                            <button type="button" class="close close-sm" data-dismiss="alert"> <i class="fa fa-times"></i> </button>
                                            ' . $success_message . '
                                        </div>';
                            }
                            else if(!empty($error_message)) {
                                echo '<div class="alert alert-warning fade in"> 
                                            <button type="button" class="close close-sm" data-dismiss="alert"> <i class="fa fa-times"></i> </button> 
                                            ' . $error_message . '
                                        </div>';
                            }
                        }
                    ?>
                    
                    <form class="form-horizontal" method="post" action="" enctype="multipart/form-data">
                        <!-- Category Selection -->
                        <div class="form-group">
                            <label for="category_id" class="control-label col-lg-2">Category</label>
                            <div class="col-lg-7">
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select a Category</option> 
                                    <?php
                                        foreach($categoryList AS $eachRow)
                                        {
                                            echo '<option value="'. $eachRow['id'] .'">'. $eachRow['category_name'] .'</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Subcategory Selection -->
                        <div class="form-group">
                            <label for="subcategory_id" class="control-label col-lg-2">Subcategory</label>
                            <div class="col-lg-7">
                                <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                                    <option value="">Select a Subcategory</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product Name -->
                        <div class="form-group">
                            <label for="product_name" class="col-lg-2 col-sm-2 control-label">Product Name</label>
                            <div class="col-lg-7">
                                <input type="text" name="product_name" class="form-control" id="product_name" required>
                            </div>
                        </div>

                        <!-- Product Summary -->
                        <div class="form-group">
                            <label for="product_summary" class="col-lg-2 col-sm-2 control-label">Product Summary</label>
                            <div class="col-lg-10">
                                <div class="form-group">
                                    <div class="col-md-10">
                                        <textarea name="product_summary" class="form-control" id="summerOne" rows="9" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="form-group">
                            <label for="product_details" class="col-lg-2 col-sm-2 control-label">Product Details</label>
                            <div class="col-lg-10">
                                <div class="form-group">
                                    <div class="col-md-10">
                                        <textarea name="product_details" class="form-control" id="summerTwo" rows="9" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Quantity -->
                        <div class="form-group">
                            <label for="product_quantity" class="col-lg-2 col-sm-2 control-label">Product Quantity</label>
                            <div class="col-lg-7">
                                <input type="number" name="product_quantity" class="form-control" id="product_quantity" required>
                            </div>
                        </div>

                        <!-- Product Price -->
                        <div class="form-group">
                            <label for="product_price" class="col-lg-2 col-sm-2 control-label">Product Price</label>
                            <div class="col-lg-7">
                                <input type="number" step="any" name="product_price" class="form-control" id="product_price" required>
                            </div>
                        </div>

                        <!-- Product Status - FIXED -->
                        <div class="form-group">
                            <label for="product_status" class="control-label col-lg-2">Product Status</label>
                            <div class="col-lg-7">
                                <select name="product_status" class="form-control" required>
                                    <option value="Out of Stock">Out of Stock</option>
                                    <option value="In Stock">In Stock</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product Featured - FIXED -->
                        <div class="form-group">
                            <label for="product_featured" class="control-label col-lg-2">Product Featured</label>
                            <div class="col-lg-7">
                                <select name="product_featured" class="form-control" required>
                                    <option value="NO">NO</option>
                                    <option value="YES">YES</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product Master Image -->
                        <div class="form-group">
                            <label class="control-label col-md-2">Product Master Image</label>
                            <div class="controls col-md-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <span class="btn btn-default btn-file">
                                        <input type="file" name="product_master_image" class="default" onchange="readURL(this);" set-to="div7" required />
                                    </span>
                                    <span class="fileupload-preview" style="margin-left:5px;"></span>
                                    <a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none; margin-left:5px;"></a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Master Preview -->
                        <div class="form-group">
                            <label class="control-label col-md-2">Product Master Preview</label>
                            <div class="col-md-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <div class="fileupload-new thumbnail" style="width: 160px; height: 160px;">
                                        <img style="height: 100%; width: 100%;" src="http://www.placehold.it/200x160/EFEFEF/AAAAAA&amp;text=no+image" alt="" id="div7"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Tags - FIXED -->
                        <div class="form-group">
                            <label for="product_tag" class="col-lg-2 col-sm-2 control-label">Product Tags</label>
                            <div class="col-md-7">
                                <input type="text" name="product_tag" id="tag-input1" class="form-control" required>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-5">
                                <button name="create_product" class="btn btn-success" type="submit">Save</button>
                                <button class="btn btn-default" type="reset">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
<!--=*= CREATE PRODUCT SECTION END =*=-->

<!--=*= TAGS INPUT START =*=-->
<script type="text/javascript">
    var tagInput = new TagsInput({
        selector: 'tag-input1'
    });
</script>
<!--=*= TAGS INPUT END =*=-->

<!--=*= AJAX CODE TO LOAD SUBCATEGORY AGAINST CATEGORY =*=-->
<script type="text/javascript">
    $(document).ready(function(){
        $("#category_id").change(function() {
            var cat_id = $(this).val();
            
            if(cat_id != "")
            {
                $.ajax({
                    url:"ajax.php",
                    data:{
                        ajax_create_product: "YES",
                        category_id:cat_id
                    },
                    type:'POST',
                    success:function(response) 
                    {
                        var resp = $.trim(response);
                        $("#subcategory_id").html(resp);
                        
                        if(resp == "")
                        $("#subcategory_id").html("<option value=''>No Subcategory Found</option>");
                    }
                });
            }
            else 
            {
                $("#subcategory_id").html("<option value=''>Select a Subcategory</option>");
            }
        });
    });
</script>   
<!--=*= AJAX CODE TO LOAD SUBCATEGORY AGAINST CATEGORY =*=-->

<!--=*= IMAGE PREVIEW FUNCTION =*=-->
<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            var target = input.getAttribute('set-to');
            
            reader.onload = function(e) {
                document.getElementById(target).src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<!--=*= IMAGE PREVIEW FUNCTION =*=-->
