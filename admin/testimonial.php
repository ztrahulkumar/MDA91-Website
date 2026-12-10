<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 
$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

 $dataid = base64_decode($_GET['data']);

 if(isset($_POST['submit'])){

    if($_POST['updated_id']!=''){
        $Qry = mysqli_query($conn,"update testimonial set name='".mysqli_real_escape_string($conn,$_POST['name'])."',designation='".mysqli_real_escape_string($conn,$_POST['designation'])."',message='".mysqli_real_escape_string($conn,$_POST['message'])."' where id='".$_POST['updated_id']."'");
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Updated successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }else{
        $Qry = mysqli_query($conn,"insert into testimonial set name='".mysqli_real_escape_string($conn,$_POST['name'])."',designation='".mysqli_real_escape_string($conn,$_POST['designation'])."',message='".mysqli_real_escape_string($conn,$_POST['message'])."',created='".$date."'");
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Testimonial added successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }
 }

 $QryPartner = mysqli_query($conn,"select * from testimonial where id='".$dataid."' and status=0");
 $PartnerData = mysqli_fetch_array($QryPartner);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Testimonial</title>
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

            <!--  Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row rounded justify-content-center mx-0">
                    <div class="col-md-10 bg-light rounded p-4">
                    <h5 class="mb-4"><?php if($dataid!=''){ echo "Edit";}else{ echo "Add";}?> Testimonial</h5>
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form name="add_blog" method="post" enctype="multipart/form-data">
                            <h5></h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" required name="name" value="<?php echo $PartnerData['name'];?>" class="form-control" id="name" aria-describedby="name">

                            </div>
                            <div class="mb-3">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" name="designation" value="<?php echo $PartnerData['designation'];?>" class="form-control" id="designation" aria-describedby="designation">

                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="editor" name='message'><?php echo $PartnerData['message'];?></textarea>
                            </div>
                            <div class="mb-3">
                            <input type="hidden" name="updated_id" value="<?php echo $PartnerData['id'];?>"> 
                            <button type="submit" onclick="return validate();" class="btn btn-success" name="submit"><?php if($dataid!=''){ echo "Update";}else{ echo "Add";}?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End -->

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
