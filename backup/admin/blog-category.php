<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 
$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

 $blog_id = base64_decode($_GET['blog']);

 if(isset($_POST['submit'])){   

    if($_POST['updated_id']!=''){
        if($_POST['name'] != '' ){
            $Qry = mysqli_query($conn,"update blog_category set name='".mysqli_real_escape_string($conn,$_POST['name'])."' where id='".$blog_id."'");
        }
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog category updated successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }else{
      
        $Qry = mysqli_query($conn,"insert into blog_category set name='".mysqli_real_escape_string($conn,$_POST['name'])."'");
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog category added successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }
 }

 $QryBlg = mysqli_query($conn,"select * from blog_category where id='".$blog_id."' and status=0");
 $BlogData = mysqli_fetch_array($QryBlg);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog category</title>
    <?php include_once('style.php')?>
</head>

<body>
    <div class="container-full position-relative bg-white d-flex p-0">
        <!-- sidebar Start -->
        <?php include_once('sideheader.php')?>
        <!-- sidebar end -->
        <!-- Content Start -->
        <div class="content">

            <!-- Navbar Start -->
            <?php include_once('navbar.php')?>
            <!-- Navbar end -->

            <!-- Blog Start -->
            <div class="container-fluid pt-4">
                <div class="row rounded justify-content-center">
                    <div class="col-md-10 bg-light rounded p-4">
                    <h5 class="mb-4"><?php if($blog_id!=''){ echo 'Edit';}else{ echo "Add";}?> Blog category</h5>
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form  method="post" enctype="multipart/form-data">
                            <h5></h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" required name="name" value="<?php echo $BlogData['name'];?>" class="form-control" id="title" aria-describedby="Title">
                            </div>                        
                            <div class="mb-3">
                            <input type="hidden" name="updated_id" value="<?php echo $BlogData['id'];?>"> 
                            <button type="submit" onclick="return validate();" class="btn btn-success" name="submit"><?php if($blog_id!=''){ echo 'Update';}else{ echo "Add";}?></button>
                            <a href="<?php echo $site_url;?>admin/blog-category-list"><button class="btn btn-danger mx-1" type="button">Cancel</button></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Blog End -->


            <!-- footer Start -->
            <?php include_once('footer.php')?>
            <!-- footer End -->
        </div>
        <!-- Content End -->
    </div>
    <!-- main Container End -->

    <?php include_once('scripts.php')?>

</body>
</html>
