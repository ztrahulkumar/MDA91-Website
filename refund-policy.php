<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<!--    front code start-->
<style>
    .front {
        height: 60vh;
        width: 100%;
        position: relative;
        margin: auto;
        display: flex;
        background: linear-gradient(45deg, #000823 0%, #3e4e98 42%, #895dae 100%);
        -webkit-clip-path: polygon(0 0, 100% 0, 100% 80%, 50% 100%, 0 80%);
        clip-path: polygon(0 0, 100% 0, 100% 80%, 50% 100%, 0 80%);
    }

    /* 
        @media screen and (min-width : 992px) {

            .nav-link,
            .navbar-brand>*,
            .navbar-brand svg {
                color: #464c32 !important;
                fill: #464c32 !important;
            }
        } */
</style>
<div class="container-fluid front p-5">
    <h1 class="m-auto text-light">REFUND POLICY</h1>
</div>
<!-- policy -->
<div class="container my-5 text-justify">
    <p>When you use our services, you’re trusting us with your information. We understand this is a big responsibility and work hard to protect your information.</p>
    <h4>Refunds Statement for mda91.com</h4>
    <p>Mildain Solutions LLP has created this Refunds statement in order to demonstrate our company commitment to our Customers.</p>
    <h4>Refunds if Any will be made in 4 to 7 Working Days</h4>
    <h4>Mildain Solutions LLP Right to Change Refund Policy.</h4>
    <p>Mildain Solutions LLP reserves the right to change this Refunds Policy at any time without notice. Any change to this Refunds Policy shall be effective as to any visitor that has accepted the mda91.com Service Terms and Conditions before the change was made</p>
</div>



<?php
$cta_title = "Empower Your Workforce with Corporate Training";
$cta_btn   = "Contact Us";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
include_once __DIR__. '/common/footer.php'; ?>
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->
</body>

</html>