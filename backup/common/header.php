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
            $metaKeyword = "website designing company, website development company, digital marketing company, digital marketing agaency";
        }

        if($BlogData['seo_description']!=''){
            $metaDesc = $BlogData['seo_description'];
        }else{
            $metaDesc = "Mildain Digital Agency (MDA) is a leading website designing, website development, digital marketing agency in Noida, Delhi NCR.";
        }

        $metaSEO = $BlogData['seo'];
        
    }else{
        $metaDesc = "Mildain Digital Agency (MDA) is a leading website designing, website development, digital marketing agency in Noida, Delhi NCR.";
        $metaKeyword = "website designing company, website development company, digital marketing company, digital marketing agaency";
        $metaSEO = '';
    }

if(isset($_POST['link_phonne'])){
    $name = mysqli_real_escape_string($conn,encrypt_input($_POST['name']));
    $email = mysqli_real_escape_string($conn,encrypt_input($_POST['email']));
    $phone = mysqli_real_escape_string($conn,encrypt_input($_POST['phone']));
    $messagee = mysqli_real_escape_string($conn,encrypt_input($_POST['message']));

    $rq = str_replace('/','',$_SERVER['REQUEST_URI']);
    $url = $site_url.$rq;

    $sql = "INSERT INTO contact_us(name,phone,email,message,ip,track_url,city,state,country,created) VALUES ('{$name}','{$phone}','{$email}','{$messagee}','{$adresseip}','{$url}','{$geocity}','{$geostate}','{$geocountry}','{$date}')";
    $v_list_res= mysqli_query($conn, $sql);
    if($v_list_res !== false){

        $to   =  'info@mda91.com';
        $subject = 'ContactFormEnquiry';
        $message = '<p>Hi,</p>';
        $message.= '<p>You recieved a new contact Enquiry.</p>';
        $message.= '<p>Name= '.$name.' <br> Email= '.$email.' <br> Phone= '.$phone.' <br> Message= '.$messagee.' <br> User IP= '.$adresseip.' <br> Date= '.$date.' <br> URL= '.$url.' <br> City= '.$geocity.' <br> State= '.$geostate.' <br> Country= '.$geocountry.'</p>';

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";	
        $headers .= "From: MDA91 <".$sender_email."> \r\n";
       //$headers .= 'Cc: mildaindigitalagency@gmail.com' . "\r\n"; 
        $headers .= "Reply-To: ".$sender_email." \r\n";

        $subjectt = 'Thank You - MDA91';
        $message2 = '<p>Dear '.$name.',</p>';
        $message2.= '<p>Thank You for contacting us. Our executive will contact you soon! </p>';
        $message2.= '<p>&nbsp;&nbsp;&nbsp;</p><p>&nbsp;&nbsp;</p><p>This email was sent to you using <a href="https://mda91.com/">MDA91.com</a></p>';

        $response =  mail($to, $subject, $message, $headers);

        $response2 =  mail($email, $subjectt, $message2, $headers);

        if($response){
            $QryVisitor = mysqli_query($conn,"INSERT INTO visitor set ip='".$adresseip."',city='".$geocity."',region='".$geostate."',country='".$geocountry."',created='".$date."'");
            $_SESSION['message'] = '<div class="alert alert-success" role="alert"><strong>Success </strong>Form submitted successfully. We will contact you soon!</div>';
        }
    }else{
        $_SESSION['message'] = '<div class="alert alert-danger" role="alert">Something went wrong. Try again!</div>'; 
    }
    //header('location: ');
    echo '<script>window.location.href = "";</script>';
}

?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width">
      <meta name="theme-color" content="#0B2D5D" />
      <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
      <title>Mildain Digital Agency</title>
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
      <!-- <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
        <style>
                    .anim{
                        animation: bounce 3s infinite;
                    }
                    @keyframes bounce {
            0% {transform: translateY(0px);}
            50% {transform: translateY( 15px);}    
            100% {transform: translateY( 0px);}   
        }
        </style> -->
<!-- goggle recaptcha -->
<script src="https://www.google.com/recaptcha/api.js?render=6Lez3uojAAAAALFGaZh7jelZe8LyMiHH98kDDtj9"></script>
     <script>
        grecaptcha.ready(function() {
          grecaptcha.execute('6Lez3uojAAAAALFGaZh7jelZe8LyMiHH98kDDtj9', {action: 'submit'}).then(function(token) {
            // Add your logic to submit to your backend server here.
            //   var response =document.getElementsByClassName('Recaptcharesponse');
            //   response.value= token;
            document.querySelector('.recaptchaResponse').value = token;
          });
        });
   
  </script>
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-L6W0PV11HW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-L6W0PV11HW');
</script>

  </head>

  <body>
      <!-- navbar code start -->
      <nav class="navbar w-100 p-0 fixed-top navbar-dark" style="display: inline-block;">
          <div class="topnav px-md-5 px-2 py-1">
              <a href="mailto:info@mda91.com"><img src="<?php echo $site_url; ?>static/images/common/mail.webp" width="30" height="20" alt="mail">
                  info@mda91.com</a>
              <span style="opacity: 0;">cal</span>
              <a href="tel:+918447121833"><img src="<?php echo $site_url; ?>static/images/common/flag1.webp" width="30" height="19" alt="flag"> 1800 274 1700</a>
          </div>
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
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>ECommerce
                                                  Solutions</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Corporate
                                                  Website</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>software-development-company"><span>Software
                                                  Development</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>web-development-company"><span>Logo (Brand
                                                  Design)</span></a>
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
                              <a class="dropdown-toggle nav-link text-white" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);">Digital Marketing</a>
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
                                          <a href="<?php echo $site_url; ?>digital-marketing" class="p-0 m-0 text-primary" style="font-weight:bold">Digital
                                              Marketing</a>
                                          <div class="dropdown-divider p-0 m-0"></div>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>seo-services"><span>Search
                                                  Engine Optimization</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>smo-services"><span>Social Media
                                                  Marketing</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>digital-marketing"><span>Pay Per
                                                  Click</span></a>
                                          <a class="dropdown-item px-0" href="<?php echo $site_url; ?>digital-marketing"><span>Brochure
                                                  Design</span></a>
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
                          <a class="nav-link text-white" href="<?php echo $site_url; ?>contact">CONTACT</a>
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