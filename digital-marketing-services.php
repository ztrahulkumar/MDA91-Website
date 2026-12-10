<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<main>
    <!-- SEO Optimized & Semantic Banner Section -->
    <!-- HERO -->
    <section class="digi-banner-vid">
        <div class="vid-height hero container">
            <video autoplay muted loop playsinline preload="metadata"
                poster="./static/images/new-images/mda91-vid-banner.webp" class="web-video digi-hero-video-bg">
                <source src="<?php echo $site_url; ?>static/video/mda91-video.mp4" type="video/mp4" />
                Your browser does not support the video tag.
            </video>
            <video autoplay muted loop playsinline preload="metadata"
                poster="./static/images/new-images/MDA91-MOB-VID-BANNER.webp" class="mob-video digi-hero-video-bg">
                <source src="<?php echo $site_url; ?>static/video/mda91-mob-video.mp4" type="video/mp4" />
                Your browser does not support the video tag.
            </video>
            <div class="digi-hero-grid container">
                <h1 class="text-focus">Your Trusted Digital Marketing Agency</h1>
                <p class="text-focus">
                    Focused on <span>AI</span> Powered Performance Marketing
                    <!-- <div class="scroll-arrow">↓</div>             -->
            </div>
        </div>
        </div>
    </section>

    <!-- clients -->
    <?php  include_once __DIR__. '/./common/clients.php'; ?>
    <!--end clients -->

    <!-- SERVICES -->
    <section class="sec-pt container head-container" id="services">
        <div class="section-head reveal in">
            <div>
                <div class="eyebrow">What we do</div>

                <h2>Explore our Digital Marketing Services.</h2>
            </div>
            <p>
                No hand-offs between an "SEO person," an "ads person" and a "social person." One accountable pod runs
                your entire funnel.</p>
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/ai-powered-marketing.webp"
                            width="100%" height="100%" alt="AI-Powered Marketing" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-2">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Megaphone Body -->
                            <path d="M3 11 V15 H6 L11 19 V5 L6 9 H3 Z" stroke="#ffffff" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M11 15 L13 20" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                            <!-- AI Sound Waves / Sparks -->
                            <path d="M15 9 C16.5 10.5 16.5 13.5 15 15" stroke="#ffffff" stroke-width="2"
                                stroke-linecap="round" />
                            <path d="M19 4 L19.8 5.8 L21.6 6.6 L19.8 7.4 L19 9.2 L18.2 7.4 L16.4 6.6 L18.2 5.8 L19 4 Z"
                                fill="#ffffff" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/ai-search-optimization.webp"
                            width="100%" height="100%" alt="AI Search Optimization" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-3">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Outer Search Target Arc -->
                            <path
                                d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20"
                                stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                            <path d="M21 21L18 18" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                            <!-- Center AI Star -->
                            <path d="M12 7L13.2 10.8L17 12L13.2 13.2L12 17L10.8 13.2L7 12L10.8 10.8L12 7Z"
                                fill="#ffffff" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/seo.webp" width="100%" height="100%"
                            alt="seo" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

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
                        <img src="<?php echo $site_url; ?>static/images/new-images/performance-marketing.webp"
                            width="100%" height="100%" alt="Performance Marketing" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Funnel Top & Body -->
                            <path d="M3 4H21L14 12V18L10 20V12L3 4Z" stroke="#ffffff" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <!-- High Performance Indicator Arrow -->
                            <path d="M18 14L20 12L22 14" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M20 12V19" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/lead.webp" width="100%" height="100%"
                            alt="Lead Generation" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2c4 2 6 6 6 10l-4 4H10l-4-4c0-4 2-8 6-10z" />
                            <circle cx="12" cy="8" r="1.5" />
                            <path d="M10 16l-2 4" />
                            <path d="M14 16l2 4" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/social-media.webp" width="100%"
                            height="100%" alt="Social Media & Content" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="18" cy="5" r="3" stroke="#ffffff" stroke-width="2" />
                            <circle cx="6" cy="12" r="3" stroke="#ffffff" stroke-width="2" />
                            <circle cx="18" cy="19" r="3" stroke="#ffffff" stroke-width="2" />
                            <path d="M8.59 13.51L15.42 17.49" stroke="#ffffff" stroke-width="2" />
                            <path d="M15.41 6.51L8.59 10.49" stroke="#ffffff" stroke-width="2" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/influencer-marketing.webp"
                            width="100%" height="100%" alt="Influencer Marketing" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Megaphone Body -->
                            <path d="M3 11V15H6L11 19V5L6 9H3Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M11 15L13 19" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                            <!-- User / Influencer Head & Body Silhouette -->
                            <path
                                d="M17 11C18.1046 11 19 10.1046 19 9C19 7.89543 18.1046 7 17 7C15.8954 7 15 7.89543 15 9C15 10.1046 15.8954 11 17 11Z"
                                fill="#ffffff" />
                            <path d="M14 17C14 15.3431 15.3431 14 17 14C18.6569 14 20 15.3431 20 17V18H14V17Z"
                                stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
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
                        <img src="<?php echo $site_url; ?>static/images/new-images/programmatic-advertising.webp"
                            width="100%" height="100%" alt="Programmatic Advertising" class="bento-bg-img" />
                    </div>
                    <div class="bento-icon bento-bg-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Exchange / Sync Arrows -->
                            <path d="M4 14H20L16 10" stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M20 10H4L8 14" stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <!-- Data Bars / Signals -->
                            <path d="M7 6H17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                            <path d="M9 18H15" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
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
    <section class="sec-pt container head-container">
        <div class="banner-card">
            <img src="<?php $site_url;?>static/images/new-images/white-lable.webp" alt="White Label Agency Team">
            <div class="banner-card-container">
                <div class="banner-card-contant">
                    <span>Agency Partnership Program</span>
                    <h3>White Label Digital Growth Solutions</h3>
                    <p>Expand your agency's capabilities with our invisible backend execution. We deliver enterprise
                        SEO, AEO, and performance ads under your brand banner.</p>
                    <a class="nav-cta text-white" style="background-color:#E3741B;" href="javascript:void(0);"
                        onclick="openDmPopup(); return false;">Let's Connect</a>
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
                <img src="static/images/new-images/newtonpower.webp" alt="newtonpower" loading="lazy">
                <h3>NEWTON POWER</h3>
            </a>

            <a class="portfolio-item" href="#portfolio" aria-label="Frontend Development">
                <img src="static/images/new-images/aqua-port.webp" alt="aqua" loading="lazy">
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
    <section class="stats-section p-0 py-4">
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
                        <circle cx="10" cy="10" r="7" stroke="#e3741b" stroke-width="2" />
                        <path d="M15 15L20 20" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />

                        <!-- AI Sparkle / Neural Core inside Search -->
                        <path d="M10 6.5L10.7 8.3L12.5 9L10.7 9.7L10 11.5L9.3 9.7L7.5 9L9.3 8.3L10 6.5Z"
                            fill="#e3741b" />
                    </svg>
                    <span class="tool-head">SEO & AEO/GEO</span>
                    <span class="tool-sub">Semrush · Ahrefs · Screaming Frog · Google Search Console · Surfer SEO</span>
                </div>

                <!-- 2============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Mouse Cursor / Pointer -->
                        <path d="M5.5 3.5V18.5L9.5 14.5H16.5L5.5 3.5Z" stroke="#e3741b" stroke-width="2"
                            stroke-linejoin="round" />

                        <!-- Click Waves / Target Reach -->
                        <path d="M14 6.5C16.5 7.5 18 10 18 13C18 16 16.5 18.5 14 19.5" stroke="#e3741b" stroke-width="2"
                            stroke-linecap="round" />
                        <path d="M17.5 4.5C20.5 6.5 22 10 22 13.5C22 17 20.5 20.5 17.5 22.5" stroke="#e3741b"
                            stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="tool-head">PPC & Paid Advertising</span>
                    <span class="tool-sub">Google Ads · Meta Ads Manager · LinkedIn Campaign Manager · Microsoft
                        Ads</span>
                </div>
                <!-- 3============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Social Network Nodes -->
                        <circle cx="18" cy="5" r="3" stroke="#e3741b" stroke-width="2" />
                        <circle cx="6" cy="12" r="3" stroke="#e3741b" stroke-width="2" />
                        <circle cx="18" cy="19" r="3" stroke="#e3741b" stroke-width="2" />

                        <!-- Connecting Links -->
                        <path d="M8.59 13.51L15.42 17.49" stroke="#e3741b" stroke-width="2" />
                        <path d="M15.41 6.51L8.59 10.49" stroke="#e3741b" stroke-width="2" />
                    </svg>
                    <span class="tool-head">Social Media Marketing</span>
                    <span class="tool-sub">Meta Business Suite · LinkedIn · Instagram · Hootsuite · Sprout Social ·
                        Canva</span>
                </div>
                <!-- 4=========== -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Document / Content Outline -->
                        <rect x="4" y="3" width="16" height="18" rx="2" stroke="#e3741b" stroke-width="2" />

                        <!-- Content Lines -->
                        <path d="M8 8H16" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M8 12H12" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />

                        <!-- AI Sparkle / Magic Content Core -->
                        <path d="M15 15L15.6 16.4L17 17L15.6 17.6L15 19L14.4 17.6L13 17L14.4 16.4L15 15Z"
                            fill="#e3741b" />
                    </svg>
                    <span class="tool-head">Content & AI Marketing</span>
                    <span class="tool-sub">ChatGPT · Claude · Google Gemini · Canva · Google Trends · Surfer SEO</span>
                </div>
                <!-- 5============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Mail Envelope Body -->
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="#e3741b" stroke-width="2" />
                        <path d="M3 7L12 13L21 7" stroke="#e3741b" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />

                        <!-- Automation / Flow Arrow Accent -->
                        <path d="M10 16L14 12L10 8" stroke="#e3741b" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span class="tool-head">Email Marketing & Automation</span>
                    <span class="tool-sub">HubSpot · Mailchimp · Klaviyo · ActiveCampaign · Brevo</span>
                </div>
                <!-- 6============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Analytics Chart Bars -->
                        <path d="M4 19H20" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M7 16V11" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M12 16V7" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M17 16V13" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />

                        <!-- Growth Trend Arrow -->
                        <path d="M5 9L9.5 5.5L13.5 9.5L19 4" stroke="#e3741b" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M15 4H19V8" stroke="#e3741b" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span class="tool-head">CRO & Marketing Analytics</span>
                    <span class="tool-sub">Google Analytics 4 · Google Tag Manager · Microsoft Clarity · Hotjar · Looker
                        Studio</span>
                </div>
                <!-- 7============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Funnel Outline -->
                        <path d="M3 4H21L15 12V18L9 21V12L3 4Z" stroke="#e3741b" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />

                        <!-- Target Center Dot inside Funnel -->
                        <circle cx="12" cy="11" r="2" fill="#e3741b" />
                    </svg>
                    <span class="tool-head">Lead Generation & ABM</span>
                    <span class="tool-sub">LinkedIn Sales Navigator · Apollo · Clay · ZoomInfo · HubSpot</span>
                </div>
                <!-- 8============ -->
                <div class="tool-grid-box">
                    <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Automation Gear / Hub -->
                        <circle cx="12" cy="12" r="3" stroke="#e3741b" stroke-width="2" />
                        <path d="M12 2V5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M12 19V22" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M2 12H5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M19 12H22" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />

                        <!-- Workflow Loop / Connected Nodes -->
                        <path d="M5.5 5.5L7.5 7.5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5 16.5L18.5 18.5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M18.5 5.5L16.5 7.5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                        <path d="M7.5 16.5L5.5 18.5" stroke="#e3741b" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="tool-head">Marketing Automation</span>
                    <span class="tool-sub">Zapier · Make · n8n · HubSpot · AI-powered workflows</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Engagement Plans================ -->
    <section class="new-pad-sect">
        <div class="container head-container">
            <div class="section-head reveal in">
                <div>
                    <div class="eyebrow">Mildain Digital Agency</div>
                    <h2>Engagement Plans</h2>
                </div>
                <p>
                    Every business is different, so we keep it flexible. Pick the way of working that suits your goals,
                    your team and your budget. Not sure which one? We’ll help you choose.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 pb-2">
                    <article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Monthly Retainer</span>
                        <h3>Ongoing growth, handled for you.</h3>
                        <p>We plan, run and improve your marketing every month across SEO, AI search, paid ads and
                            social media. You get weekly progress updates and a live dashboard to track results.</p>
                </div>
                <div class="col-md-4 pb-2">
                    <article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Project-Based</span>
                        <h3>One clear goal, one fixed scope.</h3>
                        <p>Need a specific result? We deliver it with a set timeline and a defined outcome, such as an
                            SEO or AI search audit, a landing page build or a campaign launch.</p>
                </div>
                <div class="col-md-4 pb-2">
                    <article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Dedicated Team</span>
                        <h3>Your extended marketing team.</h3>
                        <p>Get a dedicated marketer or a small team that works as part of your in-house team. You get
                            more capacity and specialist skills without the cost and time of hiring.</p>
                </div>
            </div>
    </section>
    <!-- stripe -->
    <div class="cta-row-2 ">
        <div class="container head-container">
            <p><b>Not Sure Which Option Is Right for You?</b><br> Tell us your goal and budget. We’ll recommend the best
                fit, with no pressure.</p>
            <a class="nav-cta" href="javascript:void(0);" onclick="openDmPopup(); return false;">Talk to Our Experts
                →</a>
        </div>
    </div>
    <!-- why-choose-section -->
    <section class="new-pad-sec-2">
        <div class="why-choose-container">

            <!-- Left Column: Heading & Background Image -->
            <div class="why-choose-left">
                <h2>Why Choose MDA91?</h2>
                <p>As a leading digital agency, Mildain understands every unique business requirement. Our experts focus
                    on growing your digital footprint and crafting custom solutions to boost ROI.</p>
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
                    <button class="carousel-btn"
                        onclick="document.getElementById('carouselTrack').scrollBy({left: -document.getElementById('carouselTrack').offsetWidth, behavior: 'smooth'})">‹</button>
                    <button class="carousel-btn"
                        onclick="document.getElementById('carouselTrack').scrollBy({left: document.getElementById('carouselTrack').offsetWidth, behavior: 'smooth'})">›</button>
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
                    <h2 class="process-title">A Proven Process for
                        <i>Digital Growth</i>
                    </h2>
                    <p class="process-desc">
                        From initial audits to scalable campaigns, our six-step approach turns marketing strategies into
                        measurable business results.</p>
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
                            <p>Full teardown of your current SEO, ads, social and brand presence — including how you
                                show up inside AI search. Usually inside two weeks.</p>
                        </div>
                    </article>

                    <!-- Step 2 -->
                    <article class="process-step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-content">
                            <h3>Strategy</h3>
                            <p>Channel prioritization, budget modeling and a 90-day roadmap tied to pipeline and
                                revenue, not impressions.</p>
                        </div>
                    </article>

                    <!-- Step 3 -->
                    <article class="process-step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-content">
                            <h3>Launch</h3>
                            <p>Campaigns go live in staging first, QA'd across channels, then rolled out with clear
                                ownership and reporting from day one.</p>
                        </div>
                    </article>

                    <!-- Step 4 -->
                    <article class="process-step" data-step="4">
                        <div class="step-circle">4</div>
                        <div class="step-content">
                            <h3>Compound</h3>
                            <p>Weekly optimization sprints. What's working scales, what isn't gets killed fast —
                                reported live, not in a monthly PDF.</p>
                        </div>
                    </article>
                    <!-- Step 5 -->
                    <article class="process-step" data-step="5">
                        <div class="step-circle">5</div>
                        <div class="step-content">
                            <h3>Reporting</h3>
                            <p>Measure results and identify actionable insights.</p>
                        </div>
                    </article>
                    <!-- Step 6 -->
                    <article class="process-step" data-step="5">
                        <div class="step-circle">6</div>
                        <div class="step-content">
                            <h3>Scale</h3>
                            <p>Expand successful strategies and accelerate business growth.</p>
                        </div>
                    </article>
                </div>
            </div>

        </div>
    </section>



    <!-- METRICS -->
    <section class="stats-section">
        <div class="container head-container">
            <div class="stats-heading">
                <h2>
                    From first impression to
                    <span>conversion.</span>
                </h2>

                <p>
                    Achieve an average 210%+ organic traffic lift through strategic SEO, content optimization, and
                    data-driven search marketing.</p>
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
    <!-- TESTIMONIAL -->
    <section class="testimonial reveal in">
        <div class="container head-container" style="position: relative;">

            <!-- Testimonial Carousel Track -->
            <div class="testimonial-track" id="testimonialTrack">

                <!-- Testimonial 1 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"They understood what we were trying to do, not just what we'd asked for."</blockquote>
                    <p>We've had agencies that take the brief and run with it. MDA91 asked why we wanted it in the first
                        place, and the plan got better because of that. They reply fast, they bring ideas without being
                        asked, and they keep steering us back to what actually moves the business.</p>
                    <cite>— Marketing Head, Invest Mango</cite>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"Finally, an agency that talks about business, not impressions."</blockquote>
                    <p>Our old reports were full of reach and likes. MDA91 wanted to know about lead quality and what
                        our sales team was seeing. Our visibility and enquiries both improved, and honestly it feels
                        like they sit on our team.
                    </p>
                    <cite>— Founder & CEO, Boondein</cite>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"Our digital presence feels like a different company now."</blockquote>
                    <p>Positioning, content, SEO and paid ads used to be four separate conversations with four separate
                        vendors. MDA91 pulled it all into one plan. They picked up on our audience quickly, and the
                        campaigns finally sounded like us.</p>
                    <cite>— Brand Manager, Farida Gupta</cite>
                </div>

                <!-- Testimonial 4 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"We came in with a mess and left with a plan."</blockquote>
                    <p>We had a long list of digital problems and no idea which one to fix first. MDA91 sorted what
                        mattered from what didn't, laid out the steps and then worked through them one by one. No
                        jargon, no surprises. Just easy people to work with.</p>
                    <cite>— Director, Auxai</cite>
                </div>
                <!-- Testimonial 5 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"They tied our marketing to actual leads."</blockquote>
                    <p>SEO, ads, content and the website were never treated as separate jobs. Everything was mapped to
                        how our customers really decide. That made our marketing easier to measure, and a lot easier to
                        explain to the rest of the company.</p>
                    <cite>— Growth Head, Griham Evams</cite>
                </div>
                <!-- Testimonial 6 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"They act like partners, not a vendor."</blockquote>
                    <p>The MDA91 team is quick to respond and quick to adapt. When they don't agree with one of our
                        ideas they say so, and they usually come back with a better one. We get new suggestions most
                        months, not just a report of what was done.</p>
                    <cite>— Co-Founder, Anonymous</cite>
                </div>
                <!-- Testimonial 7 -->
                <div class="testimonial-item">
                    <svg width="46" height="34" viewBox="0 0 46 34" fill="none" aria-hidden="true">
                        <path
                            d="M0 34V20.4C0 8.5 6.8 1.4 18.7 0L20.4 5.1C13 6.5 9.4 11.2 9.1 17H18.7V34H0ZM20.4 27.3L8.5 34.1L1.4 46H0L47.7 5.1C40.3 6.5 36.7 11.2 36.4 17H46V34H27.3"
                            fill="#E3741B"></path>
                    </svg>
                    <blockquote>"They made us think beyond Google."</blockquote>
                    <p>AEO, GEO and AI search were new to us. MDA91 explained them in plain language and showed us where
                        our brand stood. We now ask a different question. Not just "where do we rank?" but "are we being
                        found and recommended when people ask AI tools?"
                    </p>
                    <cite>— Head of Digital, Anonymous</cite>
                </div>

            </div>

            <!-- Navigation Arrows -->
            <div class="testimonial-nav-btns">
                <button class="aw-btn"
                    onclick="document.getElementById('testimonialTrack').scrollBy({left: -document.getElementById('testimonialTrack').offsetWidth, behavior: 'smooth'})">‹</button>
                <button class="aw-btn"
                    onclick="document.getElementById('testimonialTrack').scrollBy({left: document.getElementById('testimonialTrack').offsetWidth, behavior: 'smooth'})">›</button>
            </div>

        </div>
    </section>
    <!-- Insights-blogs -->
    <section class="#">

        <div id="programs" class="reveal visible">
            <div class="must-reads-track-box-pad">
                <div class="must-reads-track-wrap">
                    <div class="must-reads-track" id="mrTrack" style="transform: translateX(0px)">
                      <?php
                        $QryBlogCategory = mysqli_query($conn,"select * from blog_category where name='Digital Marketing'");
                        $BlogCategoryData = mysqli_fetch_array($QryBlogCategory);

                        $QryBlog = mysqli_query($conn,"select * from blog where category='".$BlogCategoryData['id']."' and status=0 and publish=1 order by id desc limit 10");
                        while($BlogData = mysqli_fetch_array($QryBlog)){
                      ?>
                        <div class="must-reads-card must-reads-p">
                            <img src="<?php echo $site_url;?>images/blog/<?php echo $BlogData['image']; ?>" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                <?php echo $BlogData['title']; ?>
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                <?php echo substr($BlogData['content'],0,175).' . . .'; ?></p>
                            <a class="nav-cta"
                                href="<?php echo $site_url;?>blogs/<?php echo $BlogData['slug'];?>">Read More →</a>
                            <!-- <a class="nav-cta" href="javascript:void(0);" onclick="openDmPopup(); return false;">Read More →</a> -->
                        </div>
                      <?php } ?>

                        <!-- <div class="must-reads-card">
                            <img src="static/images/new-images/digi-blog-1.webp" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                Customer Search Is Changing: Why Brands Need SEO, AEO & GEO in 2026
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                A few years ago, a customer looking for a web design agency would type “best web design
                                company near me,” scan ten blue links, and open three tabs. Today the sa...</p>
                            <a class="nav-cta"
                                href="https://mda91.com/blogs/customer-search-is-changing-why-brands-need-seo-aeo-geo-in-2026">Read
                                More →</a>
                        </div>
                        <div class="must-reads-card">
                            <img src="static/images/new-images/digi-blog-4.webp" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                How MDA91 is Redefining Digital Growth with AI and Creativity
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                Anyone looking to find a property may come across a brand through Google. An
                                entrepreneur looking for a technological partner may check out LinkedIn; meanwhile, a
                                person tr...</p>
                            <a class="nav-cta"
                                href="https://mda91.com/blogs/how-mda91-is-redefining-digital-growth-with-ai-and-creativity">Read
                                More →</a>
                        </div>
                        <div class="must-reads-card">
                            <img src="static/images/new-images/digi-blog-3.webp" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                How to Get Your Brand Recommended First by AI Assistants
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                Look at it from the buyer’s side. They ask ChatGPT, Perplexity, Gemini, or Siri a plain
                                question, such as which agency can rebuild their store and look after SEO afte...</p>
                            <a class="nav-cta"
                                href="https://mda91.com/blogs/technologies-used-in-website-design-and-development">Read
                                More →</a>
                        </div>

                        <div class="must-reads-card">
                            <img src="static/images/new-images/digi-blog-2.webp" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                Combining LinkedIn Ads, Custom Pages & Direct Mail for ABM
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                The old line about advertising, credited to the retailer John Wanamaker and also to Lord
                                Leverhulme, holds that half of every ad budget is wasted. The complaint attached to...
                            </p>
                            <a class="nav-cta" href="https://mda91.com/blogs/what-is-responsive-website-design">Read
                                More →</a>
                        </div>
                        <div class="must-reads-card">
                            <img src="static/images/new-images/digi-blog-5.webp" alt="blog-img" class="card-bg-img">
                            <div class="must-reads-cert">
                                AI in Digital Marketing Analytics: Tools, Benefits and Strategies for 2026
                            </div>
                            <div class="line"></div>
                            <p class="must-reads-p">
                                Most marketing teams aren’t short on data. They’re short on time to read it. There’s the
                                ad platform report, the analytics report, a CRM export that doesn...</p>
                            <a class="nav-cta"
                                href="https://mda91.com/blogs/how-a-good-website-design-drives-the-impressions">Read
                                More →</a>
                        </div> -->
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
                    <button class="dm-popup-close" onclick="closeDmPopup()" aria-label="Close Popup"
                        fdprocessedid="ahlbab">×</button>

                    <!-- Header -->
                    <div>
                        <h2 id="dmModalTitle" style="margin-top:0px">Didn’t Find What You Were Looking For?</h2>
                        <p class="bento-desc">We’ve got more answers waiting for you! If your question didn’t make the
                            list, don’t hesitate to reach out.</p>
                    </div>

                    <!-- Form -->
                    <!-- <form class="dm-popup-form" action="#" method="POST" onsubmit="handleDmFormSubmit(event)"> -->
                    <form class="dm-popup-form" action="<?php echo $site_url;?>thankyou.php" method="POST">

                        <!-- Row 1 -->
                        <div class="dm-form-row dm-col-3">
                            <div class="dm-field-group">
                                <input type="text" name="name" placeholder="Name*" required="" fdprocessedid="oeru8i"
                                    class="faq-form input"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9.\-_, ]/g, '');">
                            </div>
                            <div class="dm-field-group">
                                <input type="text" name="company" placeholder="Company" fdprocessedid="hsyg87"
                                    class="faq-form input"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9.\-_, ]/g, '');">
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="dm-form-row dm-col-3">
                            <div class="dm-field-group">
                                <input type="email" name="email" placeholder="Email" fdprocessedid="ifc4fq"
                                    class="faq-form email">
                            </div>
                            <div class="dm-field-group">
                                <input type="text" name="phone" placeholder="Phone*" required="" fdprocessedid="23hk59"
                                    class="faq-form phone"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                <input type="hidden" class="recaptchaResponses" name="recaptcha_token" class="faq-form">
                                <input type="hidden" name="action" value="contact_us" class="faq-form">
                                <input type="hidden" name="urll" value="<?php echo $actual_link;?>">
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="dm-form-row dm-col-2">
                            <div class="dm-field-group">
                                <select name="industry" fdprocessedid="ozwmr78" class="faq-form">
                                    <option value="" disabled="" selected="">Industry</option>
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
                            <textarea name="message" rows="4" placeholder="" class="faq-form input"
                                oninput="this.value = this.value.replace(/[^a-zA-Z0-9.\-_, ]/g, '');"></textarea>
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
                                <p>We're a digital marketing company based in India, working with brands here and around
                                    the world. Our teams sit in Gurgaon, Noida and Bangalore, with offices in Texas and
                                    Manchester for clients in the US and UK. Our digital marketing services include SEO,
                                    AEO and GEO services, PPC services, AI-powered marketing, lead generation, social
                                    media and content, influencer marketing and programmatic ads. Some clients hire us
                                    for just one of these. Others want the full set. Both work.</p>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary class="faq-header">What's the difference between SEO, AEO and GEO?</summary>
                            <div class="faq-body">
                                <p>SEO is about ranking your website in search results like Google. AEO is about being
                                    the answer itself: the snippet at the top of the page, the voice assistant's reply,
                                    the AI Overview. GEO goes one step further and builds your brand's reputation so
                                    tools like ChatGPT, Gemini and Perplexity mention you by name. Here's an easy way to
                                    remember it. SEO gets you found, AEO gets you chosen, and GEO gets you recommended.
                                </p>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary class="faq-header">Does SEO still matter now that people use AI search?</summary>
                            <div class="faq-body">
                                <p>It does. AI tools pull their answers from websites they trust, and those are usually
                                    the sites with solid SEO behind them: fast pages, clear structure, genuinely useful
                                    content and real authority. So we don't treat AEO and GEO as a replacement for SEO.
                                    We fix the foundation first, then build on top of it.</p>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary class="faq-header">What's included in your AEO and GEO services?</summary>
                            <div class="faq-body">
                                <p>For AEO, we write content around the real questions your customers ask and add FAQ
                                    and schema markup so search engines can read it properly. For GEO, we work on your
                                    brand and entity signals and build topical authority, so AI platforms understand who
                                    you are and feel confident citing you. We also check how your brand appears on
                                    Google AI Overviews, ChatGPT, Gemini and Perplexity, so you know where you stand
                                    today.</p>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary class="faq-header">How do SEO and PPC services work together?</summary>
                            <div class="faq-body">
                                <p>PPC gets you traffic fast. You can see clicks and enquiries soon after a campaign
                                    goes live. SEO takes longer, but it keeps paying off without you paying for every
                                    visit. We run the two side by side because the data helps both. PPC shows us which
                                    keywords and messages actually convert, and we feed that straight into your SEO, AEO
                                    and GEO content.</p>
                            </div>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-header">How long does it take to see results?</summary>
                            <div class="faq-body">
                                <p>It depends on the channel. PPC can move within days. SEO, AEO and GEO take longer,
                                    and most businesses see early signs within a few months, with stronger growth after
                                    that. Your website, your competition and your industry all affect the timeline, so
                                    we set realistic targets with you at the start. We won't promise overnight results,
                                    because no honest agency can.</p>
                            </div>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-header">How will I know it's working?</summary>
                            <div class="faq-body">
                                <p>You'll get regular reports written in plain language, with no jargon. Rankings and
                                    clicks still matter, but they're not the full story anymore. So we also track leads,
                                    enquiries, cost per result and how often your brand shows up in AI answers. Every
                                    report explains what changed and what we plan to do next.</p>
                            </div>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-header">How do I get started with MDA91?</summary>
                            <div class="faq-body">
                                <p>Just tell us what you want to achieve and roughly what you can spend. We'll suggest
                                    the right mix of SEO, AEO, GEO and PPC, with no obligation. Many clients start small
                                    with a fixed project, like an SEO or AI search audit, and move to a monthly
                                    partnership once they see the value. If you already have an in-house team, our
                                    specialists can plug into it too.</p>
                            </div>
                        </details>
                        <!-- Agaye naye FAQs direct yahan <details> block add karke include kar sakte hain -->
                    </div>
                </div>

            </div>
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
    let mrIdx = 0;
    const mrTrack = document.getElementById("mrTrack");
    const mrCards = mrTrack.querySelectorAll(".must-reads-card");

    /* Visible Cards count */
    function visibleMr() {
        if (window.innerWidth <= 767) {
            return 1;
        }
        if (window.innerWidth <= 991) {
            return 2;
        }
        return 3;
    }

    /* Update Slider Position */
    function updateMr() {
        const gap = 24; // CSS wala gap match hona chahiye
        const cardW = mrCards[0].getBoundingClientRect().width + gap;

        // Max index limit taaki blank space na aaye
        const max = mrCards.length - visibleMr();
        if (mrIdx > max) {
            mrIdx = Math.max(0, max);
        }

        mrTrack.style.transform = `translateX(-${mrIdx * cardW}px)`;
    }

    /* NEXT BUTTON */
    document.getElementById("mrNext").addEventListener("click", () => {
        const max = mrCards.length - visibleMr();
        if (mrIdx < max) {
            mrIdx++;
            updateMr();
        }
    });

    /* PREV BUTTON */
    document.getElementById("mrPrev").addEventListener("click", () => {
        if (mrIdx > 0) {
            mrIdx--;
            updateMr();
        }
    });

    /* Resize Handling for Mobile/Desktop Switching */
    let resizeTimer;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            updateMr();
        }, 100);
    });

    /* Initial Load */
    updateMr();
    </script>
    </body>

    </html>