<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 

$id=$_SESSION['id'];

 if($id){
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

            <!-- privacy policy -->
            <div class="container-fluid pt-4 px-4">

                <div class="row vh-100 rounded justify-content-center mx-0">
                    <div class="col-md-12">
                        <h3>Privacy policy</h3>
                        <?php $str1="Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum" ?>
                        <div id="editor">
                            <?php echo $str1 ?>
                        </div>


                        <button type="button" class="btn btn-warning m-2">Edit</button>
                        <button type="button" class="btn btn-success m-2">Save</button>
                        
                    </div>
                </div>
            </div>
            <!-- privacy policy -->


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



<?php } else{

header("location:login.php");

}

?>