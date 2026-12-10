<!-- Header start -->
<?php require_once __DIR__. '/common/header.php'; ?>

<!-- Header end -->
<style>
.form-control {
    background-color: #f5f5f5 !important;
    background-clip: padding-box;
    border: none !important;
}
    p {
        font-family: 'Open Sans';
        font-size: 20px;
    }
    h2, td, .lstimg li{
        font-family: 'Open Sans';
    }
</style>
<!-- banner -->
<section>
    <div class="top-banner">
        <img src="./static/images/contact/contact-bann.webp" width="100%" height="100%" alt="banner"
            style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center align-items-center py-5">
            <div class="col-10">
                <div class="row py-5">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h2>Contact</h2>
                        <p>Quotes, Query, Communication
                        </p>
                        <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mb-4">Let's Discuss Your
                            Project</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- banner end -->
<!-- goggle recaptcha -->
<section style="background-color: #1d2731;">
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-12 text-center">

                <h2 class="mb-5" style="font-family: popins; font-size: 40px; font-weight: 300;">Hello there! Please help us with a few details.</h2>
            </div>
            <div class="col-md-6">
                <p class="mb-4 font-weight-bold ">You don't always need a plan. Sometimes all you need to do is Sit
                    back, Relax and Trust.</p>

                <ul class="list-unstyled">
                    <li><img src="./static/images/common/a.svg" width="20" height="20" alt="email"> <b>Mildain Solutions
                            LLP</b><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Plot no - 1, Ground Floor,
                        <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Film City, Sector 16A<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Noida,
                        Uttar Pradesh 201301
                    </li>
                    <li class="mt-3"><img src="./static/images/common/M.svg" width="20" height="20" alt="email">
                        info@mildain.in</li>
                    <li class="mt-3"><a href="https://api.whatsapp.com/send?phone=+918447121833" target="_blank"
                            class="whatsapp"><img src="./static/images/common/CALL.svg" width="20" height="20"
                                alt="whatsapp"> +91 8447121833</a></li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="msg"><?php echo ($_SESSION['message']); ?></div>
                <form method="POST" action="thankyou.php">
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Name*" required>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col">
                                <input type="email" class="form-control" name="email" placeholder="Email*" required>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control phone" maxlength="10" name="phone" placeholder="Phone*" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" rows="3" name="message"
                            placeholder="Additional Comments"></textarea>
                    </div>
                    <input type="hidden" class="recaptchaResponse" name="recaptcha_token">
                    <input type="hidden" name="action" value="contact_us">
                    <input type="submit" class="btn btn-primary" value="Submit">

                </form>
            </div>

        </div>
    </div>
</section>



<!-- reviews start -->
<?php  include_once __DIR__. '/common/testimonials.php'; ?>
<!-- reviews end -->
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