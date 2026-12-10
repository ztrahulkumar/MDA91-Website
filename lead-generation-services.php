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


    @media(max-width:627px){
        .text-black{
            text-align:center;
        }
    }




    /* css of  card */

    .single-card {
    width: calc(50% - 25px);
    margin-left: 25px;
    margin-bottom: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    transition: box-shadow .3s ease-in-out 0s;
    box-sizing: border-box;
    box-shadow: 0 8px 20px 0 rgba(16, 66, 97, .07);
    padding: 35px 15px;
    border-radius: 10px;
    float: left;
    text-align: center;
}

.cards{
    position: relative;
    width: 100%;
    padding-right: 15px;
    padding-left: 15px;
}
@media (min-width: 768px) {
    .cards{
        -ms-flex: 0 0 50%;
        flex: 0 0 50%;
        max-width: 50%;
    }
}
.secondary-bg {
    background: #f70;
}

.icon-color-1 {
    background: #efdff7;
    color: #b17cc6;
}
.icon-color-2 {
    background-color: #c6e6fd;
    color: #63b0e3;
}
.primary-bg {
    background: #00438b;
}

.single-feature h5{
    margin: 0 0 1rem;
    font-family: 'Comfortaa', sans-serif;
    font-weight: 600;
    line-height: 1.21;
    color: initial;
}

.single-feature .icon {
     font-size: 20px;
     line-height: 21px; 
     display: inline-flex;
     align-items: center;
     justify-content: center;
    padding: 10px;
}

h2 {
    font-size: 2.441em;
    margin: 0 0 1rem;
    font-family: 'Comfortaa', sans-serif;
    font-weight: 600;
    line-height: 1.21;
    color: initial;
}

.features-box h5{
        font-size: 1.25em;
      margin: 0 0 1rem;
    font-family: 'Comfortaa', sans-serif;
    font-weight: 600;
    line-height: 1.21;
    color: initial;
}

</style>
<section>
  <div class="top-banner d-flex align-items-center justify-content-center" style="min-height:100vh;position:relative;">
    <img src="<?php echo $site_url; ?>static/images/web/leadbanner1.png" width="100%" height="100%" alt="banner"
      style="position:absolute;top:0;left:0;right:0;object-fit:cover;">
    <div class="row justify-content-center pt-5" style="width:100%;position:relative;z-index:2;">
      <div class="col-10">
        <div class="row py-5 justify-content-center">
          
          <!-- Left content -->
          <div class="col-lg-6 banner-text px-md-0">
            <h1 style="font-family:Poppins,sans-serif;font-size:3.5rem;font-weight:500;">
              Lead Generation That Delivers Results
            </h1>
            <p class="mb-0">Struggling to convert visitors? We turn prospects into paying customers.</p>
            <p>Call for Free Proposal Now</p>
            <a href="<?php echo $site_url; ?>contact" class="btn btn-danger mb-4">
              Let's Discuss Your Project
            </a>
          </div>

          <!-- Right form -->
          <div class="col-lg-5">
            <div 
              style="
                max-width:380px;
                margin-left:auto;
                background: linear-gradient(135deg, rgb(255 255 255), rgb(255 255 255));
                border-radius:12px;
                box-shadow:0 8px 20px rgba(0,0,0,0.25);
                padding:28px;
                color:#fff;
                transition:transform .3s,box-shadow .3s;
              "
              onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 26px rgba(0,0,0,0.35)';"
              onmouseout="this.style.transform='none';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.25)';"
            >
              <h4 style="font-family:Poppins,sans-serif;font-size:1.7rem;font-weight:600;text-align:center;margin-bottom:20px;color: black;">
                Get Free Quotation for Your Project.
              </h4>

              <?php echo ($_SESSION['message2']); ?>

              <form method="POST" action="<?php echo $site_url . 'thankyou.php'; ?>" style="padding-top:6px;">
                <div style="margin-bottom:14px;">
                  <input type="text" name="name" placeholder="Name*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border: 1px solid rgb(60 60 60);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="email" name="email" placeholder="Email*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border: 1px solid rgb(60 60 60);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="text" name="phone" maxlength="10" placeholder="Phone number*" pattern="[0-9]*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border: 1px solid rgb(60 60 60);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="text" name="message" placeholder="Message"
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                    border: 1px solid rgb(60 60 60);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                  <input type="hidden" name="action" value="banner_form">
                  <input type="hidden" class="recaptchaResponse" name="recaptcha_token">
                </div>

                <button type="submit" name="submit"
                  style="
                    width:100%;
                    background:#e63946;
                    border:none;
                    padding:10px;
                    font-size:1rem;
                    font-weight:600;
                    border-radius:8px;
                    color:#fff;
                    cursor:pointer;
                    transition:background .3s,transform .2s;
                  "
                  onmouseover="this.style.background='#ff4d5a';this.style.transform='translateY(-2px)';"
                  onmouseout="this.style.background='#e63946';this.style.transform='none';">
                  GET STARTED
                </button>

                <p style="text-align:center;margin-top:16px;font-size:0.9rem;opacity:0.9;color: black;">
                  📞 +91 84471 21833 &nbsp;|&nbsp; ✉️ info@mda91.com
                </p>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>




<!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->

<section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between align-items-center justify-content-center text-justify ">
                <div class="col-lg-6 col-md-6 order-md-2 d-flex flex-column justify-content-center align-items-start">
                    <h2 class="text-black" style="font-family: popins; font-size: 40px; font-weight: 300;">
Transform Marketing Efforts Into Revenue Growth</h2>
                    <p class="#" style="color:#2c2b2b;" >
                       Every business faces the challenge of connecting with potential customers who are genuinely interested in their solutions. Our comprehensive approach focuses on creating meaningful connections between your brand and qualified prospects, turning marketing investments into measurable revenue streams.</p>
                    <p class="#"style="color:#2c2b2b;">We partner with companies seeking to build sustainable growth engines rather than temporary marketing campaigns. Through strategic planning and continuous optimization, we help businesses establish long-term lead acquisition systems that scale with growth objectives. <a href="<?php echo $site_url; ?>contact" class="font-weight-bold text-primary">call now!</a></p>
                    
                </div>
                <div class="col-md-6 order-md-1">
                    <img src="<?php echo $site_url; ?>static/images/home/lead-gentration.jpg" class="img-fluid" width="500"
                        height="23rem" loading="lazy"alt="responisive" data-aos="fade-right" style="
    width: 100%;
    height: auto; border-radius: 0.5rem;
">
                </div>
            </div>
           
        </div>
    </section>
  <!-- new For Content -->


 <!--about us section start-->
        <section id="about" class="about-us ptb-100 gray-light-bg py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="about-content-left">
                            <h2>Industry-Specific Lead Generation Solutions</h2>
                            <p class="lead">Proactively syndicate open-source e-markets after low-risk high-yield
                                synergy. Professionally
                                simplify visionary technology before team driven sources. </p>

                            <div class="single-feature my-4">
                                <div class="d-flex align-items-center mb-2">
                                   
                                    <h5 class="mb-0"> <span><img src="<?php echo $site_url; ?>static/images/home/software.gif" style="color: black;" width="40" height="35" alt="icon" />Technology & Software: </h5>
                                </div>
                                <p>Campaigns tailored to SaaS, IT, and enterprise solutions - simplifying complex B2B sales cycles.</p>
                            </div>
                            <div class="single-feature my-4">
                                <div class="d-flex align-items-center mb-2">
                              
                                    <h5 class="mb-0"><span><img src="<?php echo $site_url; ?>static/images/home/Manufacturing.gif" style="color: black;" width="40" height="35" alt="icon" /> Manufacturing & Industrial:</h5>
                                </div>
                                <p>Connect with key decision-makers by highlighting efficiency and cost-saving value.</p>
                            </div>
                             <div class="single-feature my-4">
                                <div class="d-flex align-items-center mb-2">
                                 
                                    <h5 class="mb-0"><span><img src="<?php echo $site_url; ?>static/images/home/Professional.gif" style="color: black;" width="40" height="35" alt="icon" /> Professional Services:</h5>
                                </div>
                                <p>Build thought leadership and generate qualified inquiries through trust and expertise.</p>
                            </div>
                        </div>
                    </div>
                   <div class="col-md-6 cards">
    <div class="counter">
        <div class="single-card box-animation-1 secondary-bg text-white">
            <span class="ti-medall-alt color-primary"></span>
            <h3><span class="count">168989</span></h3>
            <p>Leads Generated</p>
        </div>
        <div class="single-card box-animation-2 icon-color-1">
            <span class="ti-headphone-alt"></span>
            <h3><span class="count">58000</span></h3>
            <p>Campaigns Launched</p>
        </div>
        <div class="single-card box-animation-3 icon-color-2">
            <span class="ti-cup"></span>
            <h3><span class="count">78</span> Mill</h3>   <!-- ✅ "Mill" alag -->
            <p>Audience Reached</p>
        </div>
        <div class="single-card box-animation-4 primary-bg text-white">
            <span class="ti-user color-secondary"></span>
            <h3><span class="count">92</span>%</h3>      <!-- ✅ "%" alag -->
            <p>Clients satisfaction</p>
        </div>
    </div>
</div>

                </div>
            </div>
        </section>
        <!--about us section end-->

 <!--our services section start-->
        <section id="services" class="our-services-section ptb-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-9 col-lg-8">
                        <div class="section-heading text-center mb-5">
                            <h2>What Makes Our Approach Different</h2>
                            <p class="lead">These features come standard in all of our hosting plans. Dynamically extend
                                imperatives through open-source quickly niche markets.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-panel icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/Focus.gif" style="color: black;" width="40" height="35" alt="icon" /></span>Quality Over Quantity Focus</h5>
                                <p>Rather than delivering large volumes of unqualified contacts, we prioritize prospect quality through rigorous screening processes. Each lead meets specific criteria before entering your sales pipeline.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-thumb-up icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/Outcome.gif" style="color: black;" width="40" height="35" alt="icon" /></span>Outcome-Based Optimization</h5>
                                <p>We measure success through conversion rates and revenue impact rather than simple lead volumes. This focus ensures campaigns contribute directly to business growth objectives.

</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-mouse-alt icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/Sales Support.gif" style="color: black;" width="40" height="35" alt="icon" /></span>Integrated Sales Support</h5>
                                <p>Our services extend beyond lead generation to include sales enablement and nurturing support. We help optimize your entire conversion process from first contact through deal closure.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-timer icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/Performance.gif" style="color: black;" width="40" height="35" alt="icon" /></span>Transparent Performance Reporting</h5>
                                <p>Detailed analytics provide visibility into campaign performance, lead quality metrics, and ROI measurements. Regular reporting ensures alignment with business objectives and enables data-driven decisions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-cup icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/Lead-Generation.png" style="color: black;" width="40" height="35" alt="icon" /></span>Proven Lead Generation Methodology</h5>
                                <p>From targeted prospecting to multi-channel outreach, we combine strategy and precision to deliver measurable results. Every lead is qualified using BANT criteria to ensure sales-readiness, while ongoing optimization improves conversions and reduces acquisition costs.
                                </p>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6 col-lg-6">
                        <div class="features-box p-4">
                            <div class="features-box-icon">
                                <span class="ti-harddrives icon-md color-primary"></span>
                            </div>
                            <div class="features-box-content single-feature">
                                <h5> <span><img src="<?php echo $site_url; ?>static/images/home/SuccessStories.gif" style="color: black;" width="40" height="35" alt="icon" /></span>Success Stories & Proven Results</h5>
                                <p>Our clients see higher-quality leads and stronger conversions. Tech firms boosted conversion rates by 178% and SaaS companies grew ROI by 227%. Manufacturing clients gained better pipelines, while professional services achieved stronger positioning and steady inquiries.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--our services section end-->


<!-- strategy -->
  
 <!-- strategy -->
 <section style="background-color: #f0f5f9;">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between">
                <div class="col-lg-5 col-md-6 d-flex flex-column justify-content-center align-items-start">
                    <h2 style="font-family: popins; font-size: 40px; font-weight: 300; color:black;">Getting Started With Professional Lead Generation</h2>
                    <p class="black">Ready to transform your lead generation results? We conduct comprehensive consultations to understand your specific challenges and develop customized solutions that align with your growth objectives.</p>
                    <p class="black">Ready to transform your lead generation results? We conduct comprehensive consultations to understand your specific challenges and develop customized solutions that align with your growth objectives.</p>
                    <div class="row">
                        <div class="col-md-12">
                        <a href="<?php echo $site_url; ?>contact" class="btn btn-purple mt-3">Let's Discuss
                                Your
                                Project</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="<?php echo $site_url; ?>static/images/home/lead-gentrationgraph.png" class="img-fluid" width="540" height="447" loading="lazy"
                        style="object-fit: cover;" alt="responisive">
                </div>
            </div>

        </div>
        <!-- strategy -->
 </section>


<!-- form start -->
<?php  include_once __DIR__. '/common/form.php'; ?>
<!-- form end -->


<!-- Footer start -->
<?php  include_once __DIR__. '/common/footer.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->

</body>

<script>
   // 6. custom counter js with scrolling
var isFirstTime = true;
var interval = null;
var countSelector = $('.single-counter > span, .single-card > h3');

if (countSelector.length) {
    var startingTop = countSelector.offset().top - window.innerHeight;
    if (startingTop > 0) {
        $(window).on('scroll', function () {
            if (isFirstTime && $(window).scrollTop() > startingTop) {
                startCounting();
                isFirstTime = false;
            }
        });
    } else {
        startCounting();
    }
}

/**
 * Get the increment value
 * @param value
 * @returns {number}
 */
function incrementValue(value) {
    var incVal = 0;

    if (value <= 10) { // upto 10
        incVal = 1;
    }
    else if (value <= 100) { // up to 100
        incVal = 10;
    }
    else if (value <= 1000) { // up to 1000
        incVal = 25;
    }
    else if (value <= 10000) { // up to 10000
        incVal = 50;
    }
    else if (value <= 100000) { // up to 100000
        incVal = 150;
    }
    else {
        incVal = 500;
    }

    return incVal;
}

/**
 * To start count
 * @param counters all selectors
 * @param start int
 * @param value int
 * @param id int
 */
function count(counters, start, value, id) {
    var localStart = start;
    var inc = incrementValue(value);

    interval = setInterval(function () {
        if (localStart + inc < value) {
            localStart = localStart + inc;
            counters[id].innerHTML = localStart;
        } else {
            counters[id].innerHTML = value; // ✅ exact final value
            clearInterval(interval);        // ✅ stop counter
        }
    }, 40);
}

/**
 * Start the count
 */
function startCounting() {
    var counters = $(".count"); // ✅ sirf numbers select karo
    var countersQuantity = counters.length;
    var counter = [];

    for (var i = 0; i < countersQuantity; i++) {
        counter[i] = parseInt(counters[i].innerHTML);
    }

    for (var j = 0; j < countersQuantity; j++) {
        count(counters, 0, counter[j], j);
    }
}


</script>

</html>