<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->

<link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/home.css?var=<?php echo time();?>">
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


    @media(max-width:627px){
        .text-black{
            text-align:center;
        }
    }
</style>
<!-- banner -->
<section>
    <div class="top-banner d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <img src="<?php echo $site_url; ?>static/images/web/newbannerlatest.png" width="100%" height="100%" alt="banner" style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center pt-5">
            <div class="col-10">
                <div class="row py-5 justify-content-center">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h1 style="font-family: popins; font-size: 3.5rem; font-weight: 500;">Best Website Designing & Development Company</h1>
                        <p class="mb-0">Get Professional Website for Your Business in Affordable Price.</p>
                        <p>Call for Free Proposal Now</p>
                        <a href="<?php echo $site_url; ?>contact" class="btn btn-danger mb-4">Let's Discuss Your Project</a>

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
<!-- clients -->
  <?php  include_once __DIR__. '/./common/clients.php'; ?>
<!--end clients -->

<section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between align-items-center justify-content-center text-justify ">
                <div class="col-lg-6 col-md-6 order-md-2 d-flex flex-column justify-content-center align-items-start">
                    <h2 class="text-black" style="font-family: popins; font-size: 40px; font-weight: 300;">Mildain Digital Agency MDA91 Leading Website Designing Company</h2>
                    <p class="#" style="color:#2c2b2b;" >
                        In today’s world, your website is often the very first impression people have of your business. At MDA91, we believe
a great website is more than just design and code; it's a reflection of your vision, your story, and the value you bring
to your customers.
With our experience of helping 250+ businesses across India and overseas, we know how to create websites that
don’t just look good but also deliver results whether it’s attracting new customers, building trust, or growing online
sales.</p>
                    <p class="#"style="color:#2c2b2b;">At MDA91, we listen to your
needs, adapt to your vision, and design websites that are rich in personality, functionality,
and detail—helping your brand makes a lasting impact online. <a href="<?php echo $site_url; ?>contact" class="font-weight-bold text-primary">call now!</a></p>
                    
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
                <h2 style="font-family: popins; font-size: 40px; font-weight: 300; color:black;">Best Website Designing & Development Services</h2>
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
    
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-lg-6 order-lg-12 my-5 mx-auto">
                <h2 class="service1">Providing Best Website Features in Market</h2>
                <p class="text-justify testihead">Enhance your online presence with Mildain Digital Agency MDA91, delivering top-tier
website development and digital solutions. We create responsive, SEO-optimized
websites that drive traffic, improve user experience, and maximize conversions. Partner
with us for cutting-edge web design, robust performance, and secure, scalable digital
growth for your business.</p>
                <ul>
                    <li class="testihead">SEO-Friendly Website Structure</li>
                    <li class="testihead">Website Redesign &amp; Revamp</li>
                    <li class="testihead">Payment Gateway Integration</li>
                    <li class="testihead">Shopping Cart &amp; Checkout System</li>
                    <li class="testihead">User Registration/Login Module</li>
                    <li class="testihead" >CRM Integration (HubSpot, Salesforce)</li>
                    <li class="testihead">Third-Party API Integrations</li>
                    <li class="testihead">Live Chat &amp; WhatsApp Integration</li>
                    <li class="testihead">Custom Forms &amp; Lead Capture</li>
                    <li class="testihead">SSL Certificate &amp; HTTPS Setup</li>
                    <li class="testihead">Firewall &amp; Security Plugins</li>
                    <li class="testihead">Data Encryption &amp; GDPR Compliance</li>
                    <li class="testihead">Regular Website Backups</li>
                    <li class="testihead">On-Page SEO Optimization</li>
                    <li class="testihead">Technical SEO Audits</li>
                    <li class="testihead">Google Analytics &amp; Tag Manager Setup</li>
                </ul>


                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mb-4">Get Quotes</a>
            </div>
            <div class="col-lg-6 order-lg-1 m-auto"><img src="static/images/cyber/webdev.png" alt="pcidss" width="100%"></div>
        </div>
    </div>
</section>

<!-- technologies start -->
<section class="whitebg">
    <div class="container py-5 text-white">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h2 class="mt-5 wehead " style="font-family: popins; font-size: 40px; font-weight: 300; color:black;" >We gained experience by delivering various challenging projects successfully.</h2>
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

 <section style="background-color: #457b9d;position:relative;overflow:hidden;">
    <div class="container py-5 text-white">
     <div class="row">
      
            <div class="col-lg-12 order-lg-12 my-5 mx-auto">
                <h2 style="font-family: popins; font-size: 40px; font-weight: 300;">Why Trust Mildain Digital Agency MDA91?</h2>
                <p> Selecting a marketing agency has never been more crucial for businesses, especially given how quickly everything is shifting online. At Mildain Digital Agency MDA91, we specialize in more than just providing services; we weave success stories. Here’s how we have earned the trust of businesses from all corners of India and helped them grow their digital presence:</p>
                <ul>
                    <li style="font-family: popins; font-size: 27px; font-weight: 300;">We Foster Outbound Growth For Your Business</li>
                    <li style="font-family: popins; font-size: 27px; font-weight: 300;">Overseeing All Digital Marketing Services In One Place</li>
                     <li style="font-family: popins; font-size: 27px; font-weight: 300;">Best In Class Service Provider With Relevant Knowledge</li>
                    <li style="font-family: popins; font-size: 27px; font-weight: 300;">Open Communication And Reports Solving Client Expectations</li>
                     <li style="font-family: popins; font-size: 27px; font-weight: 300;">Developed For All Sectors And Industries Solutions</li>
                    <li style="font-family: popins; font-size: 27px; font-weight: 300;">Recurrent Data And Crucial Performance Index Checked</li>
                     <li style="font-family: popins; font-size: 27px; font-weight: 300;">Latest Innovations In The Data Industry: Tools & Technologies</li>
                   

                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mb-4">Get Quotes</a>
            </div>
           <!-- <div class="col-lg-6 order-lg-1 m-auto"><img src="static/images/cyber/CYBER.png" alt="" width="100%"></div> -->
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
                                aria-controls="webdesign" role="link" aria-selected="true" aria-label="Websites">Web Design</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="ecommerce-tab" data-toggle="tab" href="#ecommerce"
                                aria-controls="ecommerce" role="link" aria-selected="false" aria-label="E-commerce">E-commerce</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="graphicsdesign-tab" data-toggle="tab" href="#graphicsdesign"
                                aria-controls="graphicsdesign" role="link" aria-selected="false" aria-label="Graphics">Secure</a>
                        </li>
                    </ul>
                    <div class="tab-content px-4 py-5 bg-dark" id="myTabContent" style="max-width: 385px;">
                        <div class="tab-pane fade show active" id="webdesign" role="tabpanel"
                            aria-labelledby="webdesign-tab">
                            <h2>Web Design</h2>
                            <p>We place your ideas into web design, provide a user-friendly experience, and make plans
                                to
                                help you drive prospect traffic.</p>
                            <ul class="#">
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
                            <ul class="#">
                                <li>AI Integration</li>
                                <li>The Cloud</li>
                                <li>Voice Assistant</li>
                                <li>Assistive Technology</li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="graphicsdesign" role="tabpanel"
                            aria-labelledby="graphicsdesign-tab">
                            <h2>Secure</h2>
                            <p>We design websites using advanced technologies that help to make your website secure, protected & free of malware & threats.</p>
                            <ul class="#">
                                <li>SSL Certificate </li>
                                <li>HTTPS Setup</li>
                                <li>Firewall & Security Plugins</li>
                                <li>Data Encryption</li>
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
                    <h2 style="font-family: popins; font-size: 40px; font-weight: 300; color:black;">Stay ahead of the competitors and trends</h2>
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
 <!-- <section style="background-color: #f0f5f9;">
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
    </section> -->
<!-- strategy end -->

<!-- form start -->
<?php  include_once __DIR__. '/common/form.php'; ?>
<!-- form end -->
<!-- reviews start -->
<?php  include_once __DIR__. '/common/testimonials.php'; ?>
<!-- reviews end -->

<!-- Footer start -->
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

</body>

</html>