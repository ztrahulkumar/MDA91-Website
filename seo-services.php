<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<style>
.inner-box {
    padding: 50px 35px;
    background-color: #ffffff;
    text-align: center;
    outline: 1px solid transparent;
    outline-offset: -1px;
    -webkit-transition: all 500ms ease;
    -ms-transition: all 500ms ease;
    -o-transition: all 500ms ease;
    -moz-transition: all 500ms ease;
    transition: all 500ms ease;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;
    z-index: -44;
}

.inner-box:hover {
    box-shadow: 0 15px 46px rgb(0 0 0 / 39%);
    transition: all 0.5s ease 0s;
}

.icon-box {
    position: relative;
    top: 0px;
    height: 80px;
    width: 80px;
    line-height: 80px;
    color: #f44438;
    margin: 0 auto 10px;
    -webkit-transition: all 500ms ease;
    -ms-transition: all 500ms ease;
    -o-transition: all 500ms ease;
    -moz-transition: all 500ms ease;
    transition: all 500ms ease;
}
.form-section,.form-sections{
    /* background-color: #18212c !important; */
    background-color: #ff6900;
    background-image: linear-gradient(#ff6900, black);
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
    <div class="top-banner d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <img src="<?php echo $site_url; ?>static/images/digital/bannertop2.webp" width="100%" height="100%" alt="banner"
            style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center pt-5">
            <div class="col-10">
                <div class="row py-5 justify-content-center">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h1>Best SEO Services for Website Traffic</h1>
                        <p>Call us to optimize your website now!</p>
                        <!-- <p>Call for Free Proposal Now</p> -->
                        <a href="<?php echo $site_url; ?>contact" class="btn btn-danger mb-4">Let's Discuss Your
                            Project</a>

                    </div>
                    <div class="col-lg-6 d-flex align-items-center justify-content-center">
                        <?php include_once('./common/banner-form.php') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- banner end -->
<!-- Services start -->
<section style="background-color: #1d2731;">
    <div class="container py-md-5 py-4 text-white">
        <div class="row py-4">
            <div class="col-12 text-center">
                <h2 style="font-family: popins; font-size: 60px; font-weight: 300;">Best SEO Services</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d10-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/1.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Local SEO</h4>
                    <p class="">MDA has witnessed Google's growth and sustainable updates for the past two
                        decades. Get a boost of 33% in leads by implementing local SEO.</p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d11-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/E-Commerce2.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Ecommerce SEO</h4>
                    <p class="">E-commerce SEO is a free way of getting more traffic to your website by
                        making it more visible on search engine result pages (SERPs). </p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d12-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/9.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Voice SEO</h4>
                    <p class="">Voice SEO is the optimization of keywords and keyword phrases for searches
                        using voice assistants. Voice SEO is required for websites to effectively show up in results.
                    </p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d7-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/2.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">SEO audit</h4>
                    <p class="">With an SEO audit, you take an in-depth look at your current SEO strategy
                        to excel and improve for the brand or audiences.</p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d8-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/Web%20Application2.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Competitor analysis</h4>
                    <p class="">With competitor analysis tools, your company can discover online and
                        offline competitors. The discovery informs about the strategies, benefits, and weaknesses.
                    </p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d9-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/6.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Custom strategy</h4>
                    <p class="">A custom strategy is a core component of personalizing businesses,
                        maximizing ROI, and converting prospects to leads.</p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d4-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/7.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Off-page optimization</h4>
                    <p class="">Off-page optimization refers to back-linking, bookmarking, and submission
                        of content at top-rated websites to find traffic. </p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d5-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/8.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">On-page optimization</h4>
                    <p class="">On-page optimization is a critical component in measuring meta-tags,
                        headers, redirects, descriptions, creating a sitemap, speed, design of your site, etc.</p>

                </div>
            </div>
            <div class="col-md-4 my-4 d-fill">
                <div class="inner-box h-100 d6-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/digital/3.webp" width="64"
                            height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Keyword Research and Content Creation</h4>
                    <p class="">This involves an in-depth analysis of popular search terms, combined with
                        useful insights. It includes developing content to engage customers on search engines.</p>

                </div>
            </div>
        </div>
        <!-- <br><br>
        <div class="row">
            <div class="col-md-12 col-sm-12">
            <h3 class="py-3" style="font-family: Graphit; font-size: 65px; font-weight: 300;">Valuing your investments and expected ROI</h3>
            </div>
        </div>
        <div class="row bg-dark" style="border-radius: 30px;">
            <div class="col-md-6 col-sm-12">
                <p class="py-2" >We work holistically in improving your brand's equity. Our digital marketing team boosts your
                    business value, generates trust in the minds and hearts of the consumers concerning your services or
                    products, and segregates prospects from the traffic. Quality leads are guaranteed!
                </p>
                <h5 class="font-weight-bold mt-4" style="font-family: 'Open Sans';">We offer:</h5>
                <ul class="lstimg">
                    <li>SEO & Search Engine Marketing</li>
                    <li>SMO & Social Media Marketing</li>
                    <li>Google Adword Marketing</li>
                    <li>Brand Promotion & Email Marketing</li>
                    <li>Video Marketing & Vlogs</li>
                    <li>Creative Blogs & Others</li>
                    <li>B2B & B2C Online Marketing</li>
                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss Your Project</a>
            </div>
            <div class="col-md-6 col-sm-12" style="padding:0;">
                <img style="border-radius: 30px;" src="<?php echo $site_url; ?>static/images/home/one-stop.webp" class="" alt="one-stop.png" width="100%">
            </div>
        </div> -->
    </div>
</section>

<!--    We Help You Sell More And Sell Better end-->
<section style="background-color: #16161d;position:relative;overflow:hidden;">
    <img src="<?php echo $site_url; ?>static/images/home/one-stop.webp" class="d-md-block d-none" style="position:absolute;right:0;bottom:0" alt="one-stop.png">
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-md-6">
                <h2 class="mt-4" style="font-size: 40px;">Valuing your investments and expected ROI</h2>
                <p>We work holistically in improving your brand’s equity. Our digital marketing team boosts your business value, generates trust in the minds and hearts of the consumers concerning your services or products, and segregates prospects from the traffic. Quality leads are guaranteed!
                </p>
                <h5 class="font-weight-bold mt-4">We offer:</h5>
                <ul class="lstimg">
                    <li>SEO & Search Engine Marketing</li>
                    <li>SMO & Social Media Marketing</li>
                    <li>Google Adword Marketing</li>
                    <li>Brand Promotion & Email Marketing</li>
                    <li>Video Marketing & Vlogs</li>
                    <li>Creative Blogs & Others</li>
                    <li>B2B & B2C Online Marketing</li>
                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss Your Project</a>
            </div>
        </div>
    </div>
</section>
<!-- technologies start -->

<!-- Services end -->

<!--    We Help You Sell More And Sell Better end-->
<!-- <section style="background-color: #F0F5F9;position:relative;overflow:hidden;">
    <img src="<?php echo $site_url; ?>static/images/home/one-stop.webp" class="d-md-block d-none"
        style="position:absolute;right:0;bottom:0" alt="one-stop.png">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-6">
                <h2 class="mt-4">Valuing your investments and expected ROI</h2>
                <p>We work holistically in improving your brand's equity. Our digital marketing team boosts your
                    business value, generates trust in the minds and hearts of the consumers concerning your services or
                    products, and segregates prospects from the traffic. Quality leads are guaranteed!
                </p>
                <h5 class="font-weight-bold mt-4">We offer:</h5>
                <ul class="lstimg">
                    <li>SEO & Search Engine Marketing</li>
                    <li>SMO & Social Media Marketing</li>
                    <li>Google Adword Marketing</li>
                    <li>Brand Promotion & Email Marketing</li>
                    <li>Video Marketing & Vlogs</li>
                    <li>Creative Blogs & Others</li>
                    <li>B2B & B2C Online Marketing</li>
                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss Your Project</a>
            </div>
        </div>
    </div>
</section> -->
<!-- technologies start -->
<!-- <section style="background-color: #16161d;">
    <div class="container-fluid py-5 text-white">
        <div class="row justify-content-center">
            <div class="col-10 text-center">
                <h3 class="mt-5" style="font-family: Graphit; font-size: 60px; font-weight: 300;">We are skilled in generating leads, promoting brands, and marketing</h3>
                <p  style="font-family: Graphit; font-size: 30px; font-weight: 300;">Get the customized quote that fits to every bill.</p>
            </div>
            <img src="<?php echo $site_url; ?>static/images/digital/bannerbg.webp" class="img-fluid d-md-block d-none"
                width="100%" height="" loading="lazy" alt="icon">
            <img src="<?php echo $site_url; ?>static/images/digital/mobile-banner.webp" class="img-fluid d-md-none"
                width="100%" height="" loading="lazy" alt="icon">
        </div>
    </div>
</section> -->
<!-- technologies end -->
<!-- strategy -->
<?php include_once __DIR__. '/common/strategy.php'; ?>
<!-- strategy end -->

<!-- form start -->
<?php  include_once __DIR__. '/common/form.php'; ?>
<!-- form end -->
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