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
    if($_FILES['image']['name'] != ''){
          $target = '../images/blog/';
          $flname = $_FILES['image']['name'];
          $ext = pathinfo($flname, PATHINFO_EXTENSION);
          $rand= rand(10000,99999);
          $image =   md5($rand.$_FILES['image']['name'] ).".".$ext;
          $target1 = $target.$image;
          move_uploaded_file($_FILES['image']['tmp_name'], $target1 );
      }

    if($_POST['updated_id']!=''){
        if($_FILES['image']['name'] != '' ){
            $Qry = mysqli_query($conn,"update blog set title='".mysqli_real_escape_string($conn,$_POST['title'])."',seo='".mysqli_real_escape_string($conn,$_POST['seo'])."',seo_title='".mysqli_real_escape_string($conn,$_POST['seo_title'])."',seo_keyword='".mysqli_real_escape_string($conn,$_POST['seo_keyword'])."',seo_description='".mysqli_real_escape_string($conn,$_POST['seo_description'])."',content='".mysqli_real_escape_string($conn,$_POST['content'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',image='".mysqli_real_escape_string($conn,$image)."',updated='".$date."' where id='".$_POST['updated_id']."'");
        }else{
            $Qry = mysqli_query($conn,"update blog set title='".mysqli_real_escape_string($conn,$_POST['title'])."',seo='".mysqli_real_escape_string($conn,$_POST['seo'])."',seo_title='".mysqli_real_escape_string($conn,$_POST['seo_title'])."',seo_keyword='".mysqli_real_escape_string($conn,$_POST['seo_keyword'])."',seo_description='".mysqli_real_escape_string($conn,$_POST['seo_description'])."',content='".mysqli_real_escape_string($conn,$_POST['content'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',updated='".$date."' where id='".$_POST['updated_id']."'");
        }
        
        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog updated successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }else{
        $Qryslug = mysqli_query($conn,"select id from blog set slug LIKE '%".strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title'])))."%'");
        $numJ = mysqli_num_rows($Qryslug);
        if( $numJ> 0){
			$addN = $numJ+1;
			$slug= strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title']))).'_'.$addN;
		}else{
			$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title'])));
		}
        $Qry = mysqli_query($conn,"insert into blog set title='".mysqli_real_escape_string($conn,$_POST['title'])."',slug='".mysqli_real_escape_string($conn,$slug)."',seo='".mysqli_real_escape_string($conn,$_POST['seo'])."',seo_title='".mysqli_real_escape_string($conn,$_POST['seo_title'])."',seo_keyword='".mysqli_real_escape_string($conn,$_POST['seo_keyword'])."',seo_description='".mysqli_real_escape_string($conn,$_POST['seo_description'])."',content='".mysqli_real_escape_string($conn,$_POST['content'])."',category='".mysqli_real_escape_string($conn,$_POST['category'])."',image='".mysqli_real_escape_string($conn,$image)."',created='".$date."'");

        if($Qry ){
            $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Blog added successfully! </div>';
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong! Try again. </div>';
        }
    }
 }

 $QryBlg = mysqli_query($conn,"select * from blog where id='".$blog_id."' and status=0");
 $BlogData = mysqli_fetch_array($QryBlg);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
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
                
                    <h5 class="mb-4"><?php if($blog_id!=''){ echo 'Edit';}else{ echo "Add";}?> Blog</h5>
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form name="add_blog" method="post" enctype="multipart/form-data">
                            <h5></h5>
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" required name="title" value="<?php echo $BlogData['title'];?>" class="form-control" id="title" aria-describedby="Title">
                            </div>
                            <div class="mb-3">
                                <label for="seo" class="form-label">Seo</label>
                                <textarea class="form-control" rows="5" name="seo" id="seo" aria-label="With textarea"><?php echo $BlogData['seo'];?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="seo_title" class="form-label">Seo title</label>
                                <input type="text" value="<?php echo $BlogData['seo_title'];?>" name="seo_title" class="form-control" id="seo_title" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="seo_keyword" class="form-label">Seo keyword</label>
                                <input type="text" value="<?php echo $BlogData['seo_keyword'];?>" name="seo_keyword" class="form-control" id="seo_keyword" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="seo_description" class="form-label">Seo Description</label>
                                <textarea class="form-control" name="seo_description" id="seo_description" aria-label="With textarea"><?php echo $BlogData['seo_description'];?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select required class="form-control" name="category">
                                    <option value="">---Select Category---</option>
                                    <?php 
                                        $QryCatt = mysqli_query($conn,"select * from blog_category where status=0");
                                        while($Blogcat = mysqli_fetch_array($QryCatt)){
                                    ?>
                                    <option value="<?php echo $Blogcat['id'];?>" <?php if($BlogData['category']==$Blogcat['id']){ echo 'selected';} ?>><?php echo $Blogcat['name'];?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Body</label>
                                <textarea id="editor" name='content'><?php echo $BlogData['content'];?></textarea>
                            </div>
                            <?php if($BlogData['id']!=''){?>
                            <div class="mb-3">
                                <img src="<?php echo $site_url;?>images/blog/<?php echo $BlogData['image'];?>" height="165px" width="275px" alt="image">
                            </div>
                            <?php } ?>
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Image</label>
                                <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            </div>                            
                            <div class="mb-3">
                            <input type="hidden" name="updated_id" value="<?php echo $BlogData['id'];?>"> 
                            <button type="submit" onclick="return validate();" class="btn btn-success" name="submit"><?php if($blog_id!=''){ echo 'Update';}else{ echo "Add";}?></button>
                            <a href="<?php echo $site_url;?>admin/blog-list"><button class="btn btn-danger mx-1" type="button">Cancel</button></a>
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
