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
  <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width">
      <meta name="theme-color" content="#0B2D5D" />
      <meta name="google-site-verification" content="H_Zs1BQ2w7DZ8QI6W6t-YtXz1nYEsxMjrNPNIVoF22Y" />
      <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
      <title><?php echo $title; ?></title>
      <!-- <link rel="manifest" href="manifest.json"> -->
      <meta property="og:locale" content="en_US" />
      <meta property="og:type" content="website" />
      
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
        <style>
            .anim{
                animation: bounce 3s infinite;
            }
            @keyframes bounce {
                0% {transform: translateY(0px);}
                50% {transform: translateY( 15px);}    
                100% {transform: translateY( 0px);}   
            }
        </style>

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

  </head>

  <body>
      <!-- navbar code start -->
      <nav class="navbar w-100 p-0 fixed-top navbar-dark" style="display: inline-block;">         
          <div class="secondnav navbar navbar-expand-lg px-sm-5 py-0">
              <a class="navbar-brand" href="<?php echo $site_url; ?>"><img src="<?php echo $site_url; ?>static/images/common/logo250.webp" class="pt-2 img-fluid" width="170" height="65" alt="logo"></a>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
              </button>

              <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                  <ul class="navbar-nav ml-auto">
                      <li class="nav-item">
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>">HOME</a>
                      </li>
                      <li class="nav-item">
                          <div class="dropdown">
                              <a class="dropdown-toggle nav-link text-white" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);">
                                  SERVICES
                              </a>
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" aria-hidden="true" aria-expanded="false">
                                  <!-- <h4 class="pt-4 pl-4 text-info">CYBER SECURITY</h4> -->
                                  <div class="row p-4">
                                      <div class="col-lg-6 mb-4">
                                          <a href="<?php echo $site_url; ?>web-development-company" class="p-0 m-0 text-primary" style="font-weight:bold">Design &
                                              Development</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Responsive
                                                  Website</span></a>
                                          <!-- <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>ECommerce
                                                  Solutions</span></a> -->
                                          <!-- <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Corporate
                                                  Website</span></a> -->
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>software-development-company"><span>Software
                                                  Development</span></a>
                                          <!-- <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Logo (Brand
                                                  Design)</span></a> -->
                                      </div>
                                      <!-- <div class="col-lg-4 mb-4">
                                          <a href="<?php echo $site_url; ?>digital-marketing-company" class="p-0 m-0 text-primary" style="font-weight:bold">Digital
                                              Marketing</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>seo-services"><span>Search
                                                  Engine Optimization</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>smo-services"><span>Social Media
                                                  Marketing</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>digital-marketing-company"><span>Pay Per
                                                  Click</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>digital-marketing-company"><span>Brochure
                                                  Design</span></a>
                                      </div> -->
                                      <div class="col-lg-6 mb-4">
                                          <a href="<?php echo $site_url; ?>cybersecurity-compliance" class="p-0 m-0 text-primary" style="font-weight:bold">Cyber Security</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Cyber Security Compliance</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>ISO 27001 Compliance</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Data Security Services</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Cyber Forensic Services</span></a>
                                      </div>
                                      
                                  </div>
                              </div>
                          </div>
                      </li>
                      <li class="nav-item">
                          <div class="dropdown">
                              <a class="dropdown-toggle nav-link text-white text-uppercase" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);">Digital Marketing</a>
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" aria-hidden="true" aria-expanded="false">
                                  <!-- <h4 class="pt-4 pl-4 text-info">CYBER SECURITY</h4> -->
                                  <div class="row p-4">
                                      <!-- <div class="col-lg-4 mb-4">
                                          <a href="<?php echo $site_url; ?>web-development-company" class="p-0 m-0 text-primary" style="font-weight:bold">Design &
                                              Development</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Responsive
                                                  Website</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>ECommerce
                                                  Solutions</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Corporate
                                                  Website</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Mobile App
                                                  Development</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Logo (Brand
                                                  Design)</span></a>
                                      </div> -->
                                      <div class="col-lg-12 mb-4">
                                          <a href="<?php echo $site_url; ?>digital-marketing-services" class="p-0 m-0 text-primary" style="font-weight:bold">Digital
                                              Marketing</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>seo-services"><span>Search
                                                  Engine Optimization</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>smo-services"><span>Social Media
                                                  Marketing</span></a>
                                           <a class="dropdown-item px-0" href="<?php echo $site_url; ?>real-estate-lead-generation-services"><span>Lead Generation for Real Estate</span></a>
                                          <!-- <a class="dropdown-item px-0" href="<?php echo $site_url; ?>digital-marketing"><span>Brochure
                                                  Design</span></a> -->
                                      </div>
                                      <!-- <div class="col-lg-4 mb-4">
                                          <a href="<?php echo $site_url; ?>cybersecurity-compliance" class="p-0 m-0 text-primary" style="font-weight:bold">Cyber Security</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Cyber Security Compliance</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>ISO 27001 Compliance</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Data Security Services</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>cybersecurity-compliance"><span>Cyber Forensic Services</span></a>
                                      </div> -->
                                  </div>
                              </div>
                          </div>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>portfolio">PORTFOLIO</a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>packages">PACKAGES</a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>about">ABOUT</a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>contact">CONTACT-US</a>
                      </li>
                      <!-- <li class="nav-item">
                    <div class="dropdown">
                        <a class="dropdown-toggle nav-link text-white" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);">
                            DIGITAL MARKETING
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                            <h4 class="pt-4 pl-4 text-info">DIGITAL MARKETING</h4>
                            <div class="row p-4">
                                <div class="col-lg-4">
                                    <a href="../seo-services" class="p-0 m-0 text-primary" style="font-weight:bold">SEO</a>
                                    <div class="dropdown-divider p-0 m-0"></div>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>SEO Audit</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>Global and Multilanguage SEO</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>Local SEO</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>E-Commerce SEO</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>Google Penalty Recovery</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>App Store Optimization</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>Voice Search SEO</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>SEO for Small Business</span></a>
                                    <a class="dropdown-item px-0" href="../seo-services"><span>Map Marketing</span></a>
                                </div>
                                <div class="col-lg-4">
                                    <a href="../sem-services" class="p-0 m-0 text-primary" style="font-weight:bold">SEM</a>
                                    <div class="dropdown-divider p-0 m-0"></div>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Google Ads</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Bing Ads</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Social Media Ads</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>YouTube advertising</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Mobile app advertising</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>PPC and bid management</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Display ad marketing</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Remarketing</span></a>
                                    <a class="dropdown-item px-0" href="../sem-services"><span>Digital Branding</span></a>
                                </div>
                                <div class="col-lg-4">
                                    <a href="../smo-services" class="p-0 m-0 text-primary" style="font-weight:bold">SMO</a>
                                    <div class="dropdown-divider p-0 m-0"></div>
                                    <a class="dropdown-item px-0" href="../smo-services"><span>Facebook</span></a>
                                    <a class="dropdown-item px-0" href="../smo-services"><span>Twitter</span></a>
                                    <a class="dropdown-item px-0" href="../smo-services"><span>LinkedIn</span></a>
                                    <a class="dropdown-item px-0" href="../smo-services"><span>YouTube</span></a>
                                    <a class="dropdown-item px-0" href="../smo-services"><span>Pinterest</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li> -->
                  </ul>
              </div>
          </div>
      </nav>
      <!-- navbar code end -->
      <!--    svg for better blurr start-->
      <svg style="display:none" width="0px" height="0px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
          <filter id="better-blur" x="0" y="0" width="1" height="1">
              <feGaussianBlur stdDeviation="5" result="blurred" />
              <feMorphology in="blurred" operator="dilate" radius="5" result="expanded" />
              <feMerge>
                  <feMergeNode in="expanded" />
                  <feMergeNode in="blurred" />
              </feMerge>
          </filter>
      </svg>
      <!--    svg for better blurr end-->
      <?php 
   
?>