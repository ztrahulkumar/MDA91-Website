<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>

<!-- Header end -->
<style>
.form-control {
    background-color: #f5f5f5 !important;
    background-clip: padding-box;
    border: none !important;
}
    p {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        font-size: 22px;
    }
    h2, td, .lstimg li{
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }
     .ct-size{
        font-size: 3.5rem;
     }
     .ct-size2{
        font-size: 1.5rem;
     }
       .form-bg{
         background-color: #2f4f4f;
    padding-top: 13px;
       }
     
</style>
<!-- banner -->
  <!-- HERO -->
      <section class="banner-img">
        <img src="<?php echo $site_url; ?>static/images/new-images/contact-us.webp" alt="Security Services" class="banner-bg-img">
        <div class="img-hero container">
          <div class="container">           
              
              <h1 class="text-focus">Contact-Us</h1>
              <p class="text-focus">
                Have queries? please fill up the contact details below to get in touch with us promptly.</p>              
        </div>
        </div>
      </section>
<!-- <section>
    <div class="top-banner">
        <img src="./static/images/contact/contact-us.webp" width="100%" height="100%" alt="banner"
            style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
        <div class="row justify-content-center align-items-center py-5">
            <div class="col-10">
                <div class="row py-5">
                    <div class="col-lg-12 banner-text px-md-0 ">
                        <h1 class="text-center ct-size";>Contact-Us</h1>
                        <p class="text-center ct-size2";>Have queries? please fill up the contact details below to get in touch with us promptly.
</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!-- banner end -->
 <!-- start form section -->
<section class="sticky-process-section">   
 <div class="faq-cont container">
 <div class="faq-form-grid">
 <div class="form-card " role="dialog" aria-modal="true" aria-labelledby="dmModalTitle">
    
    <!-- Close Button -->
    <button class="dm-popup-close" onclick="closeDmPopup()" aria-label="Close Popup" fdprocessedid="ahlbab">×</button>
    
    <!-- Header -->
    <div>
      <h2 id="dmModalTitle" style="margin-top:0px">Didn’t Find What You Were Looking For?</h2>
      <p class="bento-desc">We’ve got more answers waiting for you! If your question didn’t make the list, don’t hesitate to reach out.</p>
    </div>

    <!-- Form -->
    <!-- <form class="dm-popup-form" action="#" method="POST" onsubmit="handleDmFormSubmit(event)"> -->
      <form class="dm-popup-form" action="http://103.127.29.123/newmda/thankyou.php" method="POST">
      
      <!-- Row 1 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="text" name="first_name" placeholder="Name*" required="" fdprocessedid="oeru8i" class="faq-form">
        </div>       
        <div class="dm-field-group">
          <input type="text" name="company" placeholder="Company*" required="" fdprocessedid="hsyg87" class="faq-form">
        </div>
      </div>

      <!-- Row 2 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="email" name="email" placeholder="Email*" required="" fdprocessedid="ifc4fq" class="faq-form">
        </div>       
        <div class="dm-field-group">
          <input type="text phone" name="phone" placeholder="Phone*" required="" fdprocessedid="23hk59" class="faq-form">
          <input type="hidden" class="recaptchaResponses" name="recaptcha_token">
          <input type="hidden" name="action" value="contact_us" class="faq-form">
        </div>
      </div>

      <!-- Row 3 -->
      <div class="dm-form-row dm-col-2">
        <div class="dm-field-group">
          <select name="industry" required="" fdprocessedid="ozwmr78" class="faq-form">
            <option value="" disabled="" selected="">Industry*</option>
            <option value="technology">Technology &amp; IT</option>
            <option value="ecommerce">E-commerce</option>
            <option value="healthcare">Healthcare</option>
            <option value="education">Education</option>
            <option value="manufacturing">Industrial &amp; Manufacturing</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>

      <!-- Textarea Row -->
      <div class="dm-field-group full-width">
        <label class="dm-label">Project Information <span class="req">*</span></label>
        <textarea name="project_info" rows="4" placeholder="Fill in as much detail as you care to share: goals, motivation, inspiration, challenges." required="" class="faq-form"></textarea>
      </div>

      <!-- Submit CTA -->
      <button type="submit" class="nav-cta" fdprocessedid="sys2e">Submit Request</button>
    </form>

  </div>
 <div class="faq-card">
    
    </div>

 </div>
 </div>
</section>
 <!-- end form section -->
 <section style="background-color: #1e7570;">
    <div class="container py-5 text-white">
        <div class="row">
            
                  <div class="col-md-6 form-bg">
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
          
            <div class="col-md-6">
                <p class="mb-4 font-weight-bold ">You don't always need a plan. Sometimes all you need to do is Sit
                    back, Relax and Trust.</p>

                <ul class="list-unstyled">
                    <li><img src="./static/images/common/locationnew.png" width="20" height="20" alt="email"> <b>Mildain Solutions
                            LLP</b><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Plot no - 1, Ground Floor,
                        <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Film City, Sector 16A<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Noida,
                        Uttar Pradesh 201301
                    </li>
                    <li class="mt-3"><img src="./static/images/common/emailnew.png" width="20" height="20" alt="email">
                        info@mda91.com
</li>
                    <li class="mt-3"><a href="https://api.whatsapp.com/send?phone=+9184471 21833" target="_blank"
                            class="whatsapp"><img src="./static/images/common/phonenew.png" width="20" height="20"
                                alt="whatsapp"> +91 84471 21833</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- goggle recaptcha -->


<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3504.136864659103!2d77.3135228!3d28.5656526!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce58beaa211f9%3A0xd8bab49fbbef79bf!2sMildain%20Digital%20Agency%3A%20Digital%20Marketing%20%7C%20SEO%20Services%20%7C%20Web%20Development!5e0!3m2!1sen!2sin!4v1755167129670!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>


  <!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->

<?php
$cta_title = "Empower Your Workforce with Corporate Training";
$cta_btn   = "Contact Us";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
include_once __DIR__. '/common/footer-1.php'; ?>
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->
</body>

</html>