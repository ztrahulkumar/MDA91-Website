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
        <img src="<?php echo $site_url; ?>static/images/new-images/contact-us.webp" alt="contact-us" class="banner-bg-img">
        <div class="img-hero container">
          <div class="container">           
              
              <h1 class="text-focus">Contact-Us</h1>
              <p class="text-focus">
                Have queries? please fill up the contact details below to get in touch with us promptly.</p>              
        </div>
        </div>
      </section>
<!-- banner end -->
 <!-- clients -->
<?php  include_once __DIR__. '/common/clients.php'; ?>
<!-- clients end -->
 <!-- start form section -->
<section class="new-pad-sect">   
 <div class="container">
 <div class="contact-form-grid">
 <div class="form-card " role="dialog" aria-modal="true" aria-labelledby="dmModalTitle">
    
    <!-- Close Button -->
    <button class="dm-popup-close" onclick="closeDmPopup()" aria-label="Close Popup" fdprocessedid="ahlbab">×</button>
    
    <!-- Header -->
    <div>
      <h2 class="pop-heading" id="dmModalTitle" style="margin-top:0px">Didn’t Find What You Were Looking For?</h2>
      <p class="bento-desc">We’ve got more answers waiting for you! If your question didn’t make the list, don’t hesitate to reach out.</p>
    </div>

    <!-- Form -->
    <!-- <form class="dm-popup-form" action="#" method="POST" onsubmit="handleDmFormSubmit(event)"> -->
      <form class="dm-popup-form" action="<?php echo $site_url;?>thankyou.php" method="POST">
      
      <!-- Row 1 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="text" name="name" placeholder="Name*" required="" fdprocessedid="oeru8i" class="faq-form input">
        </div>       
        <div class="dm-field-group">
          <input type="text" name="company" placeholder="Company"  fdprocessedid="hsyg87" class="faq-form input">
        </div>
      </div>

      <!-- Row 2 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="email" name="email" placeholder="Email" fdprocessedid="ifc4fq" class="faq-form email">
        </div>       
        <div class="dm-field-group">

          <input type="text" name="phone" placeholder="Phone*" required="" fdprocessedid="23hk59" class="faq-form phone" pattern="[0-9]{10}" minlength="10"
                        maxlength="10" required>
          <input type="hidden" class="recaptchaResponses" name="recaptcha_token">
          <input type="hidden" name="action" value="contact_us" class="faq-form">
          <input type="hidden" name="urll" value="<?php echo $actual_link;?>">
        </div>
      </div>
      <!-- Textarea Row -->
      <div class="dm-field-group full-width">
        <label class="dm-label">Project Information</label>
        <textarea name="message" rows="4" placeholder="" class="faq-form input"></textarea>
      </div>

      <!-- Submit CTA -->
      <button type="submit" class="nav-cta" fdprocessedid="sys2e">Submit Request</button>
    </form>

  </div>
 <div class="contact-details">
    <div>
      <h2 class="pop-heading">You don't always need a plan. Sometimes all you need to do is Sit back, Relax and Trust.</h2>
      <div class="cont-list pt-4">
                  <ul>
                    <li><a href="mailto:info@mda91.com">📧 &nbsp;info@mda91.com</a></li>
                    <li><a href="tel:+91 89291 99704">📞 &nbsp;+91 89291 99704</a></li>
                    <!-- <li><a href="tel:+91 89291 99704">☎️ &nbsp;+91 89291 99704</a></li> -->
                    <li><a href="#">📍 &nbsp;82 King Street, Manchester, UK</a></li>
                    <li><a href="#">📍&nbsp;Austin, Texas, USA</a></li>
                    <li><a href="#">📍&nbsp;World Trade Center, Bengaluru, India</a></li>
                    <li><a href="#">📍&nbsp;BGR Tower, Film City, Noida, India</a></li>
                    <!-- <li><a href="#">📍&nbsp;Mildain Solutions LLP, Plot no - 1, Ground Floor, BGR Tower, Film City, Noida, India</a></li> -->
                   </ul>
                </div>
    </div>
    </div>
 </div>
 </div>
</section>
 <!-- end form section -->
<!-- goggle recaptcha -->
<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3504.136864659103!2d77.3135228!3d28.5656526!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce58beaa211f9%3A0xd8bab49fbbef79bf!2sMildain%20Digital%20Agency%3A%20Digital%20Marketing%20%7C%20SEO%20Services%20%7C%20Web%20Development!5e0!3m2!1sen!2sin!4v1755167129670!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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