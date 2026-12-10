<?php
    session_start();
    require_once __DIR__. '/../connection/conn.php'; 
    if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') $link = "https"; else $link = "http";
    $link .= "://";
    $link .= $_SERVER['HTTP_HOST'];
    $link .= $_SERVER['REQUEST_URI'];

    if(isset($_GET['slug'])){
        $QryBlog = mysqli_query($conn,"select * from blog where status='0' and publish=1 and slug='".mysqli_real_escape_string($conn,$_GET['slug'])."'");   
        $BlogData = mysqli_fetch_array($QryBlog);
        if($BlogData['seo_keyword']!=''){
            $metaKeyword = $BlogData['seo_keyword'];
        }else{
            //$metaKeyword = "website designing company, website development company, digital marketing company, digital marketing agaency";
            $metaKeyword = "Affordable web design company in India, Angular js web development services, laravel web development company, node js web development company, php web development services, react js web development company, Top 100 web development companies, web development, website designing, website designing and development in India, website designing and development in Noida, website designing in India, website designing India, Website developer in India, website development, website development company in India, Website development company in Noida, website development india";
        }

        if($BlogData['seo_description']!=''){
            $metaDesc = $BlogData['seo_description'];
        }else{
            $metaDesc = "Grow your business with expert digital marketing services from MDA 91 in Noida. We specialize in SEO, Google Ads, UI/UX, and mobile app development.";
        }

        $metaSEO = $BlogData['seo'];
        
    }else{
        $metaDesc = "Grow your business with expert digital marketing services from MDA 91 in Noida. We specialize in SEO, Google Ads, UI/UX, and mobile app development.";
        $metaKeyword = "Affordable web design company in India, Angular js web development services, laravel web development company, node js web development company, php web development services, react js web development company, Top 100 web development companies, web development, website designing, website designing and development in India, website designing and development in Noida, website designing in India, website designing India, Website developer in India, website development, website development company in India, Website development company in Noida, website development india";
        $metaSEO = '';
    }

    if($_SERVER['REQUEST_URI']=='/'){
        $title = 'Digital Marketing Services | Mildain Digital Agency MDA 91';
        $metaDesc = 'Grow your business with expert digital marketing services from MDA 91 in Noida. We specialize in SEO, Google Ads, UI/UX, and mobile app development.';
    }elseif($_SERVER['REQUEST_URI']=='/about'){
        $title = 'About Us - MDA 91 Digital Marketing Agency in Noida';
        $metaDesc = 'Learn how MDA91 empowers brands with digital marketing, web development, and innovative solutions to drive business growth since 2013.';
    }elseif($_SERVER['REQUEST_URI']=='/404'){
        $title = 'Page Not Found - MDA 91 Digital Marketing Services';
        $metaDesc = "Oops! The page you're looking for doesn't exist. Explore MDA 91's digital marketing services or return to our homepage for more.";
    }elseif($_SERVER['REQUEST_URI']=='/blogs/'){
        $title = 'MDA 91 Blog - Latest Insights on Digital Marketing Trends';
        $metaDesc = 'Read expert blogs from MDA91 on digital marketing, SEO, web design, and tech trends to grow your online presence and boost business success.';
    }elseif($_SERVER['REQUEST_URI']=='/contact'){
        $title = 'Contact MDA 91 - Reach Out for Digital Marketing Solutions';
        $metaDesc = 'Get in touch with MDA91 for expert digital marketing, web development, and design solutions tailored to grow your business online.';
    }elseif($_SERVER['REQUEST_URI']=='/cybersecurity-compliance'){
        $title = 'Cybersecurity Compliance Services - MDA 91 Digital Solutions';
        $metaDesc = 'Ensure your business meets cybersecurity compliance standards with MDA91’s expert solutions for risk management, data protection, and regulation."';
    }elseif($_SERVER['REQUEST_URI']=='/digital-marketing-services'){
        $title = 'Digital Marketing Services to Boost Your Business - MDA 91';
        $metaDesc = 'Boost your brand with MDA91’s digital marketing services—SEO, PPC, social media, and content strategies that drive traffic and grow conversions.';
    }elseif($_SERVER['REQUEST_URI']=='/digital-marketing-company'){
        $title = 'Top Digital Marketing Company - MDA 91 for Business Growth';
        $metaDesc = 'Partner with MDA91, a leading digital marketing company in India, for SEO, PPC, and branding strategies that accelerate your business growth.';
    }elseif($_SERVER['REQUEST_URI']=='/packages'){
        $title = 'Affordable Digital Marketing Packages - MDA 91 Services';
        $metaDesc = 'Choose from result-driven digital marketing packages at MDA 91. Boost traffic, leads & ROI with our affordable, custom solutions.';
    }elseif($_SERVER['REQUEST_URI']=='/portfolio'){
        $title = 'MDA 91 Portfolio - Successful Digital Marketing Projects';
        $metaDesc = 'Explore MDA 91’s portfolio showcasing successful digital marketing campaigns, creative designs, and proven results across industries.';
    }elseif($_SERVER['REQUEST_URI']=='/privacy-policy'){
        $title = 'Privacy Policy - MDA 91 Digital Marketing Services';
        $metaDesc = 'Read MDA 91’s Privacy Policy to understand how we collect, use, and protect your data while you explore our digital marketing services.';
    }elseif($_SERVER['REQUEST_URI']=='/refund-policy'){
        $title = 'Refund Policy | MDA 91 - Transparent & Clear Terms';
        $metaDesc = 'Review MDA 91’s Refund Policy to understand our terms on cancellations, returns, and refunds for digital marketing services and training.';
    }elseif($_SERVER['REQUEST_URI']=='/seo-services'){
        $title = 'Top SEO Services to Boost Your Website Traffic | MDA 91';
        $metaDesc = 'Boost your website’s rankings with MDA 91’s expert SEO services. Drive organic traffic, leads, and growth with proven strategies.';
    }elseif($_SERVER['REQUEST_URI']=='/smo-services'){
        $title = 'Boost Social Media Engagement with SMO Services | MDA 91';
        $metaDesc = 'Enhance your brand presence with MDA 91’s SMO services. Engage audiences, grow followers, and boost visibility on top social platforms.';
    }elseif($_SERVER['REQUEST_URI']=='/software-development-company'){
        $title = 'Custom Software Development Services for Business Solutions | MDA 91';
        $metaDesc = 'MDA 91 offers custom software development solutions to drive innovation, streamline operations, and scale your business with ease.';
    }elseif($_SERVER['REQUEST_URI']=='/terms-and-conditions'){
        $title = 'Terms and Conditions | MDA 91 - Your Agreement with Us';
        $metaDesc = 'Review MDA 91’s Terms and Conditions to understand the rules and guidelines for using our digital marketing services and solutions.';
    }elseif($_SERVER['REQUEST_URI']=='/web-development-company'){
        $title = 'Best Website Designing Company | Mildain Digital Agency';
        $metaDesc = 'Mildain Digital Agency offers professional website designing and development services including UI/UX, ecommerce, CMS, and responsive web solutions.';
    }elseif($_SERVER['REQUEST_URI']=='/blogs/how-a-good-website-design-drives-the-impressions'){
        $title = 'How Good Website Design Drives Impressions - MDA 91 Blog';
    }elseif($_SERVER['REQUEST_URI']=='/blogs/how-e-Commerce-website-design-empowers-your-business'){
        $title = 'How E-Commerce Website Design Empowers Your Business - MDA 91';
    }elseif($_SERVER['REQUEST_URI']=='/blogs/technologies-used-in-website-design-and-development'){
        $title = 'Technologies Used in Website Design & Development - MDA 91';
    }elseif($_SERVER['REQUEST_URI']=='/blogs/what-is-responsive-website-design'){
        $title = 'What is Responsive Web Design? Benefits & Insights - MDA 91';
    }elseif($_SERVER['REQUEST_URI']=='/digital-marketing-services-in-delhi-ncr'){
        $title = 'Top Digital Marketing Services in Delhi NCR | MDA91';
        $metaDesc = 'Boost your business with Mildain Digital Agency MDA91—expert SEO, Google Ads, and social media marketing services in Delhi NCR tailored to your goals.';
    }else{
        $title = 'Digital Marketing Services | Mildain Digital Agency MDA 91';
        $metaDesc = 'Grow your business with expert digital marketing services from MDA 91 in Noida. We specialize in SEO, Google Ads, UI/UX, and mobile app development.';
    }
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <!-- <link rel="stylesheet" href="../css/style.css" /> -->
     
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap"
      rel="stylesheet"
    />
<!-- strt old file css========= -->
 
      <link rel="canonical" href="<?php echo $link; ?>" />
      <meta name="description" content="<?php echo $metaDesc;?>">
      <meta name="keywords" content="<?php echo $metaKeyword;?>">
      <?php echo $metaSEO;?>
      <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />

      <!-- google fonts -->
      <!-- <link rel="preconnect" href="https://fonts.googleapis.com"> -->
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <!-- favicon-->
      <link rel="icon" href="<?php echo $site_url; ?>static/images/common/favicon.png" type="image/png" sizes="16*16">
      <link rel="apple-touch-icon" href="<?php echo $site_url; ?>static/images/common/favicon.png" type="image/png">
      <!-- stylesheet -->
      <!-- Bootstrap 4.6.2 -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
      <!-- slick Css -->
      <link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/slick.min.css">
      <!-- Custom Css -->
      <link rel="preload" href="<?php echo $site_url; ?>static/css/main.css?var=<?php echo time();?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
      <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
      <link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/home.css?var=<?php echo time();?>">
      <link rel="stylesheet" type="text/css" href="<?php echo $site_url; ?>static/css/new_style.css?var=<?php echo time();?>">
       
<!-- end old file css========= -->
 <link rel="stylesheet" href="<?php echo $site_url; ?>static/css/new_style.css?v=1.0.3">
<!--strt script old============= -->

<!-- Google tag (gtag.js) --> 
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SEJVJE09K3"></script> 
<script> 
    window.dataLayer = window.dataLayer || []; 
    function gtag(){dataLayer.push(arguments);} 
    gtag('js', new Date()); 
    gtag('config', 'G-SEJVJE09K3'); 
</script>

<!-- goggle recaptcha -->
<script src="https://www.google.com/recaptcha/api.js?render=6Lez3uojAAAAALFGaZh7jelZe8LyMiHH98kDDtj9"></script>
     <script>
        grecaptcha.ready(function() {
          grecaptcha.execute('6Lez3uojAAAAALFGaZh7jelZe8LyMiHH98kDDtj9', {action: 'submit'}).then(function(token) {
            // Add your logic to submit to your backend server here.
            //   var response =document.getElementsByClassName('Recaptcharesponse');
            //   response.value= token;
            document.querySelector('.recaptchaResponse').value = token;
            document.querySelector('.recaptchaResponses').value = token;
          });
        });
   
  </script>

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '905889644375106');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=905889644375106&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SEJVJE09K3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-SEJVJE09K3');
</script>

<!-- script old============= -->

  </head>
  <body>
    <div class="header">
      <nav class="container">
        <!-- Brand Logo -->
        <a class="logo" href="<?php echo $site_url; ?>index.php">
          <img src="<?php echo $site_url; ?>static/images/new-images/logo250.webp" width="100%" height="100%" alt="logo" >
    </a>

        <div class='nav-align'>
        <!-- Mobile Hamburger Trigger (No JavaScript Switch) -->
        <input type="checkbox" id="nav-toggle" class="nav-toggle-input" />
        <label for="nav-toggle" class="hamburger-menu">
          <span></span>
          <span></span>
          <span></span>
        </label>
        <!-- Navigation Links Links -->
        <ul class="nav-menu">
          <!-- 1st DROPDOWN (3 Links) -->
          <li class="nav-item has-dropdown">
            <a href="#" class="nav-link"
              >Services <span class="arrow">▼</span></a
            >
             <ul class="dropdown-menu">
              <li><a href="<?php echo $site_url; ?>web-development-company">UI UX Design</a></li>
              <li><a href="<?php echo $site_url; ?>software-development-company">Web & Software Development</a></li>
              <li><a href="<?php echo $site_url; ?>digital-marketing-services" class="nav-link"
              >Digital Marketing Services</a></li>
            </ul>
          </li>

          <!-- 2nd DROPDOWN (With Nested Multi-level Links) -->
          <li class="nav-item has-dropdown">
            <a href="<?php echo $site_url; ?>security_services.php" class="nav-link"
              >Security Services</a>
              <!-- Security Services <span class="arrow">▼</span></a> -->
            <!-- <ul class="dropdown-menu">
              Nested Sub-Dropdown 1
              <li class="has-sub-dropdown">
                <a href="#"
                  >Offensive Security <span class="r-arrow">▶</span></a
                >
                <ul class="sub-dropdown-menu">
                  <li>
                    <a href="#"
                      >Vulnerability Assessment & Penetration Testing (VAPT)</a
                    >
                  </li>
                  <li><a href="#">Network Security Testing</a></li>
                  <li>
                    <a href="#"
                      >Physical Access Controls & Security Testing (Physical
                      Penetration Testing)</a
                    >
                  </li>
                </ul>
              </li>

              Nested Sub-Dropdown 2
              <li class="has-sub-dropdown">
                <a href="#"
                  >Defensive Security <span class="r-arrow">▶</span></a
                >
                <ul class="sub-dropdown-menu">
                  <li><a href="#">Cloud Security Assessment</a></li>
                  <li><a href="#">Internet Technology Security Testing</a></li>
                  <li><a href="#">Process Security Testing</a></li>
                </ul>
              </li>

              Nested Sub-Dropdown 2
              <li class="has-sub-dropdown">
                <a href="#"
                  >Strategic Security <span class="r-arrow">▶</span></a
                >
                <ul class="sub-dropdown-menu">
                  <li><a href="#">Compliance Assessments</a></li>
                  <li><a href="#">Information Security Testing</a></li>
                </ul>
              </li>
            </ul> -->
          </li>

          <!-- Regular Links -->
          <li class="nav-item">
            <a href="<?php echo $site_url; ?>portfolio" class="nav-link">Work</a>
          </li>
          <li class="nav-item">
            <a href="<?php echo $site_url; ?>about" class="nav-link">About</a>
          </li>
         
          <li class="nav-item"><a href="<?php echo $site_url; ?>contact" class="nav-link">Contact</a></li>
        </ul>
        <a class="nav-cta" href="javascript:void(0);" onclick="openDmPopup(); return false;">Start a project →</a>
     </div>
      </nav>
    </div>


    <!----------------- POPUP MODAL ----------------------->
<div class="dm-popup-overlay" id="dmPopupModal" onclick="closeDmPopupOnOutside(event)">
  <div class="dm-popup-content" role="dialog" aria-modal="true" aria-labelledby="dmModalTitle">
    
    <!-- Close Button -->
    <button class="dm-popup-close" onclick="closeDmPopup()" aria-label="Close Popup">&times;</button>
    
    <!-- Header -->
    <div>
      <h2 class="pop-heading" id="dmModalTitle" style="margin-top:0px">Digital Marketing Services</h2>
      <p class="bento-desc">Fill out the form below to get a customized strategy for your business.</p>
    </div>

    <!-- Form -->
    <!-- <form class="dm-popup-form" action="#" method="POST" onsubmit="handleDmFormSubmit(event)"> -->
      <form
        class="dm-popup-form"
      action="<?php echo $site_url; ?>thankyou.php"
      method="POST"
      onsubmit="handleDmFormSubmit(event)">
      
      <!-- Row 1 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="text" name="first_name" placeholder="First Name*" required />
        </div>
        <div class="dm-field-group">
          <input type="text" name="last_name" placeholder="Last Name*" required />
        </div>
        <div class="dm-field-group">
          <input type="text" name="company" placeholder="Company*" required />
        </div>
      </div>

      <!-- Row 2 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="email" name="email" placeholder="Email*" required />
        </div>
        <div class="dm-field-group">
          <input type="url" name="website" placeholder="https://www.example.com*" required />
        </div>
        <div class="dm-field-group">
          <input type="tel" name="phone" placeholder="Phone*" required />
        </div>
      </div>

      <!-- Row 3 -->
      <div class="dm-form-row dm-col-2">
        <div class="dm-field-group">
          <select name="industry" required>
            <option value="" disabled selected>Industry*</option>
            <option value="technology">Technology & IT</option>
            <option value="ecommerce">E-commerce</option>
            <option value="healthcare">Healthcare</option>
            <option value="education">Education</option>
            <option value="manufacturing">Industrial & Manufacturing</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="dm-field-group">
          <select name="primary_service" required>
            <option value="" disabled selected>Primary Service of Interest:*</option>
            <option value="seo">Search Engine Optimization (SEO)</option>
            <option value="ppc">PPC & Paid Ads</option>
            <option value="social_media">Social Media Marketing</option>
            <option value="lead_generation">Lead Generation</option>
            <option value="Other">Other</option>
            <!-- <option value="content_marketing">Content Marketing</option> -->
          </select>
        </div>
      </div>

      <!-- Row 4 -->
      <div class="dm-form-row dm-col-2">
        <div class="dm-field-group">
          <label class="dm-label">Budget <span class="req">*</span></label>
          <select name="budget" required>
            <option value="" disabled selected>Select Budget</option>
            <option value="under_5k">Under $5k</option>
            <option value="5k_10k">$5k - $10k</option>
            <option value="10k_25k">$10k - $25k</option>
            <option value="25k_plus">$25k+</option>
          </select>
        </div>
        <div class="dm-field-group">
          <label class="dm-label">Timeline <span class="req">*</span></label>
           <input type="text" name="timeline" placeholder="Timeline" required />
          <!-- <select name="timeline" required>
            <option value="" disabled selected>ASAP</option>
            <option value="1_month">Within 1 Month</option>
            <option value="2_3_months">2-3 Months</option>
            <option value="flexible">Flexible</option>
          </select> -->
        </div>
      </div>

      <!-- Textarea Row -->
      <div class="dm-field-group full-width">
        <label class="dm-label">Project Information <span class="req">*</span></label>
        <textarea name="project_info" rows="4" placeholder="Fill in as much detail as you care to share: goals, motivation, inspiration, challenges." required></textarea>
      </div>

      <!-- Submit CTA -->
      <button type="submit" class="btn-primary">Submit Request</button>
    </form>

  </div>
</div>