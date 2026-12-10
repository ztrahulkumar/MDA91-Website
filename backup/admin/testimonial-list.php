<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 

$id=$_SESSION['id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

$Qry = mysqli_query($conn,"select * from testimonial where status='0'");
$partnerCount = mysqli_num_rows($Qry);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Partner-List</title>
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
                <div class="row text-end">
                    <div class="col-12">
                        <a href="<?php echo $site_url;?>admin/testimonial" class="btn btn-primary mb-3">
                            Add Testimonial
                        </a>
                    </div>

                </div>
                <div class="row" style="min-height: 60vh;">
                    <div class="col-12">
                        <div class="bg-light rounded p-4">
                            <h5 class="mb-4">Testimonials List (<?php echo $partnerCount;?>)</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No.</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Designation</th>
                                            <th scope="col">Message</th>
                                            <th scope="col">Publish</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $j=1;
                                            if($partnerCount){
                                                while($data= mysqli_fetch_array($Qry)){
                                        ?>
                                        <tr>
                                            <th scope="row"><?php echo $j;?></th>
                                            <td style="min-width: 100px;">
                                                <?php echo date('M d, Y H:i A',strtotime($data['created']));?></td>
                                            <td><?php echo $data['name'];?></td>
                                            <td><?php echo $data['designation'];?></td>
                                            <td><?php echo $data['message'];?></td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input type="checkbox" data-id="<?php echo $data['id'];?>"
                                                        class="publish_testimonial form-check-input"
                                                        <?php if($data['publish']==1){ echo 'checked';}?>>
                                                </div>

                                            </td>
                                         <td><a href="<?php echo $site_url;?>admin/testimonial.php?data=<?php echo urlencode(base64_encode($data['id']));?>"><i
                                                        class="fa fa-edit"></i></a></td>
                                        </tr>
                                        <?php $j++; } }else{ ?>
                                        <tr>
                                            <td colspan="7" align="center"><strong>No Record</strong></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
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