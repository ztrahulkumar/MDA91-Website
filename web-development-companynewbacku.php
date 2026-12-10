<!-- Header start -->
<?php require_once __DIR__. '/common/header.php'; ?>
<!-- Header end -->

<link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/home.css">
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

    p {
        font-family: 'Nunito', sans-serif;
        font-size: 20px;
    }
    h2, td, .lstimg li{
        font-family: 'Nunito', sans-serif;
    }
</style>
<!-- banner -->
<section>
    <div class="top-banner d-flex align-items-center justify-content-center finisher-header" style="min-height: 100vh;">
        <img src="<?php echo $site_url; ?>static/images/web/newbannere.png" width="100%" height="100%" alt="banner" style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
   <div class="row justify-content-center pt-5">
    <div class="col-10">
        <div class="row py-5">
            <!-- ✅ Only right side with form -->
            <div class="col-lg-8 offset-lg-4 d-flex align-items-center justify-content-center">
                <?php include_once('./common/banner-form.php') ?>
            </div>
        </div>
    </div>
</div>
    </div>
</section>
<!-- banner end -->

<!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->

<section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between align-items-center justify-content-center text-justify ">
                <div class="col-lg-6 col-md-6 order-md-2 d-flex flex-column justify-content-center align-items-start">
                    <h2 class="text-black" style="font-family: 'Nunito', sans-serif;" font-size: 30px; font-weight: 300;">Mildain Digital Agency MDA91 Leading Website Designing Company</h2>
                    <p class="#" style="color:#7f7f7f;" >Are you looking for the best website designing company near you? Welcome to
Mildain Digital Agency (MDA91), your one-stop destination for web designing as well
as web development. We are well known for offering a wide range of excellent digital
services. Our specialty is creating aesthetically pleasing, responsive, and easy-to-
use websites that support business expansion.</p>
                    <p class="#"style="color:#7f7f7f;">Mildain Digital Agency believes that your website is much more than a digital
presence. It&#39;s your foundation for your brand identity. We are a web design company
that helps you transform your ideas into functional and interactive platforms. As a
professional website design company, we take your goals seriously. <a href="<?php echo $site_url; ?>contact" class="font-weight-bold text-primary">call now!</a></p>
                    
                </div>
                <div class="col-md-6 order-md-1">
                    <img src="<?php echo $site_url; ?>static/images/home/website-designing-company.jpg" class="img-fluid" width="500"
                        height="23rem" loading="lazy"alt="responisive" data-aos="fade-right" style="
    width: 100%;
    height: auto; border-radius: 0.5rem;
">
                </div>
            </div>
           
        </div>
    </section>
  <!-- new For Content -->


<!-- Services start -->
<section style="s">
    <div class="container py-md-5 py-4 text-white">
        <div class="row py-4">
            <div class="col-12 text-center">
                <h2 class="servicehead">Best Website Designing & Development Services</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d7-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/home/2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Custom Website Design Service</h4>
                    <p class="#">Our designs are unique and brand-oriented, which match
your vision.</p>

                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d8-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/E-Commerce2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Web Development Services</h4>
                    <p class=""> We provide full web development services from front-end to
back-end.</p>

                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d9-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/Corporate2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Responsive Website Design Service
</h4>
                    <p class="">Mobile-first design that basically adjusts to any screen size.</p>

                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d10-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/E-learning2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">E-Commerce Website Development Company
</h4>
                    <p class="">Scalable, safe ecommerce platform.</p>

                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d11-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/SmallBusiness2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Custom CMS Development Services
</h4>
                    <p class="#">WordPress and custom CMS solutions that are easy to
manage.</p>
                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d12-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/Web Application2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">UI UX Design Agency</h4>
                    <p class="">Interfaces designed to attract and convert users.</p>

                </div>
            </div>

        </div>
    </div>

</section>

<!-- Services end -->

<!--    We Help You Sell More And Sell Better end-->
<section  class="Roisec">
    <img src="<?php echo $site_url; ?>static/images/home/one-stop.webp" class="d-md-block d-none" style="position:absolute;right:0;bottom:0" alt="one-stop.png">
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-md-6">
                <h2 class="mt-4 roihead">MDA91 is your one-stop </h2>
                <h5 class="mb-3 black">destination to embrace Designing, Web Development, & Marketing Solutions!</h5>
                <p class="black">Get your expected ROI. Hire the most experienced team of veterans,
                    who are skilled in UI and UX.
                </p>
                <h5 class="font-weight-bold mt-4 black">We offer:</h5>
                <ul class="lstimg">
                    <li class="black">Web Design: Custom-made & Responsive</li>
                    <li class="black" >Website Development: Meeting entire UX requirements</li>
                    <li class="black">Brand Promotion: Crafting Brand Identity, Building ORM, Creating Customer Loyalty</li>
                    <li class="black">Quality Leads: Engaging Traffic, and Segregating Visitors from Prospects</li>
                    <li class="black">The required ROI is guaranteed</li>
                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss Your Project</a>
            </div>
        </div>
    </div>
</section>

<!-- technologies start -->
<section class="whitebg">
    <div class="container py-5 text-white">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h2 class="mt-5 wehead " style="color:#000000d4;" >We gained experience by delivering various challenging projects successfully.</h2>
                <p class="black">Our experts will choose the platform and technology that meets your needs!</p>
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/shopify.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/react.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/node.js.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/laravel.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/php.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/coder.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/woocommerce.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
            <div class="col-md-3 col-sm-5 col-11 text-center shad py-3">
                <img src="<?php echo $site_url; ?>static/images/home/wordpress.webp" class="img-fluid" width="210" height="140" loading="lazy" alt="icon" data-aos="zoom-in">
            </div>
        </div>
    </div>
</section>



 <section style="background-color: #ffffff;position:relative;overflow:hidden;">
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-md-12">
                <h2 class="mt-4" style="font-size: 40px; color:black">Why Global Brands Choose Mildain Digital Agency MDA91</h2>
                <ul class="lstimg black" >
                    <li>10+ Years of Digital Marketing Expertise</li>
                    <li>Proven Global Campaign Results</li>
                    <li>ROI-Driven & Data-Backed Strategies</li>
                    <li>Certified Professionals & Platform Experts</li>
                    <li>24/7 Client Support Across Time Zones </li>
                    <li>Team of Certified Professionals & Industry Experts</li>
                </ul>
                <p class="black" >Mildain Digital Agency MDA91 combines innovation, analytics, and creativity like no other digital marketing agency. We adapt to fast-changing trends to keep your brand ahead.</p>
                <h2 style="font-size: 40px; color:black">Why Choose Us as Your Website Designing Company?</h2>
                <p class="black" >Every business in today&#39;s market needs a functional and attractive website. As a
leading website designing company, we are focused on creating designs that are
both aesthetically pleasing and optimized for performance. From static websites to
dynamic platforms, eCommerce and more.</p>
 <p class="black" >Our web design firm is aware of how important it is to balance the user experience,
development and design. Our team creates responsible websites which rank highly
using the best practices and latest technologies of the industry. Because of this, we
are a respected website design firm that works with businesses across the country.</p>
<h2 style="font-size: 40px; color:black">Web Designing &amp; Web Development That Works</h2>
                <p class="black" >Our team of professionals provides full web design and development by fusing
technical information with creativity. To ensure that each website works on all
platforms and equipment, we adapt it to speed, user experience and SEO.</p>
 <p class="black" >As a full-service website development agency, we do more than just look good. We
design future-ready, scalable, and secure solutions. We can help you re -design your
current website or create a new one. We create meaningful web experience by
fusing technology, creativity and strategy.</p>
 <p class="black" >We bring your vision to reality with precision using cutting-edge frameworks.
Businesses prefer us when looking for a website development agency that delivers
on performance and innovation.</p>
 <p class="black" >If you are searching for the ‘top website design company near me’, then your search
is over. Mildain Digital Agency is a partner that understands your company, your
industry, and your goals. Whether you&#39;re a startup or an enterprise, we&#39;re the
website development agency you can trust.</p>
               
            </div>
        </div>
    </div>
</section>






<!-- technologies end -->

<!-- strategy -->
 
    <!-- steps section start -->
    <section style="background-color: #2face0;">
        <div class="container-fluid py-md-5 py-4 text-white">
            <div class="row justify-content-between">
                
                <div class="col-lg-4 col-md-5 order-md-2">
                    <ul class="nav nav-tabs" id="myTab" style="max-width: 385px;">
                        <li class="nav-item">
                            <a class="nav-link active" id="webdesign-tab" data-toggle="tab" href="#webdesign"
                                aria-controls="webdesign" role="link" aria-selected="true" aria-label="Websites">Websites</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="ecommerce-tab" data-toggle="tab" href="#ecommerce"
                                aria-controls="ecommerce" role="link" aria-selected="false" aria-label="E-commerce">E-commerce</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="graphicsdesign-tab" data-toggle="tab" href="#graphicsdesign"
                                aria-controls="graphicsdesign" role="link" aria-selected="false" aria-label="Graphics">Graphics</a>
                        </li>
                    </ul>
                    <div class="tab-content px-4 py-5 bg-dark" id="myTabContent" style="max-width: 385px;">
                        <div class="tab-pane fade show active" id="webdesign" role="tabpanel"
                            aria-labelledby="webdesign-tab">
                            <h2>Web Design</h2>
                            <p>We place your ideas into web design, provide a user-friendly experience, and make plans
                                to
                                help you drive prospect traffic.</p>
                            <ul class="">
                                <li>UI design</li>
                                <li>Chatbots</li>
                                <li>AI Blockchain</li>
                                <li>PWA</li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="ecommerce" role="tabpanel" aria-labelledby="ecommerce-tab">
                            <h2>E-Commerce</h2>
                            <p>PPC advertising, Google Ads, Social Media Ads, Organic visibility, etc., are some of the
                                tunnels responsible for fetching quick businesses to your E-commerce.</p>
                            <ul class="">
                                <li>AI Integration</li>
                                <li>The Cloud</li>
                                <li>Voice Assistant</li>
                                <li>Assistive Technology</li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="graphicsdesign" role="tabpanel"
                            aria-labelledby="graphicsdesign-tab">
                            <h2>Graphics Design</h2>
                            <p>We design using advanced technology to impact significant changes and spaces in graphic
                                design.</p>
                            <ul class="">
                                <li>Low-cost designing</li>
                                <li>Professional logos</li>
                                <li>Customized social banners</li>
                                <li>Presentations files</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-7 order-md-1 text-center">
                    <div class="row steps-slider">                      
                            <div class="col-md-4"><img src="<?php echo $site_url; ?>static/images/home/port1.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                            <div class="col-md-4"><img src="<?php echo $site_url; ?>static/images/home/port2.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                            <div class="col-md-4"><img src="<?php echo $site_url; ?>static/images/home/port8.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                            <div class="col-md-4 d-none"><img src="<?php echo $site_url; ?>static/images/home/port4.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                            <div class="col-md-4 d-none"><img src="<?php echo $site_url; ?>static/images/home/port5.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                            <div class="col-md-4 d-none"><img src="<?php echo $site_url; ?>static/images/home/port7.webp"
                                     width="278" height="420" loading="lazy" class="img-fluid" alt="banner"></div>
                   
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- steps section end --> 
 
 
 <!-- strategy -->
 <section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between">
                <div class="col-lg-5 col-md-6 d-flex flex-column justify-content-center align-items-start">
                    <h2 style="font-family: Graphit; font-size: 30px; font-weight: 300; color:black;">Stay ahead of the competitors and trends</h2>
                    <p class="black">We provide digital transformation, product engineering, and consulting
                        services. You receive improved conversions, quality traffic, and create a brand essence.</p>
                    <div class="row">

                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-3"> <span><img src="<?php echo $site_url; ?>static/images/home/iconresponsive.png" style="color: black;" width="30" height="21" alt="icon" /></span> Fully Responsive</h6>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-3"> <span><img
                                        src="<?php echo $site_url; ?>static/images/home/icondevice.png" width="26" height="31" alt="icon" />
                                </span> Device Testing</h6>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-3"> <span><img
                                        src="<?php echo $site_url; ?>static/images/home/iconclean.png" width="23" height="30" alt="icon" />
                                </span> Clean & Modern</h6>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-3"> <span><img
                                        src="<?php echo $site_url; ?>static/images/home/iconexperience.png" width="30" height="29"
                                        alt="icon" />
                                </span> Great Experience</h6>

                        </div>
                        <div class="col-md-12">
                        <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss
                                Your
                                Project</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="<?php echo $site_url; ?>static/images/home/strategyside.webp" class="img-fluid" width="540" height="447" loading="lazy"
                        style="object-fit: cover;" alt="responisive">
                </div>
            </div>

        </div>
        <!-- strategy -->
 </section>
 <section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between">
                <div class="col-lg-5 col-md-6 order-md-2 d-flex flex-column justify-content-center align-items-start">
                    <h2 class="#" style="font-family: Graphit; font-size: 30px; font-weight: 300; color:black ">Get customized digital solutions for your business</h2>
                    <p class="text-black">We offer customized digital solutions for your business and
                        transform your business for digital success. Book a free discovery <a href="<?php echo $site_url; ?>contact" class="font-weight-bold text-primary">call now!</a></p>
                    <div class="row">

                        <div class="col-md-6">
                            <div class="box p-3 my-2" style="background:aliceblue; border-radius:20px;">
                                <h6 class="font-weight-bold text-blue"> <span><img src="<?php echo $site_url; ?>static/images/home/one.png"
                                            height="30" width="30" alt="icon" />
                                    </span> Frontend Development</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="box p-3 my-2" style="background:lightpink; border-radius:20px;">
                                <h6 class="font-weight-bold text-blue"> <span><img src="<?php echo $site_url; ?>static/images/home/two.png"
                                            height="30" width="30" alt="icon" />
                                    </span> Project Management</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="box p-3 my-2" style="background:lavender; border-radius:20px;">
                                <h6 class="font-weight-bold text-blue"> <span><img src="<?php echo $site_url; ?>static/images/home/three.png"
                                            height="30" width="30" alt="icon" />
                                    </span> Application Integration</h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="box p-3 my-2" style="background:khaki; border-radius:20px;">
                                <h6 class="font-weight-bold text-blue"> <span><img src="<?php echo $site_url; ?>static/images/home/four.png"
                                            height="30" width="30" alt="icon" />
                                    </span> Custom Application</h6>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6 order-md-1">
                    <img src="<?php echo $site_url; ?>static/images/home/websitedesignposter.webp" class="img-fluid" width="540"
                        height="447" loading="lazy" style="object-fit: cover;" alt="responisive" data-aos="fade-right">
                </div>
            </div>
        </div>
    </section>
<!-- strategy end -->

<!-- form start -->
<?php  include_once __DIR__. '/common/form.php'; ?>
<!-- form end -->
<!-- reviews start -->
<?php  include_once __DIR__. '/common/testimonials.php'; ?>
<!-- reviews end -->

<!-- Footer start -->
<?php  include_once __DIR__. '/common/footer.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->

</body>

</html>