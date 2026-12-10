<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php'; ?>
<!-- Header end -->
<main>
      <!-- HERO -->
      <section class="banner-vid">
        <div class="hero container">
          <video
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            class="hero-video-bg"
          >
          <source src="<?php echo $site_url; ?>static/video/webbanner.mp4" type="video/mp4" />
            <!-- <source src="../video/webbanner.mp4" type="video/mp4" /> -->
            <!-- Fallback content if browser doesn't support video -->
            Your browser does not support the video tag.
          </video>
          <div class="hero-grid container">
            <div>
              <div class="eyebrow text-focus">
                <span class="design">DESIGN</span>
                <span class="dot">•</span>
                <span class="development">DEVELOPMENT</span>
                <span class="dot">•</span>
                <span class="marketing">MARKETING</span>
              </div>
              <h1 class="text-focus">Building High-Performance <em>Digital Experiences & AI-Powered Solutions.</em></h1>
              <p class="text-focus">
                MDA91 is a full-stack digital partner — combining web design, software development, AI-powered solutions, and growth marketing to help businesses innovate, scale, and move forward with confidence.
              </p>
              <div class="hero-actions text-focus">
                <a class="btn-primary" onclick="openDmPopup()" href="#contact"
                  >Talk to an Expert <span>→</span></a
                >
                <a class="btn-ghost" href="#work"
                  >See our work <span>↓</span></a
                >
              </div>
            </div>
            <div class="console">
              <div class="console-bar">
                <div class="console-dot"></div>
                <div class="console-dot"></div>
                <div class="console-dot"></div>
                <div class="console-url">mda91.build — deploying</div>
              </div>
              <div class="console-body">
                <div class="console-line">
                  $ mda91 init <span class="ok">client-brief.json</span>
                </div>
                <div class="console-line">
                  → discovery <span class="ok">complete</span>
                  <span class="num">(6 days)</span>
                </div>
                <div class="console-line">
                  → design system <span class="ok">shipped</span>
                </div>
                <div class="console-line">
                  → build: react, next, webflow <span class="ok">ready</span>
                </div>
                <div class="console-line">
                  → campaign: paid, seo, lifecycle <span class="ok">live</span>
                </div>
                <div class="console-line" style="margin-top: 18px">
                  building <span id="typed-target"></span
                  ><span class="console-cursor"></span>
                </div>
              </div>
            </div>
          </div>

          <svg
            class="hero-bg"
            viewBox="0 0 600 620"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
          >
            <circle
              cx="470"
              cy="150"
              r="220"
              fill="none"
              stroke="#3346FF"
              stroke-width="1"
              opacity="0.25"
            />
            <circle
              cx="470"
              cy="150"
              r="150"
              fill="none"
              stroke="#3346FF"
              stroke-width="1"
              opacity="0.35"
            />
            <circle cx="470" cy="150" r="80" fill="#3346FF" opacity="0.08" />
            <g opacity="0.9">
              <rect
                x="60"
                y="330"
                width="230"
                height="150"
                rx="12"
                fill="#0B0C10"
              />
              <rect
                x="76"
                y="350"
                width="90"
                height="8"
                rx="4"
                fill="#FF5A36"
              />
              <rect
                x="76"
                y="372"
                width="150"
                height="6"
                rx="3"
                fill="#3A3C46"
              />
              <rect
                x="76"
                y="388"
                width="120"
                height="6"
                rx="3"
                fill="#3A3C46"
              />
              <rect
                x="76"
                y="410"
                width="180"
                height="46"
                rx="8"
                fill="#14161C"
              />
              <polyline
                points="86,446 110,424 132,436 156,412 180,428 204,406 230,418"
                fill="none"
                stroke="#3346FF"
                stroke-width="2.5"
              />
            </g>
            <g opacity="0.9">
              <rect
                x="260"
                y="60"
                width="170"
                height="120"
                rx="12"
                fill="#0B0C10"
              />
              <circle cx="284" cy="82" r="4" fill="#5CE0A0" />
              <circle cx="298" cy="82" r="4" fill="#FF5A36" />
              <circle cx="312" cy="82" r="4" fill="#3346FF" />
              <rect
                x="276"
                y="100"
                width="140"
                height="60"
                rx="6"
                fill="#1C1E26"
              />
              <rect
                x="286"
                y="112"
                width="60"
                height="6"
                rx="3"
                fill="#3346FF"
              />
              <rect
                x="286"
                y="126"
                width="100"
                height="6"
                rx="3"
                fill="#3A3C46"
              />
              <rect
                x="286"
                y="140"
                width="80"
                height="6"
                rx="3"
                fill="#3A3C46"
              />
            </g>
          </svg>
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
       
          <h2>Four disciplines.<br />One accountable team.</h2></div>
          <p>
            No hand-offs between agencies. The people who design your site build
            it, and the people who build it market it.
          </p>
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
              <img
                src="<?php echo $site_url; ?>static/images/new-images/design.webp" width="100%" height="100%" alt="design"
                class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-1">
              <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="1.6"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 19l7-7 3 3-7 7-3-3z" />
                <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" />
                <path d="M2 2l7.586 7.586" />
                <circle cx="11" cy="11" r="2" />
              </svg>
            </div>
            <span class="bento-tag">01 / ui ux design</span>
            <h3>Web &amp; product design</h3>
            <p class="bento-desc">
              Brand systems, UX research, and interface design that make a first
              visit feel inevitable.
            </p>
            <ul class="bento-list">
              <li>Brand identity &amp; design systems</li>
              <li>UX/UI for web &amp; product</li>
              <li>Brochure,Catalog , Company templates ,Logo etc</li>
            </ul>
    </div>

    <!-- CARD 02: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
      <div class="bento-bg-wrapper">
        <img src="<?php echo $site_url; ?>static/images/new-images/development.webp" width="100%" height="100%" alt="development"
            class="bento-bg-img"/>
              
            </div>
            <div class="bento-icon bento-bg-2">
              <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="1.6"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <polyline points="8 6 2 12 8 18" />
                <polyline points="16 6 22 12 16 18" />
                <line x1="13.5" y1="4" x2="10.5" y2="20" />
              </svg>
            </div>
            <span class="bento-tag">02 / Web & Software Development</span>
            <h3>Development Services</h3>
            <p class="bento-desc">
              Fast, accessible, SEO-sound builds on the stack that fits — from
              Webflow to custom React.
            </p>
            <ul class="bento-list">
              <li>Ecommerce & Custom Web Development</li>
              <li>React/Next.js application </li>
              <li>Performance and Audits & AMC</li>
            </ul>
    </div>

    <!-- CARD 03: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
     <div class="bento-bg-wrapper">             
              <img src="<?php echo $site_url; ?>static/images/new-images/marketing.webp" width="100%" height="100%" alt="marketing"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-3">
              <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="1.6"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <polyline points="3 17 9 11 13 15 21 6" />
                <polyline points="14 6 21 6 21 13" />
              </svg>
            </div>
            <span class="bento-tag">03 / Digital Marketing Services</span>
            <h3>Brand Building & Performances</h3>
            <p class="bento-desc">
              Demand generation that compounds — SEO, paid media, and lifecycle
              built around real revenue targets.
            </p>
            <ul class="bento-list">
              <li>SEO+AEO+GEO</li>
              <li>Lead Generation+Paid Marketing</li>
              <li>Social Media Management</li>
            </ul>
    </div>
    <!-- CARD 04: Apna existing Content Yahan Paste Karein -->
    <div class="bento-card">
      <div class="bento-bg-wrapper">             
               <img src="<?php echo $site_url; ?>static/images/new-images/security-services.webp" width="100%" height="100%" alt="security-services"
            class="bento-bg-img"/>
            </div>
            <div class="bento-icon bento-bg-4">
             <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#0088ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M12 2L4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5l-8-3z"/>
  <path d="M9 12l2 2 4-4"/>
 </svg>
                <polyline points="3 17 9 11 13 15 21 6" />
                <polyline points="14 6 21 6 21 13" />
              </svg>
            </div>
            <span class="bento-tag">04 / Security Services</span>
            <h3>Security and Compliance Certifications</h3>
            <p class="bento-desc">
              VAPT, IT audit and Network Security services safeguarding businesses against emerging cyber threats.
            </p>
            <ul class="bento-list">
              <li>Offensive Security</li>
              <li>Defensive Security</li>
              <li>Strategy Security</li>
            </ul>
    </div>
    
    <!-- Future me 4th, 5th, 6th jitne chahe cards bina kisi jhanjhat ke yahan niche add karte jao -->

     </div>
     </div>
</section>
<!--start AI powered Solutions -->
<section id="ai" class="new-pad-sect ai">
  <div class="wrap container">
    <div class="section-head reveal in">
          <div class="left-ai">
         <video autoplay="" muted="" loop="" playsinline="" preload="auto">
          <source src="http://103.127.29.123/newmda/static/video/aivideo.mp4" type="video/mp4">
            <!-- <source src="../video/webbanner.mp4" type="video/mp4" /> -->
            <!-- Fallback content if browser doesn't support video -->
            Your browser does not support the video tag.
          </video>
        </div>
          <div class="right-ai-data">
          <div class="eyebrow">AI powered Solutions</div> 
          <h2>Make your business smarter <span>with AI.</span>
          <p class="process-desc">
            We integrate artificial intelligence into your products,
            workflows and customer experiences so your team works smarter and responds faster.
          </p>
            <div class="grid g4" style="margin-top:36px">
      <div class="card"><h4>AI chatbots and virtual assistants</h4><p class="card-desc-text">Answer customer questions, qualify leads and support your team around the clock.</p></div>
      <div class="card"><h4>Intelligent workflow automation</h4><p class="card-desc-text">Cut repetitive work by connecting your systems and automating the right processes.</p></div>
      <div class="card"><h4>AI-powered applications</h4><p class="card-desc-text">Add smart search, recommendations and assistants to your web and mobile products.</p></div>
      <div class="card"><h4>Data and business intelligence</h4><p class="card-desc-text">Turn the data you already have into insights, reports and decision support.</p></div>
    </div>
        </div>  
        </div>  
    <div class="steps" aria-label="How we start"><span>1. Pick the use case</span><span>2. Prototype fast</span><span>3. Integrate and measure</span></div>
    <div class="cta-row "><p>Have an AI idea for your business? We'll find the right use case and build around your needs. Design, engineering and security stay under one roof.</p><a class="btn btn btn-primary" href="#contact">Explore AI solutions</a></div>
  </div>
</section>
<!--end AI powered Solutions -->
<!--start What we build -->
<section class="new-pad-sec-2">
  <div class="container">
  <div class="wrap secx-grid">
    <div class="secx-left">
      <span class="eyebrow label">What we build</span>
      <h2>From business challenge to<span> digital product<span></h2>
      <p class="card-desc-text">We integrate security into every layer of what we design, build and market, and we test it the way an attacker would. VAPT, IT audit and network security services safeguard your business against emerging cyber threats.</p>
      <p class="built-cta"><a class="btn-primary" href="#contact">Let's build your product</a></p>
    </div>
    <div class="acc">
      <ul name="sec">
        <li><span class="num">&#10003;</span>Custom web apps and portals</li>
        <li><span class="num">&#10003;</span>SaaS platforms</li>
        <li><span class="num">&#10003;</span>CRM, ERP and business systems</li>
        <li><span class="num">&#10003;</span>E-commerce and marketplaces</li>
        <li><span class="num">&#10003;</span>Customer self-service portals</li>
        <li><span class="num">&#10003;</span>Dashboards and reporting</li>
        <li><span class="num">&#10003;</span>Workflow automation</li>
        <li><span class="num">&#10003;</span>Mobile apps</li>
        </ul>
        </div>
  </div>
  </div>
  <!-- CONFIRM: these are service capabilities and readiness areas, not certifications. Add certifications (e.g. ISO 27001, CERT-In empanelment) only if MDA91 holds them. -->
</section>
<!--end What we build -->
<!-- start Marketing solutions -->
<section class="new-pad-sect">
  <div class="container">
  <div class="section-head reveal in">
          <div>
          <div class="eyebrow">Marketing solutions</div>          
       
          <h2>Get found, get leads, <span>keep growing.</span></h2></div>
          <p>
            No hand-offs between agencies. The people who design your site build
            it, and the people who build it market it.
          </p>
        </div>
        <input type="checkbox" id="showMore" hidden>

  <div class="row g-4">
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Lead generation</span><h3>Campaigns that fill your pipeline</h3><p>Landing pages, offers and funnels built to turn the right visitors into qualified enquiries, then nurtured until they're ready to talk.</p><div class="chips"><span>Landing pages</span><span>Lead funnels</span><span>Forms and CRM sync</span><span>Email nurturing</span></div></article></div>
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">SEO, AEO and GEO</span><h3>Be found in search and in AI answers</h3><p>Technical, on-page and content SEO, plus optimization for answer engines and AI assistants that now shape buying decisions.</p><div class="chips"><span>Technical SEO</span><span>Content SEO</span><span>Local and e-commerce SEO</span><span>Link building</span></div></article></div>
    <div class="col-md-4 pb-2"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Social media marketing</span><h3>An audience that engages, then buys</h3><p>Strategy, content and community management for the platforms your customers use, with paid social to extend reach.</p><div class="chips"><span>Content calendar</span><span>Community management</span><span>Paid social</span><span>Short-form video</span></div></article></div>
    
    <div class="col-md-4 pb-2 more-box"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Performance marketing</span><h3>Paid media built on cost per lead</h3><p>Search, social and display campaigns structured around revenue goals, with tracking that shows what each dollar returns.</p><div class="chips"><span>Google Ads</span><span>Meta Ads</span><span>LinkedIn Ads</span><span>Retargeting</span></div></article></div>
    <div class="col-md-4 pb-2 more-box"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">Content strategy</span><h3>Content that earns trust and traffic</h3><p>Guides, articles and page copy that answer real buyer questions and support every other channel.</p><div class="chips"><span>Content strategy</span><span>Blogs and guides</span><span>Landing page copy</span><span>Video</span></div></article></div>
    <div class="col-md-4 pb-2 more-box"><article class="p-4 border rounded h-100 mk-lead"><span class="eyebrow">CRO and analytics</span><h3>Turn more of your traffic into customers</h3><p>We study how people use your site, test improvements and set up reporting you can read at a glance.</p><div class="chips"><span>A/B testing</span><span>GA4 and tracking</span><span>Dashboards</span><span>Marketing automation</span></div></article></div>
 </div>

  <div class="text-center my-4">
    <label for="showMore">&#8595;</label>
  </div>
  
  <h4 class="my-4 ai-heading">
  <span class="ai-badge">✨ AI Insights</span>
  Buyers now ask <span class="ai-highlight">AI first</span>. We optimize for all three layers.
 </h4>
  <div class="seo3">
      <div><span class="eyebrow">SEO</span><h3>Rank in search</h3><p>Technical health, authority and content that earn rankings and clicks on Google and Bing.</p></div>
      <div><span class="eyebrow">AEO</span><h3>Be the direct answer</h3><p>Structured, question-led content and schema so answer engines can quote you.</p></div>
      <div><span class="eyebrow">GEO</span><h3>Get cited by AI</h3><p>Clear brand entity and trusted mentions that help tools like ChatGPT, Gemini and Perplexity name you.</p></div>
    </div>
    <div class="text-center">
    <a class="btn-primary" href="#contact">Let's build your product</a>
      </div>
      </div>
</section>
<!-- start Marketing solutions -->
<!--start Security services -->
<section class="new-pad-sec-2">
  <div class="container">
  <div class="wrap secx-grid">
    <div class="secx-left">
      <svg class="shield" viewBox="0 0 24 24" aria-hidden="true" >
        <path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 4.2 4.5 1.7V11c0 3.3-2 6.3-4.5 7.6C9.5 17.300 7.500 14.300 7.500 11V7.900z"></path></svg>
      <span class="eyebrow label">Security services</span>
      <h2>Building with security and <em>risk in mind</em></h2>
      <p class="card-desc-text">We integrate security into every layer of what we design, build and market, and we test it the way an attacker would. VAPT, IT audit and network security services safeguard your business against emerging cyber threats.</p>
      <p class="built-cta"><a class="btn-primary" href="#contact">Request a security review</a><a class="btn btn-stroke" href="https://mda91.com/security_services.php">Explore security services</a></p>
    </div>
    <div class="acc">
      <details name="sec">
        <summary><span class="num">[ 1 ]</span>Offensive Security<i class="chev"></i></summary>
        <div class="panel-chips">
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>VAPT</span>
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Web application testing</span>
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Mobile app testing</span>
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Network penetration testing</span>
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Vulnerability assessment</span>
        </div></details>
        <details name="sec">
          <summary><span class="num">[ 2 ]</span>Defensive Security<i class="chev"></i></summary>
          <div class="panel-chips"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Network security</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Security hardening</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Access control</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Monitoring and alerting</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Incident response planning</span></div></details><details name="sec"><summary><span class="num">[ 3 ]</span>Strategy and Compliance<i class="chev"></i></summary><div class="panel-chips"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>IT audit</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Risk assessment</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Security policies</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Compliance readiness</span></div></details><details name="sec"><summary><span class="num">[ 4 ]</span>Data Privacy and Protection<i class="chev"></i></summary><div class="panel-chips"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>GDPR readiness</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>HIPAA-aware builds</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Data encryption</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Role-based access</span></div></details><details name="sec"><summary><span class="num">[ 5 ]</span>Secure Development<i class="chev"></i></summary><div class="panel-chips"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Secure code review</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Secure APIs</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Authentication and MFA</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Dependency checks</span></div></details><details name="sec"><summary><span class="num">[ 6 ]</span>AI and Cloud Security<i class="chev"></i></summary><div class="panel-chips"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>AI data privacy</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Secure LLM integrations</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Cloud security review</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3zm0 9a2 2 0 0 1 1 3.7V17h-2v-2.3A2 2 0 0 1 12 11z"></path></svg>Access to AI services</span></div></details></div>
  </div>
  </div>
  <!-- CONFIRM: these are service capabilities and readiness areas, not certifications. Add certifications (e.g. ISO 27001, CERT-In empanelment) only if MDA91 holds them. -->
</section>
<!--end Security services -->
<!--start industry -->
<section class="sticky-process-section">
  <div class="container">
    <div class="section-head reveal in">
          <div>
          <div class="eyebrow">Industries</div>          
       
          <h2>Solving complex challenges across every<span> major sector.</span></h2></div>
          <p>
            From startups to established enterprises, we pair industry knowledge with design, engineering, AI and marketing, so what we build fits how your sector actually works.
          </p>
        </div>
 
  <div class="sectors-container">
    <!-- Hidden Radio Inputs for Pure CSS State Switching -->
    <input type="radio" name="sector-switch" id="s1" checked class="sector-radio">
    <input type="radio" name="sector-switch" id="s2" class="sector-radio">
    <input type="radio" name="sector-switch" id="s3" class="sector-radio">
    <input type="radio" name="sector-switch" id="s4" class="sector-radio">
    <input type="radio" name="sector-switch" id="s5" class="sector-radio">
    <input type="radio" name="sector-switch" id="s6" class="sector-radio">
    <input type="radio" name="sector-switch" id="s7" class="sector-radio">
    <input type="radio" name="sector-switch" id="s8" class="sector-radio">
    <input type="radio" name="sector-switch" id="s9" class="sector-radio">
    <input type="radio" name="sector-switch" id="s10" class="sector-radio">
    <input type="radio" name="sector-switch" id="s11" class="sector-radio">
    <input type="radio" name="sector-switch" id="s12" class="sector-radio">
    <input type="radio" name="sector-switch" id="s13" class="sector-radio">
    <input type="radio" name="sector-switch" id="s14" class="sector-radio">

    <!-- Left Sticky Image Box -->
    <div class="sticky-box left-image-box">
      <div class="sector-img img-1"><img src="http://103.127.29.123/newmda/static/images/new-images/real-estate.webp" width="100%" height="100%" alt="Real_Estate" loading="lazy" decoding="async"></div>
      <div class="sector-img img-2"><img src="http://103.127.29.123/newmda/static/images/new-images/industrial.webp" alt="Industrial"></div>
      <div class="sector-img img-3"><img src="http://103.127.29.123/newmda/static/images/new-images/financial.webp" alt="Financial_Services"></div>
      <div class="sector-img img-4"><img src="http://103.127.29.123/newmda/static/images/new-images/it.webp" alt="IT_&_Technology"></div>
      <div class="sector-img img-5"><img src="http://103.127.29.123/newmda/static/images/new-images/government.webp" alt="Government"></div>
      <div class="sector-img img-6"><img src="http://103.127.29.123/newmda/static/images/new-images/agritech.webp" alt="AgriTech"></div>
      <div class="sector-img img-7"><img src="http://103.127.29.123/newmda/static/images/new-images/clean-energy.webp" alt="Clean_Energy"></div>
      <div class="sector-img img-8"><img src="http://103.127.29.123/newmda/static/images/new-images/logistics.webp" alt="Logistics"></div>
      <div class="sector-img img-9"><img src="http://103.127.29.123/newmda/static/images/new-images/consumer-goods.webp" alt="FMCG"></div>
      <div class="sector-img img-10"><img src="http://103.127.29.123/newmda/static/images/new-images/e-commerce.webp" alt="E-Commerce"></div>
      <div class="sector-img img-11"><img src="http://103.127.29.123/newmda/static/images/new-images/travel.webp" alt="Travel"></div>
      <div class="sector-img img-12"><img src="http://103.127.29.123/newmda/static/images/new-images/entertainment.webp" alt="Entertainment"></div>
      <div class="sector-img img-13"><img src="http://103.127.29.123/newmda/static/images/new-images/wellness.webp" alt="Healthcare"></div>
      <div class="sector-img img-14"><img src="http://103.127.29.123/newmda/static/images/new-images/edtech.webp" alt="Edtech"></div>
    </div>

    <!-- Center Headings (Acting as Interactive Labels) -->
    <div class="scroll-headings">
      <label for="s1" class="heading-item">Real Estate & PropTech</label>
      <label for="s2" class="heading-item">Industrial Machinery & Manufacturing</label>
      <label for="s3" class="heading-item">Financial Services & FinTech</label>
      <label for="s4" class="heading-item">IT & Technology Solutions</label>
      <label for="s5" class="heading-item">Government & Public Sector</label>
      <label for="s6" class="heading-item">AgriTech</label>
      <label for="s7" class="heading-item">Clean Energy & Sustainability</label>
      <label for="s8" class="heading-item">Logistics, Transportation & Supply Chain</label>
      <label for="s9" class="heading-item">FMCG & Consumer Goods</label>
      <label for="s10" class="heading-item">E-Commerce & Retail</label>
      <label for="s11" class="heading-item">Travel, Tourism & Hospitality</label>
      <label for="s12" class="heading-item">Entertainment & Media</label>
      <label for="s13" class="heading-item">Healthcare, Wellness & Fitness</label>
      <label for="s14" class="heading-item">Edtech</label>
    </div>

    <!-- Right Sticky Description Box -->
    <div class="sticky-box right-desc-box">
      <div class="sector-desc desc-1">
        <h3>Real Estate & PropTech</h3>
                <p>We build property portals, CRM and lead-management systems that help real estate businesses respond faster, with AI lead scoring and automated follow-ups, plus targeted digital marketing for listings and projects.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-2">
        <h3>Industrial Machinery & Manufacturing</h3>
        <p>We digitize manufacturing operations with product catalogs, dealer portals and inventory apps, adding workflow automation and maintenance and production dashboards that cut manual tracking.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-3">
        <h3>Financial Services & FinTech</h3>
        <p>We design secure dashboards, customer portals and fintech apps with AI-assisted reporting and security-reviewed customer journeys, built with privacy and access control from day one.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-4">
         <h3>IT & Technology Solutions</h3>
        <p>We deliver custom software, SaaS products and enterprise web apps on scalable architecture, with system integrations and AI-powered features that make products smarter.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-5">
        <h3>Government & Public Sector</h3>
                <p>We build citizen-facing portals, e-governance apps and information platforms for accessible digital service delivery, with strong security and privacy controls.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-6">
        <h3>AgriTech</h3>
        <p>We create farm management platforms, agri marketplaces and supply-chain tools, with crop monitoring dashboards and data-driven insights built for farmers and agribusinesses.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-7">
        <h3>Clean Energy & Sustainability</h3>
        <p>We build energy monitoring dashboards, renewable energy portals and sustainability reporting tools, with asset management apps and analytics that make performance visible.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-8">
         <h3>Logistics, Transportation & Supply Chain</h3>
        <p>We develop fleet and shipment tracking, warehouse and inventory systems and supplier portals, with dispatch and route dashboards and AI-powered demand insights that improve operational efficiency.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-9">
        <h3>FMCG & Consumer Goods</h3>
                <p>We build brand websites, distributor portals and campaign landing pages with e-commerce integrations, supported by performance marketing and SEO to grow reach and sales.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-10">
        <h3>E-Commerce & Retail</h3>
        <p>We launch online stores and marketplaces with payment and inventory integrations, AI-powered recommendations and conversion-led marketing that turn browsers into buyers.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-11">
        <h3>Travel, Tourism & Hospitality</h3>
        <p>We create booking websites, tour-operator portals and reservation systems with itinerary and booking flows and destination marketing that bring guests back.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-12">
         <h3>Entertainment & Media</h3>
        <p>We build media websites, content platforms and event portals with personalized content recommendations and audience engagement tools for digital media brands.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-13">
        <h3>Healthcare, Wellness & Fitness</h3>
        <p>We build healthcare websites, appointment systems, patient portals, clinic tools and wellness and fitness apps, with AI-assisted scheduling and support and privacy-first design.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
      <div class="sector-desc desc-14">
         <h3>Edtech</h3>
        <p>We develop learning management systems, course platforms and student portals with personalized learning paths and admissions campaigns that help institutions grow.</p>
        <a href="#" class="btn-primary">Know More ↗</a>
      </div>
    </div>
  </div>
  </div>
</section>
<!--end industry -->
<!-- Four stages STICKY TIMELINE PROCESS SECTION -->
<section class="new-pad-sec-2" id="processSection">
  <div class="process-container">
    
    <!-- LEFT SIDE: Sticky Fixed Content -->
    <div class="process-left-col">
      <div class="sticky-wrapper">
        <span class="process-tag">How we work</span>
        <h2 class="process-title">Four stages. Fixed <i>timeline.</i></h2>
        <p class="process-desc">
          Every engagement runs the same disciplined sequence, so scope and dates hold from kickoff to launch.</p>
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
            <h3>Discover</h3>
            <p>Stakeholder interviews, competitive teardown, and a working brief — usually inside two weeks.</p>
          </div>
        </article>

        <!-- Step 2 -->
        <article class="process-step" data-step="2">
          <div class="step-circle">2</div>
          <div class="step-content">
            <h3>Design</h3>
            <p>System-first design: brand, UX flows, and high-fidelity screens reviewed in weekly working sessions.</p>
          </div>
        </article>

        <!-- Step 3 -->
        <article class="process-step" data-step="3">
          <div class="step-circle">3</div>
          <div class="step-content">
            <h3>Build</h3>
            <p>Development in the open — staging links from week one, QA'd across devices before a single line goes live.</p>
          </div>
        </article>

        <!-- Step 4 -->
        <article class="process-step" data-step="4">
          <div class="step-circle">4</div>
          <div class="step-content">
            <h3>Grow</h3>
            <p>Launch is day one, not day ninety. SEO, paid, and lifecycle programs start the week you ship.</p>
          </div>
        </article>

      </div>
    </div>

  </div>
</section>

<!-- WORK -->
<section
        class="section-pb premium-interactive-gallery container-fluid px-0"
        id="work"
      >
        <div class="container">
          <div class="highlight-txt">Selected work</div>
          <h2 class="center-heading">Recent builds, <br>campaigns & launches</h2>
        </div>
        <div class="gallery-flex-container">
          <!-- CARD 1 -->
          <div class="interactive-card-item" tabindex="0">
            <!-- Desktop Layout structure -->
            <div class="desktop-panel-view">
              <h2>ui ux design</h2>             
                <img src="<?php echo $site_url; ?>static/images/new-images/auxai.webp" width="100%" height="100%" alt="auxai"
            class="card-bg-asset"/>
              <div class="solid-caption-holder">
                <span class="eyebrow-text">Auxai IT Solutions</span>
                <h3 class="card-title-text">Web Design & Development</h3>
                <p class="card-desc-text">
                  A dedicated creative team that reads your performance data
                  alongside you, ships variants at the speed of your media plan.
                </p>
              </div>
            </div>

            <!-- Mobile Accordion Elements -->
            <div class="mobile-header-trigger">
              <h4>01 / Web Design & Development</h4>
            </div>
            <div class="mobile-expandable-body">
              <div class="mobile-left-text">
                <p>
                  A dedicated creative team that reads your performance data
                  alongside you, ships variants at the speed of your media plan.
                </p>
              </div>
              <div class="mobile-right-img">
                <img src="<?php echo $site_url; ?>static/images/new-images/auxai.webp" width="100%" height="100%" alt="auxai"
            />
              </div>
            </div>
          </div>

          <!-- CARD 2 -->
          <div class="interactive-card-item" tabindex="0">
            <div class="desktop-panel-view">
              <h2>Web & Software Development</h2>            
              <img src="<?php echo $site_url; ?>static/images/new-images/s-development.webp" width="100%" height="100%" alt="s-development"
            class="card-bg-asset"/>
              <div class="solid-caption-holder">
                <span class="eyebrow-text">Telcovasworld</span>
                <h3 class="card-title-text">Video & motion production</h3>
                <p class="card-desc-text">
                  High fidelity video operations engineered directly for
                  cross-platform media engagement frameworks globally.
                </p>
              </div>
            </div>

            <div class="mobile-header-trigger">
              <h4>02 / Video & Motion</h4>
            </div>
            <div class="mobile-expandable-body">
              <div class="mobile-left-text">
                <p>
                  High fidelity video operations engineered directly for
                  cross-platform media engagement frameworks globally.
                </p>
              </div>
              <div class="mobile-right-img">
                <img src="<?php echo $site_url; ?>static/images/new-images/s-development.webp" width="100%" height="100%" alt="s-development"
            />               
              </div>
            </div>
          </div>

          <!-- CARD 3 -->
          <div class="interactive-card-item" tabindex="0">
            <div class="desktop-panel-view">
              <h2>Digital Marketing Services</h2>             
              <img src="<?php echo $site_url; ?>static/images/new-images/s-marketing.webp" width="100%" height="100%" alt="s-marketing"
            class="card-bg-asset"/>
              <div class="solid-caption-holder">
                <span class="eyebrow-text">Localization Node</span>
                <h3 class="card-title-text">Globalization & localization</h3>
                <p class="card-desc-text">
                  Adapting enterprise layout strategies with custom localized
                  content translation asset matrix systems.
                </p>
              </div>
            </div>

            <div class="mobile-header-trigger">
              <h4>03 / Globalization</h4>
            </div>
            <div class="mobile-expandable-body">
              <div class="mobile-left-text">
                <p>
                  Adapting enterprise layout strategies with custom localized
                  content translation asset matrix systems.
                </p>
              </div>
              <div class="mobile-right-img">
               <img src="<?php echo $site_url; ?>static/images/new-images/s-marketing.webp" width="100%" height="100%" alt="s-marketing"
            />
              </div>
            </div>
          </div>

          <!-- CARD 4 -->
          <div class="interactive-card-item" tabindex="0">
            <div class="desktop-panel-view">
              <h2>Cyber Security</h2>             
              <img src="<?php echo $site_url; ?>static/images/new-images/aqua.webp" width="100%" height="100%" alt="aqua"
            class="card-bg-asset"/>
              <div class="solid-caption-holder">
                <span class="eyebrow-text">Aqua clean system</span>
                <h3 class="card-title-text">B2B sales collateral</h3>
                <p class="card-desc-text">
                  Dynamic print ready materials and interactive presentation
                  metrics optimization for modern pipelines.
                </p>
              </div>
            </div>

            <div class="mobile-header-trigger">
              <h4>04 / B2B Sales Assets</h4>
            </div>
            <div class="mobile-expandable-body">
              <div class="mobile-left-text">
                <p>
                  Dynamic print ready materials and interactive presentation
                  metrics optimization for modern pipelines.
                </p>
              </div>
              <div class="mobile-right-img">
                <img src="<?php echo $site_url; ?>static/images/new-images/aqua.webp" width="100%" height="100%" alt="aqua"/>
              </div>
            </div>
          </div>
        </div>
</section>

<!-- METRICS -->
      <section class="stats-section">
        <div class="container">
          <div class="stats-heading">
            <h2>
              Building Digital Experiences That Drive Business
              <span>Growth</span>
            </h2>

            <p>
              Whether it’s high-converting websites, performance marketing, SEO, branding, AI-fueled digital marketing campaigns,or even Security Audits, MDA91 can help you attract, engage and convert your target audience.
            </p>
          </div>

          <div class="stats-grid">
            <div class="stat-box">
              <h3 class="counter" data-target="500" data-suffix="K+">0</h3>
              <p>Projects Delivered</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="12" data-suffix="+">0</h3>
              <p>Industries Served</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="12" data-suffix="Y+">0</h3>
              <p>Experience</p>
            </div>

            <div class="stat-box">
              <h3 class="counter" data-target="5" data-suffix="+">0</h3>
              <p>Countries</p>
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
          "MDA91 replaced three vendors with one team — and our new site
          outperformed the old one in the first thirty days."
        </blockquote>
        <cite>— VP Marketing, B2B SaaS client</cite>
      </div>
</section>
<section class="new-pad-sec-2">  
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
          <input type="hidden" class="recaptchaResponses" name="recaptcha_token" class="faq-form">
          <input type="hidden" name="action" value="contact_us" class="faq-form">
        </div>
      </div>

      <!-- Row 3 -->
      <div class="dm-form-row dm-col-2">
        <div class="dm-field-group">
          <select name="industry" required="" fdprocessedid="ozwmr78" class="faq-form">
            <option value="" disabled="" selected="" >Industry*</option>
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
    <div class="accordion">
      <details class="faq-item" open>
        <summary class="faq-header">What essential services do you provide?</summary>
        <div class="faq-body">
          <p>Get in-house end-to-end design, development, marketing, and security services adapted with latest industry standards.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">How long does a standard project implementation take?</summary>
        <div class="faq-body">
          <p>Project implementation follows a clear 4-step timeline from the start to the end. The precise duration depend on the personalized requirements provided.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">What technology do you use for web development?</summary>
        <div class="faq-body">
          <p>We use various technologies with flexibility from Webflow to custom React and Next.js.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">Do you provide ownership of the code?</summary>
        <div class="faq-body">
          <p>Yes, you own the code and have access to staging links from the very first week.</p>
        </div>
      </details>

      <details class="faq-item">
        <summary class="faq-header">Do you have a maintenance service after launching?</summary>
        <div class="faq-body">
          <p>Yes, we can offer ongoing performance improvement, auditing, and AMC services.</p>
        </div>
      </details>
      <details class="faq-item">
        <summary class="faq-header">Can your team arrange training for our workforce?</summary>
        <div class="faq-body">
          <p>Yes, we can provide training to individuals, professionals, and the workforce.</p>
        </div>
      </details>
      <details class="faq-item">
        <summary class="faq-header">Do you provide cyber and compliance audit services?</summary>
        <div class="faq-body">
          <p>Yes, we provide VAPT and IT audits along with offensive and defensive network security services.</p>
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
$cta_title = "Empower Your Workforce with Corporate Training";
$cta_btn   = "Contact Us";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
// static/images/new-images/logo250.webp
include_once __DIR__. '/common/footer-1.php'; ?>

</body>

</html>