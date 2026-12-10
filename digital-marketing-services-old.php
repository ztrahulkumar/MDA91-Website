<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<style>
  /* ============================================================
   WHY CHOOSE MILDAIN - SINGLE CARD CAROUSEL COMPLETE CSS
   ============================================================ */
.why-choose-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  position: relative;
}

/* ------------------------------------------------------------
   LEFT BOX: Background Image + Rounded Curves
   ------------------------------------------------------------ */
.why-choose-left {
  flex: 1.1;
  background: linear-gradient(135deg, #ff5791f5 0%, #7c60f4cc 100%), url("static/images/new-images/white-lable.webp") center / cover no-repeat !important;
  padding: 60px 45px;
  border-radius: 24px 80px 24px 24px;
  color: #ffffff;
  z-index: 1; /* Left box ko upar rakha hai taaki overlap clean dikhe */
  border: 1px solid rgba(184, 77, 255, 0.2);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
}

.why-choose-left h2 {
  font-size: 32px;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 20px;
  line-height: 1.3;
}

.why-choose-left p {
  font-size: 16px;
  line-height: 1.7;
  color: rgba(255, 255, 255, 0.85);
  margin: 0;
}

/* ------------------------------------------------------------
   RIGHT BOX: Single Card Wrapper & Track
   ------------------------------------------------------------ */
.why-choose-right-wrapper {
  flex: 1;
  position: relative;
  margin-left: -50px; /* Overlap effect */
  z-index: 2;
  max-width: 460px;
  overflow: hidden !important; /* White side parts ko hide karne ke liye */
  border-radius: 0 24px 24px 0;
}

.why-choose-right {
  display: flex !important;
  gap: 0px; /* Gap hatane se cards ekdam exact fit honge bina white cut ke */
  overflow-x: hidden !important;
  padding: 20px 0 60px 0;
  scroll-behavior: smooth;
  width: 100%;
}

/* Individual Card Styling (100% width of wrapper) */
.carousel-card {
  min-width: 100% !important;
  max-width: 100% !important;
  background: #ffffff;
  padding: 40px 35px;
  border-radius: 24px 24px 80px 24px;
  flex-shrink: 0;
  transition: transform 0.3s ease;
  box-sizing: border-box;
}

.card-num {
  font-size: 48px;
  font-weight: 800;
  background: linear-gradient(135deg, #b84dff 0%, #6f00ff 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: block;
  margin-bottom: 12px;
  line-height: 1;
}

.carousel-card h3 {
  font-size: 22px;
  font-weight: 700;
  color: #010b14;
  margin-bottom: 14px;
  line-height: 1.3;
}

.carousel-card p {
  font-size: 15px;
  color: #4a5568;
  line-height: 1.6;
  margin: 0;
}

/* ------------------------------------------------------------
   CLICKABLE NAVIGATION ARROWS
   ------------------------------------------------------------ */
.carousel-nav-btns {
  display: flex;
  gap: 12px;
  position: absolute;
  bottom: 5px;
  left: 20px;
  z-index: 10;
}

.carousel-btn {
  width: 44px;
  height: 44px;
  background: #010b14;
  color: #ffffff;
  border: 2px solid #b84dff;
  border-radius: 50%;
  font-size: 24px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.carousel-btn:hover {
  background: #b84dff;
  color: #ffffff;
  transform: scale(1.1);
}

/* blogs */
.must-reads-track {
    display: flex;
    padding: 80px 0px 0px 0px;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
.must-reads-card {
    flex: 0 0 calc(33.333%);
    position: relative;
    overflow: hidden;
    padding: 30px 40px;
    display: flex;
    flex-direction: column;
    align-items: start;
    justify-content: center;
    transition: 0.5s ease;
    width: 100%;
    height: clamp(260px, 32vw, 460px);
    object-fit: cover;
}
.must-reads-card::before{
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.2);
    transition: 0.5s ease;
    z-index: 1;
}
.card-bg-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.6s ease;
    z-index: 0;
}
.must-reads-card > *:not(.card-bg-img) {
    position: relative;
    z-index: 2;
}
.must-reads-cert{
    font-size: 18px;
    letter-spacing: 0.5px;
    font-weight: 700;
    color: #ffffff;
    word-spacing: 1.3px;
    margin: 0px 0px 20px;
}
.must-reads-card > *:not(.card-bg-img) {
    position: relative;
    z-index: 2;
}
.line, .card-blue-divider {
    height: 4px;
    background: var(--blue-txt-color);
    width: 25%;
}
.must-reads-card > *:not(.card-bg-img) {
    position: relative;
    z-index: 2;
}
.must-reads-p, .must-reads-card ul li {
    color: rgba(200, 230, 255, 0.75);
    max-width: 580px;
    font-weight: 200;
    margin: 20px 0px;
}
.must-reads-card > *:not(.card-bg-img) {
    position: relative;
    z-index: 2;
}
.must-reads-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--blue-txt-color) !important;
    background: var(--light-grn);
    color: var(--blue-txt-color);
    font-family: var(--font-body);
    font-weight: 600;
    font-size: 15px;
    padding: 14px 28px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
}
.reveal.visible {
    opacity: 1;
    transform: none;
}
.aw-nav {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 24px;
}
.aw-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #f0f6ff;
    border: 1px solid rgba(0, 136, 255, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.2s;
    font-size: 20px;
    color: var(--blue-txt-color);
}
.must-reads-card:hover::before{
    background: linear-gradient(180deg, #00f7ff8c, #00f5ff);
}

.must-reads-card::before{
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.2);
    transition: 0.5s ease;
    z-index: 1;
}
.must-reads-card:hover .card-bg-img{
    transform: scale(1.1);
}
/* ------------------------------------------------------------
   RESPONSIVE DESIGN (TABLET & MOBILE)
   ------------------------------------------------------------ */
@media (max-width: 991px) {
  .why-choose-container {
    flex-direction: column;
    align-items: stretch;
  }
  
  .why-choose-left {
    width: 100%;
    border-radius: 20px;
    padding: 40px 25px;
  }

  .why-choose-left h2 {
    font-size: 26px;
  }

  .why-choose-right-wrapper {
    width: 100%;
    max-width: 100%;
    margin-left: 0;
    margin-top: -25px;
  }

  .carousel-card {
    padding: 30px 24px;
    border-radius: 20px 20px 60px 20px;
  }
  
  .card-num {
    font-size: 40px;
  }
  
  .carousel-nav-btns {
    bottom: 5px;
    left: 10px;
  }

}
@media (max-width: 767px) {
    .must-reads-card {
       height: auto;
        padding: 15px;
        /* flex: 0 0 calc(50% - 12px); */
        flex: 0 0 calc(100%)
    }
        .must-reads-track {
        padding: 10px 0px 0px 0px;
    }
}
</style>
 <main>
     <!-- SEO Optimized & Semantic Banner Section -->
 <!-- HERO -->
      <section class="digi-banner-vid">
        <div class="vid-height hero container">
          <video
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            class="digi-hero-video-bg"
          >
          <source src="<?php echo $site_url; ?>static/video/mda91-video.mp4" type="video/mp4" />
            <!-- <source src="../video/webbanner.mp4" type="video/mp4" /> -->
            <!-- Fallback content if browser doesn't support video -->
            Your browser does not support the video tag.
          </video>
          <div class="digi-hero-grid container">            
              <h1 class="text-focus">Building and Empowering Brands Digitally</h1>
              <p class="text-focus">
                Gain Digital Experiences Powered By AI for Your Complete Growth</p>  
                <div class="scroll-arrow">↓</div>            
            </div>
            </div>
              
        </div>
      </section>

<!-- clients -->
  <?php  include_once __DIR__. '/./common/clients.php'; ?>
<!--end clients -->
  
<!-- SERVICES -->
<section class="sec-pt container" id="services">
        <div class="section-head reveal in">
          <div>
          <div class="eyebrow">What we do</div>          
       
          <h2>Explore our Digital Marketing Services.</h2></div>
          <p>
            No hand-offs between an "SEO person," an "ads person" and a "social person." One accountable pod runs your entire funnel.</p>
        </div>
        <!-- Main Carousel Wrapper Container -->
       <div class="bento-carousel-container">
  
      <!-- Left & Right Control Arrows -->
     <button class="carousel-arrow left-arrow" onclick="scrollBentoCarousel(-1)">&#10229;</button>
     <button class="carousel-arrow right-arrow" onclick="scrollBentoCarousel(1)">&#10230;</button>

    <!-- Dynamic Scroll Track -->
    <div class="bento-carousel-track" id="bentoTrack">
    
    

    <!-- CARD 01: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
      <div class="bento-bg-wrapper">              
               <img src="<?php echo $site_url; ?>static/images/new-images/ai-powered-marketing.webp" width="100%" height="100%" alt="AI-Powered Marketing"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-2">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Megaphone Body -->
  <path d="M3 11V15H6L11 19V5L6 9H3Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M11 15L13 20" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <!-- AI Sound Waves / Sparks -->
  <path d="M15 9C16.5 10.5 16.5 13.5 15 15" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <path d="M19 4L19.8 5.8L21.6 6.6L19.8 7.4L19 9.2L18.2 7.4L16.4 6.6L18.2 5.8L19 4Z" fill="#ffffff"/>
 </svg>
            </div>
            <a href="<?php echo $site_url; ?>#">
            <span class="bento-tag">01 / AI-Powered Marketing</span>
            <h3>Make marketing smarter, faster, and more scalable <span>→</span></h3>
            <!-- <p class="bento-desc">We assess the infrastructure you run on — cloud, internet-facing systems, and information assets — for weaknesses before they're exploited.</p> -->
            <ul class="bento-list">
              <li>AI-powered audience & market research</li>
              <li>AI-assisted campaign optimization</li>
              <li>Marketing automation & workflow</li>
              <li>AI-driven reporting & insights</li>
            </ul>
 </a>
     </div>

    <!-- CARD 02: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
               <img src="<?php echo $site_url; ?>static/images/new-images/ai-search-optimization.webp" width="100%" height="100%" alt="AI Search Optimization"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-3">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Outer Search Target Arc -->
  <path d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <path d="M21 21L18 18" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <!-- Center AI Star -->
  <path d="M12 7L13.2 10.8L17 12L13.2 13.2L12 17L10.8 13.2L7 12L10.8 10.8L12 7Z" fill="#ffffff"/>
 </svg>
            </div>
            <a href="<?php echo $site_url; ?>#">
            <span class="bento-tag">02 / AI Search Optimization</span>
            <h3>Get discovered where AI finds answers <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>Google AI Overviews, ChatGPT, Gemini & Perplexity</li>
              <li>AI Search Optimization (AEO & GEO)</li>
              <li>Content structured for AI discovery & citations</li>
              <li>Entity, schema & topical authority optimization</li>
            </ul>
 </a>
    </div>
   <!-- CARD 03: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
       <div class="bento-bg-wrapper">             
               <img src="<?php echo $site_url; ?>static/images/new-images/seo.webp" width="100%" height="100%" alt="seo"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg xmlns="http://www.w3.org/2000/svg"
     width="48"
     height="48"
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="2"
     stroke-linecap="round"
     stroke-linejoin="round">
     
    <circle cx="10" cy="10" r="6"></circle>
    <path d="M8 11l2-2 2 2 2-3"></path>
    <path d="M15 15l6 6"></path>

   </svg>
            </div>
            <a href="<?php echo $site_url; ?>seo-services">
            <span class="bento-tag">03 / SEO Services</span>
            <h3>Rank where search happens now <span>→</span></h3>
            <!-- <p class="bento-desc">We act as an adversary would — probing networks, applications, and physical sites to prove exactly how far an attacker could get.</p> -->
            <ul class="bento-list">
              <li>Technical SEO & Core Web Vitals</li>
              <li>Generative Engine Optimization (AI Overviews, ChatGPT)</li>
              <li>Intent-driven content, not keyword stuffing</li>
              <li>Local SEO & Business Profile</li>
            </ul>
            </a>
    </div>
     <!-- CARD 04: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
              <img src="<?php echo $site_url; ?>static/images/new-images/performance-marketing.webp" width="100%" height="100%" alt="Performance Marketing"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Funnel Top & Body -->
  <path d="M3 4H21L14 12V18L10 20V12L3 4Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <!-- High Performance Indicator Arrow -->
  <path d="M18 14L20 12L22 14" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M20 12V19" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
 </svg>
            </div>
             <a href="#">
            <span class="bento-tag">04 / Performance Marketing</span>
            <h3>Turn ad spend into qualified growth <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>Google, Meta & LinkedIn Ads</li>
              <li>PPC & remarketing</li>
              <li>AI-assisted bidding & creative testing</li>
              <li>Landing pages, tracking & attribution</li>
            </ul>
 </a>
    </div>
    <!-- ======================== -->
     <!-- CARD 05: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
              <img src="<?php echo $site_url; ?>static/images/new-images/lead.webp" width="100%" height="100%" alt="Lead Generation"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M12 2c4 2 6 6 6 10l-4 4H10l-4-4c0-4 2-8 6-10z"/>
  <circle cx="12" cy="8" r="1.5"/>
  <path d="M10 16l-2 4"/>
  <path d="M14 16l2 4"/>
  </svg>
            </div>
             <a href="#">
            <span class="bento-tag">05 / Lead Generation</span>
            <h3>Turn the right audience into real opportunities <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>B2B Lead Generation</li>
              <li>LinkedIn & Account-Based Marketing</li>
              <li>Prospect research & data enrichment</li>
              <li>Lead nurturing & qualification</li>
            </ul>
 </a>
    </div>
    <!-- ========================= -->
     <!-- CARD 06: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
              <img src="<?php echo $site_url; ?>static/images/new-images/social-media.webp" width="100%" height="100%" alt="Social Media & Content"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="18" cy="5" r="3" stroke="#ffffff" stroke-width="2"/>
  <circle cx="6" cy="12" r="3" stroke="#ffffff" stroke-width="2"/>
  <circle cx="18" cy="19" r="3" stroke="#ffffff" stroke-width="2"/>
  <path d="M8.59 13.51L15.42 17.49" stroke="#ffffff" stroke-width="2"/>
  <path d="M15.41 6.51L8.59 10.49" stroke="#ffffff" stroke-width="2"/>
 </svg>
            </div>
             <a href="#">
            <span class="bento-tag">06 / Social Media & Content</span>
            <h3>Build attention that moves your brand forward <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>Social media strategy & management</li>
              <li>Platform-native content</li>
              <li>LinkedIn, Instagram, Facebook & YouTube</li>
              <li>Content creation & community management</li>
            </ul>
 </a>
    </div>
    <!-- ============= -->
      <!-- CARD 07: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
              <img src="<?php echo $site_url; ?>static/images/new-images/influencer-marketing.webp" width="100%" height="100%" alt="Influencer Marketing"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Megaphone Body -->
  <path d="M3 11V15H6L11 19V5L6 9H3Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M11 15L13 19" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <!-- User / Influencer Head & Body Silhouette -->
  <path d="M17 11C18.1046 11 19 10.1046 19 9C19 7.89543 18.1046 7 17 7C15.8954 7 15 7.89543 15 9C15 10.1046 15.8954 11 17 11Z" fill="#ffffff"/>
  <path d="M14 17C14 15.3431 15.3431 14 17 14C18.6569 14 20 15.3431 20 17V18H14V17Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
 </svg>
            </div>
             <a href="#">
            <span class="bento-tag">07 / Influencer Marketing</span>
            <h3>Work with creators your customers already trust <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>Influencer strategy and campaign management</li>
              <li>Creator sourcing and vetting</li>
              <li>Partnerships, briefs and launch management</li>
              <li>Reach, lead and sales tracking</li>
            </ul>
 </a>
    </div>

    <!-- ================ -->
     <!-- CARD 08: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">              
              <img src="<?php echo $site_url; ?>static/images/new-images/programmatic-advertising.webp" width="100%" height="100%" alt="Programmatic Advertising"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Exchange / Sync Arrows -->
  <path d="M4 14H20L16 10" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M20 10H4L8 14" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <!-- Data Bars / Signals -->
  <path d="M7 6H17" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
  <path d="M9 18H15" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
 </svg>
            </div>
             <a href="#">
            <span class="bento-tag">08 / Programmatic Advertising</span>
            <h3>Put your ads in front of the right people, at the right second <span>→</span></h3>
            <!-- <p class="bento-desc">We test whether the policies, controls, and procedures for your security program really stand the test of your claimed standards. </p> -->
            <ul class="bento-list">
              <li>Automated media buying through DSPs</li>
              <li>Audience segments built on real data</li>
              <li>Display, video, CTV and mobile in one plan</li>
              <li>Real-time optimization and reporting</li>
            </ul>
 </a>
    </div>
    <!-- Future me 4th, 5th, 6th jitne chahe cards bina kisi jhanjhat ke yahan niche add karte jao -->

   </div>
   </div>
</section>
<!-- White Label Agency Backdrop Banner Card -->
<section class="pad-o sec-pt container">
            <div class="banner-card">
                <img src="static/images/new-images/white-lable.webp" alt="White Label Agency Team">
                <div class="banner-card-container">
                    <div class="banner-card-contant">
                        <span>Agency Partnership Program</span>
                        <h3>White Label Digital Growth Solutions</h3>
                        <p>Expand your agency's capabilities with our invisible backend execution. We deliver enterprise SEO, AEO, and performance ads under your brand banner.</p>
                        <button onclick="openModal('whitelabelModal')" class="nav-cta">
                            Apply For Agency Partnership
                        </button>
                    </div>
                </div>
            </div>
  </section>
<!-- selected WORK -->
<section class="portfolio-section" id="portfolio">
  <div class="portfolio-heading">
    <span>Creative Work • Digital Experiences</span>
    <h2>Selected Works &amp; Projects</h2>
    <p>Creative design, smart development and digital marketing that make brands stand out.</p>
  </div>

  <div class="portfolio-grid">

    <a class="portfolio-item" href="#portfolio" aria-label="Brand Identity">
      <img src="static/images/new-images/spectra.webp" alt="spectra" loading="lazy">
      <!-- <h3><small>01 / Branding</small>Brand Identity</h3> -->
      <h3>SPECTRA INKS</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Website Design">
     <img src="static/images/new-images/nhdc.webp" alt="nhdc" loading="lazy">
     <h3>NHDC</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Social Media Creatives">
       <img src="static/images/new-images/aticue.webp" alt="aticue" loading="lazy">
       <h3>ATICUE</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="UI UX Design">
       <img src="static/images/new-images/blessed-stems.webp" alt="blessed-stems" loading="lazy">
       <h3>BLESSED</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Video Editing">
      <img src="static/images/new-images/cdm.webp" alt="cdm" loading="lazy">
      <h3>CDM</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Digital Marketing">
       <img src="static/images/new-images/purland-house.webp" alt="purland-house" loading="lazy">
       <h3>PURLAND HOUSE</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Landing Pages">
       <img src="static/images/new-images/boondein.webp" alt="boondein" loading="lazy">
       <h3>BOONDEIN</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Logo Design">
       <img src="static/images/new-images/meiden.webp" alt="meiden" loading="lazy">
       <h3>MEIDEN</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Advertising Creatives">
      <img src="static/images/new-images/invest-mango.webp" alt="invest-mango" loading="lazy">
       <h3>INVEST MANGO</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Frontend Development">
       <img src="static/images/new-images/aqua.webp" alt="aqua" loading="lazy">
        <h3>AQUA</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Marketing Campaigns">
       <img src="static/images/new-images/farida-gupta.webp" alt="farida-gupta" loading="lazy">
        <h3>FARIDA GUPTA</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Motion Graphics">
       <img src="static/images/new-images/rubber.webp" alt="rubber" loading="lazy">
       <h3>RUBBER</h3>
    </a>

  </div>
</section>
  <!-- tools section -->
<section class="stats-section">
    <div class="stats-heading">
      <span class="tool-top-text">Our Tech Stack</span>
            <h2>
              Powered By Best-In-Class <br>
              <span>AI & Analytics Tools</span>
            </h2>
          </div>
          <!-- 1============ -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Visual Tool Stack Grid Showcase -->
            <div class="tool-grid">                
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Search Magnifying Glass -->
  <circle cx="10" cy="10" r="7" stroke="#b84dff" stroke-width="2"/>
  <path d="M15 15L20 20" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  
  <!-- AI Sparkle / Neural Core inside Search -->
  <path d="M10 6.5L10.7 8.3L12.5 9L10.7 9.7L10 11.5L9.3 9.7L7.5 9L9.3 8.3L10 6.5Z" fill="#b84dff"/>
  </svg>
                    <span class="tool-head">SEO & AEO/GEO</span>
                    <span class="tool-sub">Semrush · Ahrefs · Screaming Frog · Google Search Console · Surfer SEO</span>
                </div>
           
        <!-- 2============ -->
         <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Mouse Cursor / Pointer -->
  <path d="M5.5 3.5V18.5L9.5 14.5H16.5L5.5 3.5Z" stroke="#b84dff" stroke-width="2" stroke-linejoin="round"/>
  
  <!-- Click Waves / Target Reach -->
  <path d="M14 6.5C16.5 7.5 18 10 18 13C18 16 16.5 18.5 14 19.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M17.5 4.5C20.5 6.5 22 10 22 13.5C22 17 20.5 20.5 17.5 22.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  </svg>
                    <span class="tool-head">PPC & Paid Advertising</span>
                    <span class="tool-sub">Google Ads · Meta Ads Manager · LinkedIn Campaign Manager · Microsoft Ads</span>
                </div>
         <!-- 3============ -->
        <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Social Network Nodes -->
  <circle cx="18" cy="5" r="3" stroke="#b84dff" stroke-width="2"/>
  <circle cx="6" cy="12" r="3" stroke="#b84dff" stroke-width="2"/>
  <circle cx="18" cy="19" r="3" stroke="#b84dff" stroke-width="2"/>
  
  <!-- Connecting Links -->
  <path d="M8.59 13.51L15.42 17.49" stroke="#b84dff" stroke-width="2"/>
  <path d="M15.41 6.51L8.59 10.49" stroke="#b84dff" stroke-width="2"/>
  </svg>
                    <span class="tool-head">Social Media Marketing</span>
                    <span class="tool-sub">Meta Business Suite · LinkedIn · Instagram · Hootsuite · Sprout Social · Canva</span>
                </div>
         <!-- 4=========== -->
         <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Document / Content Outline -->
  <rect x="4" y="3" width="16" height="18" rx="2" stroke="#b84dff" stroke-width="2"/>
  
  <!-- Content Lines -->
  <path d="M8 8H16" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M8 12H12" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  
  <!-- AI Sparkle / Magic Content Core -->
  <path d="M15 15L15.6 16.4L17 17L15.6 17.6L15 19L14.4 17.6L13 17L14.4 16.4L15 15Z" fill="#b84dff"/>
  </svg>
                    <span class="tool-head">Content & AI Marketing</span>
                    <span class="tool-sub">ChatGPT · Claude · Google Gemini · Canva · Google Trends · Surfer SEO</span>
                </div>
         <!-- 5============ -->
        <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Mail Envelope Body -->
  <rect x="3" y="5" width="18" height="14" rx="2" stroke="#b84dff" stroke-width="2"/>
  <path d="M3 7L12 13L21 7" stroke="#b84dff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  
  <!-- Automation / Flow Arrow Accent -->
  <path d="M10 16L14 12L10 8" stroke="#b84dff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
                    <span class="tool-head">Email Marketing & Automation</span>
                    <span class="tool-sub">HubSpot · Mailchimp · Klaviyo · ActiveCampaign · Brevo</span>
                </div>
         <!-- 6============ -->
         <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Analytics Chart Bars -->
  <path d="M4 19H20" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M7 16V11" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M12 16V7" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M17 16V13" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  
  <!-- Growth Trend Arrow -->
  <path d="M5 9L9.5 5.5L13.5 9.5L19 4" stroke="#b84dff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M15 4H19V8" stroke="#b84dff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
                    <span class="tool-head">CRO & Marketing Analytics</span>
                    <span class="tool-sub">Google Analytics 4 · Google Tag Manager · Microsoft Clarity · Hotjar · Looker Studio</span>
                </div>
         <!-- 7============ -->
        <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Funnel Outline -->
  <path d="M3 4H21L15 12V18L9 21V12L3 4Z" stroke="#b84dff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  
  <!-- Target Center Dot inside Funnel -->
  <circle cx="12" cy="11" r="2" fill="#b84dff"/>
  </svg>
                    <span class="tool-head">Lead Generation & ABM</span>
                    <span class="tool-sub">LinkedIn Sales Navigator · Apollo · Clay · ZoomInfo · HubSpot</span>
                </div>
         <!-- 8============ -->
          <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Automation Gear / Hub -->
  <circle cx="12" cy="12" r="3" stroke="#b84dff" stroke-width="2"/>
  <path d="M12 2V5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M12 19V22" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M2 12H5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M19 12H22" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  
  <!-- Workflow Loop / Connected Nodes -->
  <path d="M5.5 5.5L7.5 7.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M16.5 16.5L18.5 18.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M18.5 5.5L16.5 7.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  <path d="M7.5 16.5L5.5 18.5" stroke="#b84dff" stroke-width="2" stroke-linecap="round"/>
  </svg>
                    <span class="tool-head">Marketing Automation</span>
                    <span class="tool-sub">Zapier · Make · n8n · HubSpot · AI-powered workflows</span>
                </div>
          </div>
        </div>
</section>

<!-- strip -->
 <!-- <section class="sec-pt container">
 <div class="cta-row ">
  <p><span class="tool-top-text-2">Our Tech Stack</span><br><b>Google Search Is Changing, Is Your Marketing?</b><br> Let’s get you found, followed, and chosen. Start your free AI Audit</p><a class="btn btn strip-nav-cta" href="#contact">Get Your Free AI Audit →</a>
</div>
 </section> -->
<!-- Engagement Plans================ -->
 <section class="new-pad-sect">
  <div class="container">
  <div class="section-head reveal in">
          <div>
            <div class="eyebrow">Mildain Digital Agency</div>
          <h2>Engagement Plans</h2></div>
          <p>
            Every business is different, so we keep it flexible. Pick the way of working that suits your goals, your team and your budget. Not sure which one? We’ll help you choose.</p>
        </div>
  <div class="row g-4">
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Monthly Retainer</span><h3>Ongoing growth, handled for you.</h3><p>We plan, run and improve your marketing every month across SEO, AI search, paid ads and social media. You get weekly progress updates and a live dashboard to track results.</p>
    </div>
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Project-Based</span><h3>One clear goal, one fixed scope.</h3><p>Need a specific result? We deliver it with a set timeline and a defined outcome, such as an SEO or AI search audit, a landing page build or a campaign launch.</p>
    </div>
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Dedicated Team</span><h3>Your extended marketing team.</h3><p>Get a dedicated marketer or a small team that works as part of your in-house team. You get more capacity and specialist skills without the cost and time of hiring.</p>
    </div>
      </div>
    </section>
    <!-- stripe -->
      <div class="cta-row-2 ">
        <div class="container">
  <p><b>Not Sure Which Option Is Right for You?</b><br> Tell us your goal and budget. We’ll recommend the best fit, with no pressure.</p><a class="btn btn strip-nav-cta" href="#contact">Talk to Our Experts →</a>
</div>
</div>
<!-- Why this matter now -->
<section class="sec-pt container">
      <div class="section-head reveal in">
          <div>
          <div class="eyebrow">Why this matter now</div>          
       
          <h2>Marketing changed. <br>Most Agencies didn't</h2></div>
          <p>
           Search, social, video and AI assistants have collapsed into one continuous discovery surface. Three shifts we build every strategy around:</p>
        </div>
      </div>
 <!-- 1st-div -->
    <div class="strategy-container mt-2">
        <!-- LEFT -->
        <div class="strategy-content st-box-1">
            <div class="your-content">
              <div class="d-m-s">Search</div>
                <h2 class="head-h2">Search is conversational now Being findable now means being cited, <span>not just ranked.</span></h2>
                <!-- <h3 class="head-h3 mt-5">AI Overviews, ChatGPT and Perplexity now synthesize answers before a searcher ever reaches your site, and only a handful of sources make the cut for every query. </h3> -->
                <p class="para-p">AI Overviews, ChatGPT and Perplexity now synthesize answers before a searcher ever reaches your site, and only a handful of sources make the cut for every query.</p><br>
                <p class="para-p">We structure your content, schema and topical authority so AI assistants choose your brand as the answer, not a link buried below the fold.</p>
                <!-- Button -->
            </div>
        </div>
        <!-- RIGHT -->
        <div class="strategy-image">            
    <img src="<?php echo $site_url; ?>static/images/new-images/why-search.webp" width="100%" height="100%" alt="why-search"
         loading="lazy" decoding="async"/>
        </div>
    </div>
  <!-- 2st-div -->
  <div class="strategy-container mt-2">
  <!-- LEFT -->
        <div class="strategy-image">            
    <img src="<?php echo $site_url; ?>static/images/new-images/why-intent.webp" width="100%" height="100%" alt="why-intent"
         loading="lazy" decoding="async"/>
        </div>
        <!-- RIGHT -->
        <div class="strategy-content st-box-2">
            <div class="your-content">
              <div class="d-m-s">Intent</div>
                <h2 class="head-h2">Clicks are down, intent is up <span>Traffic </span>is falling.</h2>
                <p class="para-p">The buyers who remain are more qualified. AI-generated summaries now resolve simple queries directly, so overall click volume is dropping industry-wide — but the searchers who do click through are further along and higher-intent.</p><br>
                <p class="para-p">We shift measurement from raw sessions to qualified pipeline, assisted revenue and conversion quality, so budget follows what actually moves the business forward.</p>
                <!-- Button -->
            </div>
        </div>
        
    </div>
  <!-- 3st-div -->
  <div class="strategy-container mt-2">
        <!-- LEFT -->
        <div class="strategy-content st-box-3">
             <div class="your-content">
              <div class="d-m-s">Judgement</div>
                <h2 class="head-h2">AI runs the machinery, we run judgment Automation <span>scales execution.</span></h2>
               <p class="para-p">It doesn't replace strategy. Agentic AI tools now plan, test, bid and optimize campaigns across channels faster than any human team — execution has become table stakes, not a differentiator.</p><br>
                <p class="para-p">Our strategists set the direction, protect brand and tone, and make the creative calls no algorithm should make alone, while AI handles the scale.</p>
                <!-- Button -->
            </div>
        </div>
        <!-- RIGHT -->
        <div class="strategy-image">            
    <img src="<?php echo $site_url; ?>static/images/new-images/why-judgement.webp" width="100%" height="100%" alt="why-judgement"
         loading="lazy" decoding="async"/>
        </div>
    </div>

 </div>

</section>
<!-- why-choose-section -->
<section class="new-pad-sec-2">
  <div class="why-choose-container">
    
    <!-- Left Column: Heading & Background Image -->
    <div class="why-choose-left">
      <h2>Why Choose MDA91?</h2>
      <p>As a leading digital agency, Mildain understands every unique business requirement. Our experts focus on growing your digital footprint and crafting custom solutions to boost ROI.</p>
    </div>

    <!-- Right Column: Single Card Carousel Wrapper -->
    <div class="why-choose-right-wrapper">
      <div class="why-choose-right" id="carouselTrack">
        
        <!-- Card 1 -->
        <div class="carousel-card">
          <span class="card-num">01</span>
          <h3>12+ Years of Industry Experience</h3>
          <p>Over a decade of experience delivering digital solutions that help businesses grow.</p>
        </div>

        <!-- Card 2 -->
        <div class="carousel-card">
          <span class="card-num">02</span>
          <h3>150+ Startups Built</h3>
          <p>Helping startups turn innovative ideas into scalable digital businesses.</p>
        </div>

        <!-- Card 3 -->
        <div class="carousel-card">
          <span class="card-num">03</span>
          <h3>Our Core Services</h3>
          <p>Complete digital solutions, from strategy and design to development and marketing.</p>
        </div>

        <!-- Card 4 -->
        <div class="carousel-card">
          <span class="card-num">04</span>
          <h3>Digital Marketing Expertise</h3>
          <p>Data-driven marketing strategies to increase brand awareness, traffic, and leads.</p>
        </div>

        <!-- Card 5 -->
        <div class="carousel-card">
          <span class="card-num">05</span>
          <h3>Result-Driven SEO Services</h3>
          <p>Improve search visibility, organic rankings, and qualified website traffic.</p>
        </div>
        <!-- Card 6 -->
        <div class="carousel-card">
          <span class="card-num">06</span>
          <h3>Professional Web Development</h3>
          <p>Building modern, responsive, and user-friendly websites for businesses.</p>
        </div>

        <!-- Card 7 -->
        <div class="carousel-card">
          <span class="card-num">07</span>
          <h3>Custom App Development</h3>
          <p>Developing intuitive mobile applications tailored to your business needs.</p>
        </div>

        <!-- Card 8 -->
        <div class="carousel-card">
          <span class="card-num">08</span>
          <h3>Advanced Software Development</h3>
          <p>Creating scalable software solutions that streamline operations and improve efficiency.</p>
        </div>
        <!-- Card 9 -->
        <div class="carousel-card">
          <span class="card-num">09</span>
          <h3>Client-Focused Approach</h3>
          <p>Understanding your business goals to deliver solutions aligned with your vision.</p>
        </div>

        <!-- Card 10 -->
        <div class="carousel-card">
          <span class="card-num">10</span>
          <h3>Scalable & Future-Ready Solutions</h3>
          <p>Building flexible digital experiences designed to support long-term business growth.</p>
        </div>

      </div>

      <!-- Navigation Arrows -->
      <div class="carousel-nav-btns">
        <button class="carousel-btn" onclick="document.getElementById('carouselTrack').scrollBy({left: -document.getElementById('carouselTrack').offsetWidth, behavior: 'smooth'})">‹</button>
        <button class="carousel-btn" onclick="document.getElementById('carouselTrack').scrollBy({left: document.getElementById('carouselTrack').offsetWidth, behavior: 'smooth'})">›</button>
      </div>

    </div>

  </div>
</section>
<!-- STICKY TIMELINE PROCESS SECTION -->
<section class="sticky-process-section" id="processSection">
  <div class="process-container" id="work">
    
    <!-- LEFT SIDE: Sticky Fixed Content -->
    <div class="process-left-col">
      <div class="sticky-wrapper">
        <span class="process-tag">How we work</span>
        <h2 class="process-title">Four stages. One Loop 
 <i>repeated.</i></h2>
        <p class="process-desc">
          Every engagement runs the same disciplined cadence, so results compound instead of resetting every quarter.</p>
      </div>
    </div>

    <!-- RIGHT SIDE: Scrollable Steps -->
    <div class="process-right-col">
      
      <!-- Track Line (Starts below Circle 1 & ends at top of Circle 4) -->
      <div class="timeline-line-bg">
        <div class="timeline-line-progress" id="lineProgress"></div>
      </div>

      <div class="process-steps-wrapper">
        
        <!-- Step 1 -->
        <article class="process-step active" data-step="1">
          <div class="step-circle">1</div>
          <div class="step-content">
            <h3>Audit</h3>
            <p>Full teardown of your current SEO, ads, social and brand presence — including how you show up inside AI search. Usually inside two weeks.</p>
          </div>
        </article>

        <!-- Step 2 -->
        <article class="process-step" data-step="2">
          <div class="step-circle">2</div>
          <div class="step-content">
            <h3>Strategy</h3>
            <p>Channel prioritization, budget modeling and a 90-day roadmap tied to pipeline and revenue, not impressions.</p>
          </div>
        </article>

        <!-- Step 3 -->
        <article class="process-step" data-step="3">
          <div class="step-circle">3</div>
          <div class="step-content">
            <h3>Launch</h3>
            <p>Campaigns go live in staging first, QA'd across channels, then rolled out with clear ownership and reporting from day one.</p>
          </div>
        </article>

        <!-- Step 4 -->
        <article class="process-step" data-step="4">
          <div class="step-circle">4</div>
          <div class="step-content">
            <h3>Compound</h3>
            <p>Weekly optimization sprints. What's working scales, what isn't gets killed fast — reported live, not in a monthly PDF.</p>
          </div>
        </article>

      </div>
    </div>

  </div>
</section>



<!-- METRICS -->
      <section class="stats-section">
        <div class="container">
          <div class="stats-heading">
            <h2>
              Marketing that shows its 
              <span>work.</span>
            </h2>

            <p>
              Lorem, ipsum dolor sit amet consectetur adipisicing elit. Rerum enim voluptatum, earum possimus porro numquam debitis repellendus officiis necessitatibus dolorum recusandae, ab, laudantium minima ipsa suscipit veniam consectetur sed mollitia.</p>
          </div>

          <div class="stats-grid">
            <div class="stat-box">
              <h3 class="counter" data-target="3.2" data-suffix="X+">0</h3>
              <p>Average paid media ROAS</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="210" data-suffix="%+">0</h3>
              <p>Average organic traffic lift</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="140" data-suffix="K+">0</h3>
              <p>Monthly impressions managed</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="90" data-suffix="Days">0</h3>
              <p>Launch to first qualified pipeline</p>
            </div>
          </div>
        </div>
      </section>
<!-- Insights-blogs -->
<section class="">
            <div id="programs" class="reveal visible">
        <div class="must-reads-track-box-pad">
          <div class="must-reads-track-wrap">
            <div class="must-reads-track" id="mrTrack" style="transform: translateX(0px)">
              <div class="must-reads-card">
                <!-- Dynamic Background Image -->
                <img src="static/images/new-images/why-intent.webp" alt="blog-img" class="card-bg-img">

                <div class="must-reads-cert">
                  CISSP, CISM, or CEH? Choosing the Right Cybersecurity
                  Certification Path.
                </div>
                <div class="line"></div>
                <p class="must-reads-p">
                  Guide your cybersecurity journey. Find out whether CEH
                  (Hacking), CISM (Management), or CISSP (Architecture) is the
                  best match for your skills and career goals.
                </p>
                <a href="./blogs/blog-1.php" class="must-reads-btn">Read →</a>
              </div>
              <div class="must-reads-card">
                <!-- Dynamic Background Image -->
                <img src="./images/blog-2.webp" alt="blog-img" class="card-bg-img">

                <div class="must-reads-cert">
                  How PMP®-Certified Project Managers Drive Better Business
                  Results.
                </div>
                <div class="line"></div>
                <p class="must-reads-p">
                  Maximize your organizational growth. Discover how
                  PMP®-certified professionals streamline project workflows,
                  manage risks effectively, and deliver high-impact business
                  results on time and within budget.
                </p>
                <a href="./blogs/blog-2.php" class="must-reads-btn">Read →</a>
              </div>
              <div class="must-reads-card">
                <!-- Dynamic Background Image -->
                <img src="./images/blog-3.webp" alt="blog-img" class="card-bg-img">

                <div class="must-reads-cert">
                  Why U.S. Companies Are Prioritizing Workforce Upskilling in
                  2026.
                </div>
                <div class="line"></div>
                <p class="must-reads-p">
                  Stay competitive in a fast-evolving market. Discover why top
                  U.S. enterprises are investing heavily in upskilling to close
                  AI talent gaps, boost employee retention, and drive
                  sustainable innovation.
                </p>
                <a href="./blogs/blog-3.php" class="must-reads-btn">Read →</a>
              </div>
              <div class="must-reads-card">
                <!-- Dynamic Background Image -->
                <img src="./images/blog-1.webp" alt="blog-img" class="card-bg-img">

                <div class="must-reads-cert">
                  When Data is the New Gold, Be the Guardian?
                </div>
                <div class="line"></div>
                <p class="must-reads-p">
                  A decade ago, if someone had told you that your online
                  shopping history or the way you scroll through Instagram was
                  worth millions, you’d probably laugh it off. Yet here we are
                  where data is as valuable as gold.
                </p>
                <a href="./blogs/blog-1.html" class="must-reads-btn">Read →</a>
              </div>
               <div class="must-reads-card">
                <!-- Dynamic Background Image -->
                <img src="static/images/new-images/why-intent.webp" alt="blog-img" class="card-bg-img">

                <div class="must-reads-cert">
                  CISSP, CISM, or CEH? Choosing the Right Cybersecurity
                  Certification Path.
                </div>
                <div class="line"></div>
                <p class="must-reads-p">
                  Guide your cybersecurity journey. Find out whether CEH
                  (Hacking), CISM (Management), or CISSP (Architecture) is the
                  best match for your skills and career goals.
                </p>
                <a href="./blogs/blog-1.php" class="must-reads-btn">Read →</a>
              </div>
            </div>
          </div>
          <div class="aw-nav container">
            <button class="aw-btn" id="mrPrev" fdprocessedid="l5zjaq8l">‹</button>
            <button class="aw-btn" id="mrNext" fdprocessedid="qux5">›</button>
          </div>
        </div>
      </div>
    </section>
    <!-- Frequently Asked Questions -->
<section class="sticky-process-section">  
    <h3 class="faq-main-title">Frequently Asked Questions</h3>    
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
      <form class="dm-popup-form" action="<?php echo $site_url;?>thankyou.php" method="POST">
      
      <!-- Row 1 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="text" name="first_name" placeholder="Name*" required="" fdprocessedid="oeru8i" class="faq-form">
        </div>       
        <div class="dm-field-group">
          <input type="text" name="company" placeholder="Company" fdprocessedid="hsyg87" class="faq-form">
        </div>
      </div>

      <!-- Row 2 -->
      <div class="dm-form-row dm-col-3">
        <div class="dm-field-group">
          <input type="email" name="email" placeholder="Email" fdprocessedid="ifc4fq" class="faq-form">
        </div>       
        <div class="dm-field-group">
          <input type="text phone" name="phone" placeholder="Phone*" required="" fdprocessedid="23hk59" class="faq-form">
          <input type="hidden" class="recaptchaResponses" name="recaptcha_token" class="faq-form">
          <input type="hidden" name="action" value="contact_us" class="faq-form">
        </div>
      </div>

      <!-- Row 3 -->
      <div class="dm-form-row dm-col-2">
        <div class="dm-field-group">
          <select name="industry" fdprocessedid="ozwmr78" class="faq-form">
            <option value="" disabled="" selected="" >Industry</option>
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
        <label class="dm-label">Project Information</label>
        <textarea name="project_info" rows="4" placeholder="Fill in as much detail as you care to share: goals, motivation, inspiration, challenges." class="faq-form"></textarea>
      </div>

      <!-- Submit CTA -->
      <button type="submit" class="nav-cta" fdprocessedid="sys2e">Submit Request</button>
    </form>

  </div>
 <div class="faq-card">
    <div class="accordion">
      <details class="faq-item" open>
        <summary class="faq-header">What digital marketing services does MDA91 offer?</summary>
        <div class="faq-body">
          <p>We're a digital marketing company based in India, working with brands here and around the world. Our teams sit in Gurgaon, Noida and Bangalore, with offices in Texas and Manchester for clients in the US and UK. Our digital marketing services include SEO, AEO and GEO services, PPC services, AI-powered marketing, lead generation, social media and content, influencer marketing and programmatic ads. Some clients hire us for just one of these. Others want the full set. Both work.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">What's the difference between SEO, AEO and GEO?</summary>
        <div class="faq-body">
          <p>SEO is about ranking your website in search results like Google. AEO is about being the answer itself: the snippet at the top of the page, the voice assistant's reply, the AI Overview. GEO goes one step further and builds your brand's reputation so tools like ChatGPT, Gemini and Perplexity mention you by name. Here's an easy way to remember it. SEO gets you found, AEO gets you chosen, and GEO gets you recommended.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">Does SEO still matter now that people use AI search?</summary>
        <div class="faq-body">
          <p>It does. AI tools pull their answers from websites they trust, and those are usually the sites with solid SEO behind them: fast pages, clear structure, genuinely useful content and real authority. So we don't treat AEO and GEO as a replacement for SEO. We fix the foundation first, then build on top of it.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">What's included in your AEO and GEO services?</summary>
        <div class="faq-body">
          <p>For AEO, we write content around the real questions your customers ask and add FAQ and schema markup so search engines can read it properly. For GEO, we work on your brand and entity signals and build topical authority, so AI platforms understand who you are and feel confident citing you. We also check how your brand appears on Google AI Overviews, ChatGPT, Gemini and Perplexity, so you know where you stand today.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">How do SEO and PPC services work together?</summary>
        <div class="faq-body">
          <p>PPC gets you traffic fast. You can see clicks and enquiries soon after a campaign goes live. SEO takes longer, but it keeps paying off without you paying for every visit. We run the two side by side because the data helps both. PPC shows us which keywords and messages actually convert, and we feed that straight into your SEO, AEO and GEO content.</p>
        </div>
      </details>
      <details class="faq-item">
        <summary class="faq-header">How long does it take to see results?</summary>
        <div class="faq-body">
          <p>It depends on the channel. PPC can move within days. SEO, AEO and GEO take longer, and most businesses see early signs within a few months, with stronger growth after that. Your website, your competition and your industry all affect the timeline, so we set realistic targets with you at the start. We won't promise overnight results, because no honest agency can.</p>
        </div>
      </details>
      <details class="faq-item">
        <summary class="faq-header">How will I know it's working?</summary>
        <div class="faq-body">
          <p>You'll get regular reports written in plain language, with no jargon. Rankings and clicks still matter, but they're not the full story anymore. So we also track leads, enquiries, cost per result and how often your brand shows up in AI answers. Every report explains what changed and what we plan to do next.</p>
        </div>
      </details>
      <details class="faq-item">
        <summary class="faq-header">How do I get started with MDA91?</summary>
        <div class="faq-body">
          <p>Just tell us what you want to achieve and roughly what you can spend. We'll suggest the right mix of SEO, AEO, GEO and PPC, with no obligation. Many clients start small with a fixed project, like an SEO or AI search audit, and move to a monthly partnership once they see the value. If you already have an in-house team, our specialists can plug into it too.</p>
        </div>
      </details>
      <!-- Agaye naye FAQs direct yahan <details> block add karke include kar sakte hain -->
    </div>
    </div>

 </div>
 </div>
</section>
<!-- TESTIMONIAL -->
    <section class="testimonial reveal in">
      <div class=" container">
        <svg width="46" height="34" viewBox="0 0 46 34" fill="none" style="margin: 0 auto 24px; display: block" aria-hidden="true">
          <path
            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM27.3 34V20.4C27.3 8.5 34.1 1.4 46 0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3Z"
            fill="#6c63ff"
            transform="scale(1) translate(0,0)"
          />
        </svg>
        <blockquote>
          "MDA91 didn't just run our ads — they rebuilt how people find us in the first place. Rankings, followers and pipeline all moved in the same quarter."
        </blockquote>
        <cite>— Marketing Lead, D2C Client</cite>
      </div>
    </section>
<!-- Footer start -->
<?php
$cta_title = "Let’s get you found, followed, and chosen.";
$cta_btn   = "Start a Campaign";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
// static/images/new-images/logo250.webp
include_once __DIR__. '/common/footer-1.php'; ?>
 <script>
      /* MUST READS CAROUSEL */

      let mrIdx = 0;

      const mrTrack = document.getElementById("mrTrack");
      const mrCards = mrTrack.querySelectorAll(".must-reads-card");

      /* Visible Cards */
      function visibleMr() {
        if (window.innerWidth <= 767) {
          return 1;
        }

        if (window.innerWidth <= 991) {
          return 2;
        }

        return 3;
      }

      /* Update Slider */
      function updateMr() {
        const gap = 24;

        const cardW = mrCards[0].offsetWidth + gap;

        mrTrack.style.transform = `translateX(-${mrIdx * cardW}px)`;
      }

      /* NEXT BUTTON */
      document.getElementById("mrNext").addEventListener("click", () => {
        const max = mrCards.length - visibleMr();

        mrIdx = Math.min(mrIdx + 1, max);

        updateMr();
      });

      /* PREV BUTTON */
      document.getElementById("mrPrev").addEventListener("click", () => {
        mrIdx = Math.max(mrIdx - 1, 0);

        updateMr();
      });

      /* Resize */
      window.addEventListener("resize", updateMr);

      /* First Load */
      updateMr();
  </script>
</body>

</html>