<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 
$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
}

$QryUser = mysqli_query($conn,"select id from users where status='0'");
$UserCount = mysqli_num_rows($QryUser);

$QryTest = mysqli_query($conn,"select id from testimonial where status='0'");
$TestCount = mysqli_num_rows($QryTest);

$Qry = mysqli_query($conn,"select id from blog where status='0'");
$blogCount = mysqli_num_rows($Qry);

$QryPort = mysqli_query($conn,"select id from portfolio where status='0'");
$PortCount = mysqli_num_rows($QryPort);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>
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

            <!-- Sale & Revenue Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-users fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Users</p>
                                <h6 class="mb-0"><?php echo $UserCount; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-bar fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Testimonials</p>
                                <h6 class="mb-0"><?php echo $TestCount; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-blog fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Blogs</p>
                                <h6 class="mb-0"><?php echo $blogCount; ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-briefcase fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Portfolio</p>
                                <h6 class="mb-0"><?php echo $PortCount; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sale & Revenue End -->

            <!-- Recent Sales Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Recent Contact Us List</h6>
                        <?php 
                            $Qrye = mysqli_query($conn,"select id from contact_us");
                            $Counte = mysqli_num_rows($Qrye);
                        ?>
                        <a href="<?php echo $site_url;?>admin/contact-list.php">Show All (<?php echo $Counte; ?>)</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">                                    
                                    <th scope="col">Date</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Message</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                $Qry = mysqli_query($conn,"select * from contact_us where status='0' order by id desc limit 10");
                                $Count = mysqli_num_rows($Qry);
                                $j=1;
                                if($Count){
                                    while($data= mysqli_fetch_array($Qry)){
                            ?>
                            <tr>
                                <td style="min-width: 100px;"><?php echo date('d-m-Y H:i:s',strtotime($data['created']));?></td>
                                <td><?php echo $data['name'];?></td>
                                <td><?php echo $data['email'];?></td>
                                <td><?php echo $data['phone'];?></td>
                                <td><?php echo $data['message'];?></td>
                            </tr>
                            <?php $j++; } }else{ ?>
                                <tr><td colspan="6" align="center"><strong>No Record</strong></td></tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Recent Sales End -->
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

