<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 

$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

include_once('paging.php');

$page = 1;
$limit = 20; // Set Limit according to you 1 - 5 -10
$start = 0;
if(isset($_GET['page']) && $_GET['page'] !=""){
$page = $_GET['page'];
if(!is_numeric($page)){
    $page = 1;
}
}
$start = ($page - 1)*$limit;
if(isset($_POST['search'])){
    $i=1;
}else{
    $i=($page - 1)*$limit+1;
}

$QryCont = mysqli_query($conn,"select id from blog where status=0");
$paging = mysqli_num_rows($QryCont);

// $Qry = mysqli_query($conn,"select * from blog where status='0' order by id desc");
// $blogCount = mysqli_num_rows($Qry);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Blog</title>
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
            <?php
                if(isset($_POST['search'])){
                    if(trim($_POST['date'])!=''){
                        $where = $where. " AND (created like '%".trim($_POST['date'])."%')";
                    }

                    if(trim($_POST['name'])!=''){
                        $where = $where. " AND (title like '%".trim($_POST['name'])."%')";
                    }

                    if(trim($_POST['category'])!=''){
                        $where = $where. " AND (category like '%".trim($_POST['category'])."%')";
                    }

                    $query = mysqli_query($conn,"select * from blog where status=0 ".$where." Order by id desc");
                }else{
                    $query = mysqli_query($conn,"select * from blog where status=0 Order by id desc limit $start, $limit"); 
                }
                $count = mysqli_num_rows($query);
            ?>
            <!-- Blog Start -->
            <div class="container-fluid pt-4">
                <!-- <div class="row text-end">
                    <div class="col-12">
                        <a href="<?php echo $site_url;?>admin/blog" class="btn btn-primary mb-3">
                            Add Blog
                        </a>
                    </div>

                </div> -->
                <div class="clearfix mb-2">
                    <span class="badge bg-info text-dark p-2">Total (<?php echo $paging;?>)</span>
                    <a href="<?php echo $site_url;?>admin/blog" class="btn btn-primary float-end"> Add Blog</a>
                </div>
                <div class="row mb-3">
                    <h5>Apply Filters <?php if(isset($_POST['search'])){ echo '('.$count.')'; }?></h5>
                    <div class="col-12">
                        <form class="row g-3" method="POST" enctype="multipart/form-data">
                            <div class="col-md-3 col-sm-4 col-auto">
                                <input type="text" name="name" value="<?php echo trim($_POST['name']);?>" class="form-control" placeholder="Enter Title">
                            </div>
                            <div class="col-md-3 col-sm-4 col-auto">
                            <select name="category" id="category" class="form-control">
                                <option value="">---Select Category---</option>
                                <?php 
                                    $QryCatt = mysqli_query($conn,"select * from blog_category where status=0");
                                    while($Blogcat = mysqli_fetch_array($QryCatt)){
                                ?>
                                <option value="<?php echo $Blogcat['id'];?>" <?php if($Blogcat['id']==$_POST['category']){ echo 'selected'; } ?>><?php echo $Blogcat['name'];?></option>
                                <?php } ?>
                            </select>
                            </div>
                            <div class="col-md-3 col-sm-4 col-auto">
                                <input type="date" name="date" value="<?php echo trim($_POST['date']);?>" class="form-control" placeholder="Enter Date">
                            </div>
                            
                            <div class="col-md-3 col-sm-4 col-auto">
                                <button type="submit" name="search" class="btn btn-primary">Search</button>
                                <a href="<?php echo $site_url;?>admin/blog-list" style="color: red !important; text-decoration: underline;"><i class="fa fa-times-circle"></i> Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row" style="min-height: 60vh;">
                <div class="col-12">
                
                        <div class="bg-light rounded p-4">
                            <h5 class="mb-4">Blogs List (<?php echo $paging;?>)</h5>
                         
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No.</th>
                                            <th scope="col" style="min-width: 100px;">Date</th>
                                            <th scope="col">Blog title</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Slug</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Content</th>
                                            <th scope="col">Publish</th>
                                            <th scope="col" style="min-width: 100px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            if($count){
                                                while($data= mysqli_fetch_array($query)){
                                                    $qryCat = mysqli_query($conn,"select * from blog_category where status=0 and id='".$data['category']."'");
                                                    $catData = mysqli_fetch_array($qryCat);

                                                    if($data['image']!=''){
                                                        $img = $data['image'];
                                                    }else{
                                                        $img = 'no-image.jpg';
                                                    }
                                        ?>
                                        <tr>
                                            <th scope="row"><?php echo $i;?></th>
                                            <td><?php echo date('M d, Y H:i A',strtotime($data['created']));?></td>
                                            <td><?php echo $data['title'];?></td>
                                            <td><?php echo $catData['name'];?></td>
                                            <td><?php echo $data['slug'];?></td>
                                            <td><div  style="max-width: 200px;max-height:250px;overflow:clip;">
                                <img src="<?php echo $site_url;?>images/blog/<?php echo $img;?>" width="200" height="auto" alt="image">
                            </div></td>
                                            <td><?php echo substr($data['content'],0,70).'...';?></td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input type="checkbox" data-id="<?php echo $data['id'];?>"
                                                        class="publish_blog form-check-input"
                                                        <?php if($data['publish']==1){ echo 'checked';}?>>
                                                </div>

                                            </td>
                                            <td>
                                                <a href="<?php echo $site_url;?>blogs/<?php echo $data['slug'];?>" target="blank" class="mx-1"><i class="fa fa-eye"></i></a>
                                                <a href="<?php echo $site_url;?>admin/blog.php?blog=<?php echo base64_encode($data['id']);?>" class="mx-1"><i class="fa fa-edit"></i></a>
                                                <!-- <a class="mx-1" title="Delete" onclick="return confirm('Are you sure you want to delete?')" href="<?php echo $site_url;?>admin/blog-list.php?blogData=<?php echo base64_encode($data['id']);?>"><i class="fa fa-trash"></i></a> -->
                                            </td>
                                        </tr>
                                        <?php $i++; } }else{ ?>
                                            <tr><td colspan="7" align="center"><strong>No Record</strong></td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <?php if(!isset($_POST['search'])){ echo pagi($limit, $page, "?page=", $paging); }?>
                        </div>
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
