<!-- Header start -->
<?php require_once __DIR__. '/common/header.php'; ?>

<?php
if($_POST["action"] == "test_form"){

      if(submit_form_data() !== NULL){
        $_SESSION['message3'] = 'success';
        $_SESSION['message'] = '<div class="alert alert-success" role="alert"><strong>Success </strong>Form submitted successfully. We will contact you soon!</div>';
        // header('location: thankyou');
        echo '<META HTTP-EQUIV="refresh" content="0;URL='.$thank_url.'">';
        exit();
        // echo "<script>window.location.href='thankyou';</script>";
        // exit;
      }else {
        $_SESSION['message'] = '<div class="alert alert-danger" role="alert">Something went wrong. Try again!</div>'; 
      }
 
  }

?>

<!-- Header end -->
<!-- banner -->
<section>
    <div class="top-banner">
        <img src="<?php echo $site_url; ?>static/images/web/banner-website.jpg" width="100%" height="100%" alt="banner" style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center align-items-center py-5">
            <div class="col-10">
                <div class="row py-5">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h2>Test</h2>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- banner end -->
<!-- goggle recaptcha -->
<section>
    <div class="container py-5">
        <div class="row">
            <div class="col-12 text-center">

                <h2 class="mb-5">Hello there! Please help us with a few details.</h2>
            </div>
        
            <div class="col-md-6">
                <div class="msg"><?php echo ($_SESSION['message']); ?></div>
                <form  method="post" >
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Name*" required>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <input type="email" class="form-control" name="email" placeholder="Email*" required>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control phone" name="phone" placeholder="Phone*"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" rows="3" name="message"
                            placeholder="Additional Comments"></textarea>
                    </div>
                    <input type="hidden" name="action" value="test_form">
                    <input type="submit" class="btn btn-primary" value="Submit">
                    <div class="ack-message"></div>

                </form>
            </div>

        </div>
    </div>
</section>



<!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->

<!-- Footer start -->
<?php  include_once __DIR__. '/common/footer.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->
</body>

</html>