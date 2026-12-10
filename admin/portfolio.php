<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 
$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

 $data_id = base64_decode($_GET['data']);

 if(isset($_POST['submit'])){
    if($_FILES['image']['name'] != ''){
          $target = '../images/portfolio/';
          $flname = $_FILES['image']['name'];
          $ext = pathinfo($flname, PATHINFO_EXTENSION);
          $rand=rand(10000,99999);
          $image =   md5($rand.$_FILES['image']['name'] ).".".$ext;
          $target1 = $target.$image;
          move_uploaded_file($_FILES['image']['tmp_name'], $target1 );
      }

    if($_POST['updated_id']!=''){
        if($_FILES['image']['name'] != '' ){
            $Qry = mysqli_query($conn,"update portfolio set title='".mysqli_real_escape_string($conn,$_POST['title'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',image='".mysqli_real_escape_string($conn,$image)."',updated='".$date."' where id='".$_POST['updated_id']."'");
        }else{
            $Qry = mysqli_query($conn,"update portfolio set title='".mysqli_real_escape_string($conn,$_POST['title'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',updated='".$date."' where id='".$_POST['updated_id']."'");
        }
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Portfolio updated successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }else{
        
        $Qry = mysqli_query($conn,"insert into portfolio set title='".mysqli_real_escape_string($conn,$_POST['title'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',image='".mysqli_real_escape_string($conn,$image)."',created='".$date."'");
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Portfolio added successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }
 }

 $QryPortfolio = mysqli_query($conn,"select * from portfolio where id='".$data_id."' and status=0");
 $PortData = mysqli_fetch_array($QryPortfolio);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Portfolio</title>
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
            <div class="container-fluid pt-4 px-4">
                <div class="row rounded justify-content-center mx-0">
                    <div class="col-md-10 bg-light rounded p-4">
                    <h5 class="mb-4"><?php if($data_id!=''){ echo 'Edit';}else{ echo "Add";}?> Portfolio</h5>
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form name="add_blog" method="post" enctype="multipart/form-data">
                            <h5></h5>
                            <div class="mb-3">
                                <label for="title" class="form-label">Image Caption</label>
                                <input type="text" required name="title" value="<?php echo $PortData['title'];?>" class="form-control" id="title" aria-describedby="Title">
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select required name="category" id="category" class="form-control">
                                    <option value="">---Select Category---</option>
                                    <option <?php if($PortData['category']=='Ecommerce'){ echo 'selected';}?> value="Ecommerce">Ecommerce</option>
                                    <option <?php if($PortData['category']=='Business'){ echo 'selected';}?> value="Business">Business</option>
                                    <option <?php if($PortData['category']=='Education'){ echo 'selected';}?> value="Education">Education</option>
                                    <option <?php if($PortData['category']=='Government'){ echo 'selected';}?> value="Government">Government</option>
                                    <option <?php if($PortData['category']=='SMO-Post'){ echo 'selected';}?> value="SMO-Post">SMO-Post</option>
                                    <option <?php if($PortData['category']=='Logos'){ echo 'selected';}?> value="Logos">Logos</option>
                                </select>
                            </div>
                           
                            <?php if($PortData['id']!=''){?>
                            <div class="mb-3">
                                <img src="<?php echo $site_url;?>images/portfolio/<?php echo $PortData['image'];?>" width="275" height="165" alt="image">
                            </div>
                            <?php } ?>
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Image</label>
                                <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            </div>
                            
                            <div class="mb-3">
                            <input type="hidden" name="updated_id" value="<?php echo $PortData['id'];?>"> 
                            <button type="submit" onclick="return validate();" class="btn btn-success" name="submit"><?php if($data_id!=''){ echo 'Update';}else{ echo "Add";}?></button>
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
 <script>
    function validate(){
        var title = $('#title').val();
        if(title==''){
            $('#title').focus();
            return false;
        }
        var vall = CKEDITOR.instances['editor'].getData();
        if(vall==''){
            CKEDITOR.instances['editor'].focus();
            return false;
        }
    }
 </script>
</body>
</html>
