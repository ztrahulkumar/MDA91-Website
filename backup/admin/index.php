<?php
session_start();
require_once __DIR__. '/../connection/conn.php'; 


if($_SESSION['id']!=''){
    header("location:".$site_url."admin/dashboard.php");
    exit;
 }
if(isset($_POST['login'])){
	$email = $_POST['email'];
	$password = md5($_POST['password']);
$select=mysqli_query($conn,"SELECT * FROM admin_user WHERE username='".$email."' and password='".$password."'");

$total=mysqli_num_rows($select);

	    
    if (empty($_SESSION['captcha_code']) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0) {
        $msg = "<span style='color:red'>The Validation code does not match!</span>"; // Captcha verification is incorrect.		
    } else { // Captcha verification is Correct. Final Code Execute here!		
        // $msg="<span style='color:green'>The Validation code has been matched.</span>";		

        if($total==1){
            $fetch=mysqli_fetch_array($select);
            $_SESSION['id'] = $fetch['id'];
            $_SESSION['username']= $fetch['username'];
            $_SESSION['email'] = $fetch['email'];
            $_SESSION['name'] = $fetch['name'];
            header('location: dashboard.php');
        }else{
            $_SESSION['msg']= '<div class="alert alert-danger" role="alert">Username/Password is incorrect!</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include_once('style.php')?>
    <script type='text/javascript'>
    function refreshCaptcha() {
        var img = document.images['captchaimg'];
        img.src = img.src.substring(0, img.src.lastIndexOf("?")) + "?rand=" + Math.random() * 1000;
    }
    </script>
</head>

<body>
    <div class="container-full position-relative bg-white d-flex p-0">
        <!-- Sign In Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <form method="POST">
                    <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4 mx-auto">
                        <div class="bg-light rounded p-4 p-sm-5 my-4 mx-3">
                            <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <a href="index.html" class="">
                                    <h3 class="text-primary">MDA</h3>
                                </a>
                                <h3>Sign In</h3>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="email" class="form-control" required>
                                <label for="floatingInput">Username</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" name="password" class="form-control" placeholder="Password"
                                    required>
                                <label for="floatingPassword">Password</label>
                            </div>
                            <!-- captcha start -->
                            <?php if (isset($msg)) { ?>
                            <tr>
                                <td colspan="2" align="center" valign="top"><?php echo $msg; ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td align="right" valign="top"> Validation code:</td>
                                <td><img src="captcha.php?rand=<?php echo rand(); ?>" id='captchaimg'><br>
                                    <label for='message'>Enter the code above here :</label>
                                    <br>
                                    <input id="captcha_code" name="captcha_code" type="text">
                                    <br>
                                    Can't read the image? click <a href='javascript: refreshCaptcha();'>here</a> to
                                    refresh.
                                </td>
                            </tr>
                            <!-- captcha end -->

                            <!-- <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                <label class="form-check-label" for="exampleCheck1">Check me out</label>
                            </div>
                            <a href="">Forgot Password</a>
                        </div> -->
                            <input type="submit" class="btn btn-primary py-3 w-100 mb-4" name="login">
                            <!-- <p class="text-center mb-0">Don't have an Account? <a href="">Sign Up</a></p> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Sign In End -->
    </div>
    <!-- main Container End -->
    <?php include_once('scripts.php')?>

</body>

</html>