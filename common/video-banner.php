<div class="front-contt">
    <div class="bg">
        <!-- <div class="gd-on-video"></div> -->
        <!-- <video  preload="none" playsinline autoplay muted loop  width="100%" height="100%">
            <source src="<?php echo $site_url; ?>videos/newbanner1.mp4" type="video/mp4"> -->
            <!-- <source src="<?php echo $site_url; ?>videos/webbanner.webm" type="video/webm">
            <source src="<?php echo $site_url; ?>videos/webbanner.ogv" type="video/ogg"> -->
        <!-- </video> -->
        <!-- <link rel="preload" as="image" href="<?php echo $site_url; ?>static/images/home/video-banner.webp">
        <img src="<?php echo $site_url; ?>static/images/home/video-banner.webp" loading="lazy" alt="Home Banner" width="100%" height="100%"> -->
        <div class="gd-on-video"></div>
        <video preload="none" playsinline autoplay muted loop poster="<?php echo $site_url; ?>images/banner.jpg">
            <source src="<?php echo $site_url; ?>videos/webbanner.mp4" type="video/mp4">
            <source src="<?php echo $site_url; ?>videos/webbanner.webm" type="video/webm">
            <source src="<?php echo $site_url; ?>videos/webbanner.webm" type="video/ogg">
        </video>
    </div>
    <div class="container front d-flex flex-column">
        <div class="col-lg-6 col-11 front-text px-0">
            <h1>GROW YOUR BUSINESS WITH US</h1>
            <h3>Accelerate your journey to a digital enterprise.</h3>
            <a href="<?php echo $site_url; ?>contact"><button class="btn bg3">Enquire now!</button></a>
        </div>
        
        <div class="container services-list">
            <ul>
                <li><a href="<?php echo $site_url; ?>contact">Digital Marketing</a></li>
                <li><a href="<?php echo $site_url; ?>contact">UI/UX Design</a></li>
                <li><a href="<?php echo $site_url; ?>contact">WEB Design</a></li>
            </ul>
        </div>
    </div>
</div>
