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

$QryCont = mysqli_query($conn,"select id from contact_us where status=0");
$paging = mysqli_num_rows($QryCont);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

            <?php
                if(isset($_POST['search'])){
                    if(trim($_POST['date'])!=''){
                        $where = $where. " AND (created like '%".trim($_POST['date'])."%')";
                    }

                    if(trim($_POST['name'])!=''){
                        $where = $where. " AND (name like '%".trim($_POST['name'])."%')";
                    }

                    if(trim($_POST['email'])!=''){
                        $where = $where. " AND (email like '%".trim($_POST['email'])."%')";
                    }

                    if(trim($_POST['phone'])!=''){
                        $where = $where. " AND (phone like '%".trim($_POST['phone'])."%')";
                    }

                    $query = mysqli_query($conn,"select * from contact_us where status=0 ".$where." Order by id desc");
                }else{
                    $query = mysqli_query($conn,"select * from contact_us where status=0 Order by id desc limit $start, $limit"); 
                }
                $count = mysqli_num_rows($query);
            ?>

            <div class="container-fluid pt-4 px-4">
                <div class="clearfix mb-2">
                    <span class="badge bg-info text-dark p-2">Total (<?php echo $paging;?>)</span>
                </div>
                <div class="row mb-3">
                    <h5>Apply Filters <?php if(isset($_POST['search'])){ echo '('.$count.')'; }?></h5>
                    <div class="col-12">
                        <form class="row g-3" method="POST" enctype="multipart/form-data">
                            <div class="col-md-3 col-sm-4 col-auto">
                                <input type="text" name="name" value="<?php echo trim($_POST['name']);?>" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="col-md-3 col-sm-4 col-auto">
                                <input type="email" name="email" value="<?php echo trim($_POST['email']);?>" class="form-control" placeholder="Enter Email">
                            </div>
                            <div class="col-md-2 col-sm-4 col-auto">
                                <input type="date" name="date" value="<?php echo trim($_POST['date']);?>" class="form-control" placeholder="Enter Date">
                            </div>
                            <div class="col-md-2 col-sm-4 col-auto">
                                <input type="text" name="phone" maxlength="10" value="<?php echo trim($_POST['phone']);?>" class="form-control phone" placeholder="Enter Phone">
                            </div>
                            
                            <div class="col-md-2 col-sm-4 col-auto">
                                <button type="submit" name="search" class="btn btn-primary">Search</button>
                                <a href="<?php echo $site_url;?>admin/contact-list" style="color: red !important; text-decoration: underline;"><i class="fa fa-times-circle"></i> Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row" style="min-height: 60vh;">
                <div class="col-12">
                        <div class="bg-light rounded p-4">
                            <h5 class="mb-4">Contact Us List</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No.</th>
                                            <th scope="col" style="min-width: 165px;">Date</th>
                                            <th scope="col" style="min-width: 210px;">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if($count){
                                                while($data= mysqli_fetch_array($query)){
                                        ?>
                                        <tr>
                                            <td scope="row"><?php echo $i;?></td>
                                            <td><?php echo date('d-m-Y H:i:s',strtotime($data['created']));?></td>
                                            <td><?php echo $data['name'];?></td>
                                            <td><?php echo $data['email'];?></td>
                                            <td><?php echo $data['phone'];?></td>
                                            <td><?php echo $data['message'];?></td>
                                        </tr>
                                        <?php $i++; } }else{ ?>
                                            <tr><td colspan="6" align="center"><strong>No Record</strong></td></tr>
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
