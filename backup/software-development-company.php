<!-- Header start -->
<?php require_once __DIR__. '/common/header.php'; ?>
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
        <img src="<?php echo $site_url; ?>static/images/web/banner-website.webp" width="100%" height="100%" alt="banner" style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center pt-5">
            <div class="col-10">
                <div class="row py-5 justify-content-center">
                    <div class="col-lg-6 banner-text px-md-0">
                        <h2>Discover, Develop, Deploy </h2>
                        <p class="mb-0">Unleash the full capabilities of your business through our digital engineering solutions.</p>
                        <!-- <p>Call for Free Proposal Now</p> -->
                        <br>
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
<!-- <nav class="navbar navbar-expand-sm navbar-dark" style="background-color: #000000;">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" href="#ai">Artificial Intelligence / Machine Learning</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#am">Application Modernization</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#cc">Cloud Computing</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#mo">Manufacturing Operations</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#ca">Cognitive Automation</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#ea">Enterprise Application</a>
    </li>
  </ul>
</nav> -->
<!-- Services start -->
<section style="background-color: #1d2731;">
    <div class="container py-md-5 py-4 text-white">
        <div class="row py-4">
            <div class="col-12 text-center">
                <h2 style="font-family: popins; font-size: 50px; font-weight: 300;">Best Software and Application Development Services</h2>
            </div>
        </div>
        <!-- <div class="row">
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d7-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/responsive2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Responsive website</h4>
                    <p class="">The dynamic web development approach that makes your web pages fit in
                        entire
                        screens available in the digital world.</p>
                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d8-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/E-Commerce2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">E-Commerce Website</h4>
                    <p class="">The website that allures your customers and inspires them to buy and sell goods, digital products, and services online.</p>
                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d9-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/Corporate2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Corporate Website</h4>
                    <p class="">The website, which is often used as a landing page for advertising purposes, requires high UI and UX development.</p>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d10-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/E-learning2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">E-learning Website</h4>
                    <p class="">Building a robust website is the need to deliver skill-based knowledge to numerous participants at it or different times.</p>
                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d11-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/SmallBusiness2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Small Business Website</h4>
                    <p class="">A business, which is yet to explore the entire marketplaces, needs website design to portray it as a brand.</p>
                </div>
            </div>
            <div class="col-md-4 my-3 d-fill">
                <div class="inner-box h-100 d12-ads" data-aos="zoom-in">
                    <div class="icon-box"><img src="<?php echo $site_url; ?>static/images/web/Web Application2.webp" width="64" height="62" alt="responisive"></div>
                    <h4 class="font-weight-bold mb-3">Web Application</h4>
                    <p class="">Creating a web application that offers great UX requires years of experience and expertise, which we own by passion.</p>
                </div>
            </div>

        </div> -->

        <div class="row" id="ai" data-aos="zoom-in">
            <div class="col-md-12 my-3 d-fill"></div>
        </div>
        <div class="row inner-box h-100  d12-ads my-5" id="am" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Artificial Intelligence / Machine Learning</h4>
                <h5 class="text-left">Building solutions surpassing human capabilities</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">In the realm of cutting-edge technology, our software development for artificial intelligence and machine learning pioneers innovative solutions. Our expert team crafts tailored applications, employing advanced algorithms and data analysis techniques to empower businesses with intelligent systems, revolutionizing efficiency and decision-making capabilities.</p>
            </div>
        </div>
        <div class="row inner-box h-100  d13-ads my-5" id="" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Application Modernization</h4>
                <h5 class="text-left">Augmenting the mobile experience for your users</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">In the fast-evolving landscape of technology, our software development for Application Modernization breathes new life into legacy systems. We adeptly transform outdated applications, leveraging contemporary frameworks and architectures. Our streamlined approach ensures enhanced performance, scalability, and compatibility, ensuring seamless integration with modern infrastructure.</p>
            </div>
        </div>
        <div class="row inner-box h-100 d15-ads my-5" id="cc" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Cloud Computing</h4>
                <h5 class="text-left">Enable scalability on-demand with cloud computing</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">Our software development for Cloud Computing harnesses the power of distributed resources, crafting scalable and secure applications. We specialize in optimizing cloud-native solutions, enabling businesses to leverage flexible, on-demand services. Our expertise ensures seamless migration, efficient utilization of resources, and robust architectures for unparalleled performance in the cloud.</p>
            </div>
        </div>
        <div class="row inner-box h-100 d1-ads my-5" id="mo" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Manufacturing Operations</h4>
                <h5 class="text-left">Unwavering commitment to perfection</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">Manufacturing Operations demand precision, and our expertise optimizes every facet. We orchestrate seamless workflows, employing advanced technologies to enhance efficiency, quality control, and supply chain management. Our solutions streamline production processes, ensuring compliance, costeffectiveness, and innovation, fostering sustainable growth in the dynamic manufacturing landscape.</p>
            </div>
        </div>
        <div class="row inner-box h-100 d2-ads my-5" id="ca" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Cognitive Automation</h4>
                <h5 class="text-left">Maximizing capabilities by strengthening technology</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">Cognitive Automation epitomizes intelligent processes, and our expertise leverages AI-driven solutions to redefine efficiency. We pioneer transformative systems, merging machine learning and human-like reasoning. Our approach automates complex tasks, enhancing decision-making, productivity, and adaptability, empowering businesses to navigate evolving challenges with unparalleled cognitive prowess.</p>
            </div>
        </div>
        <div class="row inner-box h-100 my-5 d6-ads" id="ea" style="background-color: #000000; border-radius:15px;" data-aos="zoom-in">
            <div class="col-md-5 my-3 d-fill">
                <h4 class="font-weight-bold mb-3 text-left">Enterprise Application</h4>
                <h5 class="text-left">Exceeding expectations by surpassing benchmarks</h5>
            </div>
            <div class="col-md-7 my-3 d-fill">
                <p class="text-left">Enterprise Applications are the backbone of modern business, and our proficiency lies in crafting robust, scalable solutions. We design tailored software to streamline operations, integrating functions like CRM, ERP, and HRM. Our focus on usability and integration ensures seamless workflows, empowering organizations for sustained growth and agility.</p>
                <ul class="text-left">
                    <li>ERP Software Development</li>
                    <li>Custom CRM Development</li>
                    <li>AR/VR Development</li>
                    <li>IoT Development</li>
                    <li>Microservices</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Services end -->

<!--    We Help You Sell More And Sell Better end-->
<section style="background-color: #16161d;position:relative;overflow:hidden;">
    <img src="<?php echo $site_url; ?>static/images/home/one-stop.webp" class="d-md-block d-none" style="position:absolute;right:0;bottom:0" alt="one-stop.png">
    <div class="container py-5 text-white">
        <div class="row">
            <div class="col-md-6">
                <h2 class="mt-4" style="font-size: 40px;">MDA91 is your one-stop </h2>
                <h5 class="mb-3">destination to embrace Designing, Web Development, & Marketing Solutions!</h5>
                <p>Get your expected ROI. Hire the most experienced team of veterans,
                    who are skilled in UI and UX.
                </p>
                <h5 class="font-weight-bold mt-4">We offer:</h5>
                <ul class="lstimg">
                    <li>Web Design: Custom-made & Responsive</li>
                    <li>Website Development: Meeting entire UX requirements</li>
                    <li>Brand Promotion: Crafting Brand Identity, Building ORM, Creating Customer Loyalty</li>
                    <li>Quality Leads: Engaging Traffic, and Segregating Visitors from Prospects</li>
                    <li>The required ROI is guaranteed</li>
                </ul>
                <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss Your Project</a>
            </div>
        </div>
    </div>
</section>
<!-- technologies start -->
<section style="background-color: #1d2731;">
    <div class="container py-5 text-white">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h2 class="mt-5" style="font-family: popins; font-size: 40px; font-weight: 300;">We gained experience by delivering various challenging projects successfully.</h2>
                <p>Our experts will choose the platform and technology that meets your needs!</p>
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