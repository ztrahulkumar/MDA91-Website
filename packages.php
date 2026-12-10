
    <!-- Header start -->
    <?php require_once __DIR__. '/common/header.php'; ?>
    <!-- Header end -->
    <link rel="stylesheet" type="text/css" href="<?php echo $site_url;?>static/css/packages.css?var=<?php echo time();?>">
    <!-- banner -->
    <section>
        <div class="top-banner">
            <img src="<?php echo $site_url;?>static/images/common/bannerpackages.webp" width="100%" height="100%" alt="banner"
                style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
            <div class="row justify-content-center align-items-center py-5">
                <div class="col-10">
                    <div class="row py-5">
                        <div class="col-lg-6 banner-text px-md-0">
                            <h1>Packages</h1>
                            <p>Customized Solutions that fits to all bill
                            </p>
                            <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mb-4">Let's Discuss Your Project</a>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner end -->
    <!-- packages -->
   <style>
   p {
        font-family: 'Open Sans';
        font-size: 20px;
    }
    h2, td, .lstimg li{
        font-family: 'Open Sans';
    }
   </style>
   <section style="background-color: #1d2731;">
    <div class="container">
        <h2 class="text-center text-white py-5" style="font-family: popins; font-size: 60px; font-weight: 300;">Affordable Service Packages</h2>
    </div>
    <div class="bg-vectors"></div>
    <div class="container">
        <h2 class="text-center text-white">START-UP PLAN</h2>
    </div>
    <div class="container" style="position:relative">
        <button class="btn btn-dark ctrl lctrl" onclick="slide('left','startup')" style="background-color: #0b2d5d;">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="btn btn-dark ctrl rctrl" onclick="slide('right','startup')" style="background-color: #0b2d5d;">
            <span class="carousel-control-next-icon"></span>
        </button>
        <div class="packages-container">
            <ul class="packages" id="startup" data-slided='0'>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Basic Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹10,000<br> <span>₹15,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>5 Pages</li>
                            <li>Free TLD Domain</li>
                            <li>Free Professional Cloud Hosting</li>
                            <li>Free BASIC SEO</li>
                            <li>Responsive Layout</li>
                            <li>Basic Logo Design</li>
                            <li>1 Business Mail</li>
                            <li>Basic Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Social Media Integration</li>
                            <li>Spam Protection</li>
                            <li>Monthly Backup</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package active">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Starter Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹20,000<br> <span>₹30,000</span></p>
                            </div>
                        </div>
                        <ul class="package-ul">
                            <li>Free TLD Domain</li>
                            <li>SSL Certificate</li>
                            <li>Hosting</li>
                            <li>10 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Logo Designing only for website</li>
                            <li>3 Business Mail</li>
                            <li>Basic Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Spam Protection</li>
                            <li>Monthly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>1 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                        <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Plus Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹30,000<br> <span>₹40,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Hosting</li>
                            <li>20 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Standard Logo Design</li>
                            <li>3 Business Mail</li>
                            <li>Standard Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Spam Protection</li>
                            <li>Monthly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>2 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Pro Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹40,000<br> <span>₹60,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Hosting</li>
                            <li>30 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Standard Logo Design</li>
                            <li>5 Business Mail</li>
                            <li>Standard Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Spam Protection</li>
                            <li>Monthly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>3 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="container mt-5">
        <h2 class="text-white text-center">BUSINESS PLAN</h2>
    </div>
    <div class="container" style="position:relative">
        <button class="btn btn-dark ctrl lctrl" onclick="slide('left','bussiness')" style="background-color: #0b2d5d;"><span
                class="carousel-control-prev-icon"></span></button>
        <button class="btn btn-dark ctrl rctrl" onclick="slide('right','bussiness')" style="background-color: #0b2d5d;"><span
                class="carousel-control-next-icon"></span></button>
        <div class="packages-container">
            <ul class="packages" id="bussiness" data-slided='0'>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Basic Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹25,000<br> <span>₹40,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Hosting</li>
                            <li>10 Pages</li>
                            <li>Free BASIC SEO</li>
                            <li>Responsive Layout</li>
                            <li>Regular Logo Design</li>
                            <li>3 Business Mail</li>
                            <li>Basic Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Monthly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>1 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package active">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Starter Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹25,000<br> <span>₹35,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Payment Gateway</li>
                            <li>Hosting</li>
                            <li>Live Chat</li>
                            <li>20 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Standard Logo Design</li>
                            <li>5 Business Mail</li>
                            <li>Standard Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Cloudflare Integration</li>
                            <li>Google Analytics</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Weekly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>2 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Pro Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹55,000<br> <span>₹60,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Payment Gateway</li>
                            <li>Hosting</li>
                            <li>Live Chat</li>
                            <li>30 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Standard Logo Design</li>
                            <li>5 Business Mail</li>
                            <li>Standard Slider</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration</li>
                            <li>Cloudflare Integration</li>
                            <li>Google Analytics</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Weekly Backup</li>
                            <li>Every Months Updates</li>
                            <li>Every Months Reports</li>
                            <li>Wordfence Security</li>
                            <li>Client Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>3 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="container mt-5">
        <h2 class="text-white text-center">E-COMMERCE PLAN</h2>
    </div>
    <div class="container" style="position:relative">
        <button class="btn btn-dark ctrl lctrl" onclick="slide('left','ecommerce')" style="background-color: #0b2d5d;"><span
                class="carousel-control-prev-icon"></span></button>
        <button class="btn btn-dark ctrl rctrl" onclick="slide('right','ecommerce')" style="background-color: #0b2d5d;"><span
                class="carousel-control-next-icon"></span></button>
        <div class="packages-container">
            <ul class="packages" id="ecommerce" data-slided='0'>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Basic Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹35,000<br> <span>₹45,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Payment Gateway</li>
                            <li>Features- New User Registration</li>
                            <li>User Login</li>
                            <li>Dashboard for Product and category add</li>
                            <li>Add to Cart</li>
                            <li>Checkout though payment gateway</li>
                            <li>Live Chat</li>
                            <li>10 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Premium Logo Design</li>
                            <li>5 Business Mail</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration.</li>
                            <li>Cloudflare Integration</li>
                            <li>Google Analytics</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Daily Backup</li>
                            <li>Every Month Updates</li>
                            <li>Every Month Reports</li>
                            <li>Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>1 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package active">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Plus Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹45,000<br> <span>₹60,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Payment Gateway</li>
                            <li>Features- New User Registration</li>
                            <li>User Login</li>
                            <li>Dashboard for Product and category add</li>
                            <li>Add to Cart</li>
                            <li>Checkout though payment gateway</li>
                            <li>Live Chat</li>
                            <li>15 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Premium Logo Design</li>
                            <li>5 Business Mail</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration.</li>
                            <li>Cloudflare Integration</li>
                            <li>Google Analytics</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Daily Backup</li>
                            <li>Every Month Updates</li>
                            <li>Every Month Reports</li>
                            <li>Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>3 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
                <li class="package">
                    <div class="package-container">
                        <div class="package-top">
                            <div class="package-name">
                                <p>Pro Website<br> <span>Package</span></p>
                            </div>
                            <div class="package-price">
                                <p>₹75,000<br> <span>₹90,000</span></p>
                            </div>

                        </div>
                        <ul class="package-ul">
                            <li>Including Domain</li>
                            <li>SSL Certificate</li>
                            <li>Payment Gateway</li>
                            <li>Features- New User Registration</li>
                            <li>User Login</li>
                            <li>Dashboard for Product and category add</li>
                            <li>Unlimited Products and categories</li>
                            <li>Add to Cart</li>
                            <li>Checkout though payment gateway</li>
                            <li>Live Chat</li>
                            <li>25 Pages</li>
                            <li>Free Premium SEO</li>
                            <li>Responsive Layout</li>
                            <li>Premium Logo Design</li>
                            <li>10 Business Mail</li>
                            <li>Mobile Optimization</li>
                            <li>Image Optimization</li>
                            <li>Content Optimization</li>
                            <li>Contact Form</li>
                            <li>Lead Generation Form</li>
                            <li>Google map Integration</li>
                            <li>Social Media Integration.</li>
                            <li>Cloudflare Integration</li>
                            <li>Google Analytics</li>
                            <li>Newsletter Subscription</li>
                            <li>Testimonials</li>
                            <li>Spam Protection</li>
                            <li>Daily Backup</li>
                            <li>Every Weeks Updates</li>
                            <li>Every Weeks Reports</li>
                            <li>Premium Wordfence Security</li>
                            <li>Admin Panel</li>
                            <li>24/7 Customer Support</li>
                            <li>3 Month Maintenance</li>
                        </ul>
                        <div class="package-bottom">
                            <a href="<?php echo $site_url;?>contact" class="m-auto"><button class="btn">Buy Now</button></a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
   </section>
    <!-- packages end -->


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

    <script>
    //    slider code needs direction to slide and id of slider + also data-slided attribute on id needs to be set to 0
    const slide = (direction, id) => {
        let packages = document.getElementById(id);
        let slided = parseInt(packages.getAttribute('data-slided'));
        //        console.log(slided);
        let active = packages.querySelector('.active');
        if (direction === 'left') {
            if (active.previousElementSibling == null) {
                return
            }
            active.classList.remove('active');
            if (slided == 0) {
                slided = packages.firstElementChild.offsetWidth;
                packages.style.transform = 'translateX(' + slided + 'px)';
                packages.setAttribute('data-slided', slided);
            } else {
                slided += active.previousElementSibling.offsetWidth;
                packages.style.transform = 'translateX(' + slided + 'px)';
                packages.setAttribute('data-slided', slided);
            }
            active.previousElementSibling.classList.add('active');
        } else if (direction === 'right') {
            if (active.nextElementSibling == null) {
                return
            }
            active.classList.remove('active');
            slided -= active.nextElementSibling.offsetWidth;
            packages.style.transform = 'translateX(' + slided + 'px)';
            active.nextElementSibling.classList.add('active');
            packages.setAttribute('data-slided', slided);
        }
    }
    //    swipe handler
    let x_start = null;
    let x_stop = null;
    const checkSwipeDirection = (id) => {
        if (x_start !== null && x_stop !== null) {
            if (x_start - (x_stop + 10) > 0) {
                slide('right', id);
            } else if (x_stop - (x_start + 10) > 0) {
                slide('left', id);
            }
            return null
        }
    }
    var packages = document.querySelectorAll(".packages-container");
    packages.forEach(package => package.addEventListener('mousedown', e => {
        x_start = null;
        x_stop = null;
        x_start = e.clientX;
    }));
    packages.forEach(package => package.addEventListener('mouseup', function(e) {
        let id = this.firstElementChild.id;
        x_stop = e.clientX;
        checkSwipeDirection(id);
    }));
    </script>
</body>

</html>