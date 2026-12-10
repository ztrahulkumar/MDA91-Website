<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
    integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/portfolio.css?var=<?php echo time();?>">
<!-- banner -->
<style>
.fancybox-slide--iframe .fancybox-content {
	width  : 800px;
	height : 600px;
	max-width  : 80%;
	max-height : 80%;
	margin: 0;
}
    p {
        font-family: 'Open Sans';
        font-size: 20px;
    }
    h2, td, .lstimg li{
        font-family: 'Open Sans';
    }
</style>
<section>
    <div class="top-banner">
        <img src="<?php echo $site_url; ?>static/images/portfolio/portbann.webp" width="100%" height="100%" alt="banner"
            style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center align-items-center py-5">
            <div class="col-10">
                <div class="row py-5">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h1>Portfolio</h1>
                        <p>Our Success. Our Recognition.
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
<?php
$QryPort = mysqli_query($conn,"select * from portfolio where status='0' AND publish='1'");
while($PortData = mysqli_fetch_array($QryPort)){
    if($PortData['category']=='Ecommerce'){
        $EcommercePort[$PortData['title']] = $PortData['image'];
    }else if($PortData['category']=='Business'){
        $BusinessPort[$PortData['title']] = $PortData['image'];
    }else if($PortData['category']=='Education'){
        $EducationPort[$PortData['title']] = $PortData['image'];
    }else if($PortData['category']=='Government'){
        $GovernmentPort[$PortData['title']] = $PortData['image'];
    }else if($PortData['category']=='SMO-Post'){
        $SMOPort[$PortData['title']] = $PortData['image'];
    }else if($PortData['category']=='Logos'){
        $LogosPort[$PortData['title']] = $PortData['image'];
    }
}
?>
<!-- portfolio start -->
<section class="" style="background-color: #1d2731;">
    <div class="container-fluid py-4 text-white">
        <div class="row pt-4">
            <div class="col-12 text-center">
                <h2 class="mt-4 mb-3" style="font-family: popins; font-size: 60px; font-weight: 300;">Portfolio</h2>
                <p>We design and build extraordinary experiences that captivate audiences and promote ongoing
                    interaction.</p>
            </div>
        </div>
        <div class="row pb-4">
            <div class="col-12">
                <ul class="nav nav-pills justify-content-center" id="port-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white active" id="pills-one-tab" data-toggle="pill" data-target="#pills-one"
                            type="button" role="tab" aria-controls="pills-one" aria-selected="true">Ecommerce</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white" id="pills-two-tab" data-toggle="pill" data-target="#pills-two"
                            type="button" role="tab" aria-controls="pills-two" aria-selected="false">Business</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white" id="pills-three-tab" data-toggle="pill" data-target="#pills-three"
                            type="button" role="tab" aria-controls="pills-three"
                            aria-selected="false">Education</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white" id="pills-four-tab" data-toggle="pill" data-target="#pills-four"
                            type="button" role="tab" aria-controls="pills-four"
                            aria-selected="false">Government</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white" id="pills-five-tab" data-toggle="pill" data-target="#pills-five"
                            type="button" role="tab" aria-controls="pills-five" aria-selected="false">SMO-Post</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-white" id="pills-six-tab" data-toggle="pill" data-target="#pills-six"
                            type="button" role="tab" aria-controls="pills-six" aria-selected="false">Logos</button>
                    </li>
                </ul>
                <div class="tab-content" id="port-tabContent">
                    <div class="tab-pane fade show active" id="pills-one" role="tabpanel"
                        aria-labelledby="pills-one-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($EcommercePort)>0){
                                    foreach($EcommercePort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-two" role="tabpanel" aria-labelledby="pills-two-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($BusinessPort)>0){
                                    foreach($BusinessPort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-three" role="tabpanel" aria-labelledby="pills-three-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($EducationPort)>0){
                                    foreach($EducationPort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-four" role="tabpanel" aria-labelledby="pills-four-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($GovernmentPort)>0){
                                    foreach($GovernmentPort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-five" role="tabpanel" aria-labelledby="pills-five-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($SMOPort)>0){
                                    foreach($SMOPort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-six" role="tabpanel" aria-labelledby="pills-six-tab">
                        <div class="grid-row">
                            <?php 
                                if(count($LogosPort)>0){
                                    foreach($LogosPort as $key => $value){ 
                            ?>
                                <div class="port-item">
                                    <a href="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                        data-fancybox="gallery" data-caption="<?php echo $key;?>">
                                        <div class="portbox">
                                            <img src="<?php echo $site_url;?>images/portfolio/<?php echo $value;?>"
                                                alt="banner">
                                            <div class="overlay" style="height:100%;">
                                                <div class="text">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } }else{ ?>
                                <p><strong>No Record</strong></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- portfolio end -->

<!-- form start -->
<?php  include_once __DIR__. '/common/form.php'; ?>
<!-- form end -->
<!-- reviews start -->
<?php  include_once __DIR__. '/common/testimonials.php'; ?>
<!-- reviews end -->
<!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->
<?php
$cta_title = "Empower Your Workforce with Corporate Training";
$cta_btn   = "Contact Us";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
include_once __DIR__. '/common/footer-1.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script>
$(document).ready(function() {
    $('[data-fancybox="gallery"]').fancybox({
        buttons: [
            "slideShow",
            "thumbs",
            "zoom",
            "fullScreen",
            "share",
            "close"
        ],
        loop: false,
        protect: true
        
    });

   

//     $(".fancybox").fancybox({
//     fitToView: false, // avoids scaling the image to fit in the viewport
//     beforeShow: function () {
//         // set size to (fancybox) img
//         $(".fancybox-image").css({
//             "width": 800
//             // "height": 600
//         });
//         // set size for parent container
//         this.width = 800;
//         // this.height = 600;
//     }
// });
});

// Fancybox.bind("[data-fancybox]", {
//   Image: {
//     Panzoom: {
//       zoomFriction: 0.7,
//       maxScale: function () {
//         return 1;
//       },
//     },
//   },
// });
</script>
</body>
</html>