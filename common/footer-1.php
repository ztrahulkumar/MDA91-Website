<?php
$cta_title = $cta_title ?? "Let's go past the right angle.";
$cta_btn   = $cta_btn ?? "Start a Project";
$cta_link  = $cta_link ?? "/contact";
$cta_bg    = $cta_bg ?? "../images/cta/default.webp";
?>

<!-- CTA + footer -->
      <section class="cta-section-bg">
        <div class="cta-banner reveal in footer-img"
         style="background:url('<?= $cta_bg ?>') center/cover no-repeat;">

        <div class="container head-container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2><?= $cta_title ?></h2>

                    <!-- <a href="<?= $cta_link ?>" class="btn btn-primary">
                        <?= $cta_btn ?>
                    </a> -->
                   <button type="button" class="nav-cta text-white" style="background-color:#E3741B;"  onclick="openDmPopup()">Start a project</button>
                  </div>
            </div>
        </div>
   
        <!-- <div class="cta-banner reveal in"> -->
          <!-- <div class="cta-deg">91°</div> -->
          <!-- <h2>Let's go past<br />the right angle.</h2> -->
          <!-- <a class="btn-primary" href="#contact">Start a project <span>→</span></a> -->
          <div class="container head-container footer-content-container">
            <div class="footer-content">
              <div class="footer-top">
                <div>
                  <div class="logo pt-0">
                    <img src="<?php echo $site_url; ?>static/images/new-images/logo250.webp" width="100%" height="100%" alt="logo" >
                  </div>
                  <p>
                    A global digital agency delivering innovative web design, software development, digital marketing, and AI-powered solutions to businesses across 
India | USA | UK |  UAE | Australia.
                  </p>
                </div>
                <div class="footer-col pl-0">
                  <h4>Our Company</h4>
                  <ul>
                   <li><a href="<?php echo $site_url; ?>about">About us</a></li>
                    <li><a href="<?php echo $site_url; ?>blogs">Blogs</a></li>
                    <li><a href="<?php echo $site_url; ?>contact">Contact us</a></li>
                    <li><a href="<?php echo $site_url; ?>privacy-policy">Privacy Policy</a></li>
                    <li><a href="<?php echo $site_url; ?>refund-policy">Refund Policy</a></li>
                    <li><a href="<?php echo $site_url; ?>terms-and-conditions">Term and Conditions</a></li>
                  </ul>
                </div>
                <div class="footer-col pl-0">
                  <h4>Services</h4>
                  <ul>
                    <li><a href="<?php echo $site_url; ?>web-development-company">UI UX Design</a></li>
                    <li><a href="<?php echo $site_url; ?>software-development-company">Web & Software Development</a></li>
              <li><a href="<?php echo $site_url; ?>digital-marketing-services">Digital Marketing Services</a></li>
                    <li><a href="<?php echo $site_url; ?>security_services.php">Security Services</a></li>
                  </ul>
                </div>
                <div class="footer-col pl-0">
                  <h4>Contact</h4>
                  <ul>
                    <li>
                      <a href="mailto:info@mda91.com"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
      </svg></span> &nbsp;info@mda91.com</a>
                    </li>
                    <li><a href="tel:+91 89291 99704"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
      </svg></span> &nbsp;+91 89291 99704</a></li>
                    <li><a href="#"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
      </svg></span>&nbsp;82 King Street, Manchester, UK</a></li>
                    <li><a href="#"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
      </svg></span>&nbsp;Austin, Texas, USA</a></li>
                    <li><a href="#"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
      </svg></span>&nbsp;BGR Tower, Film City, Noida, India</a></li>
                    <li><a href="#"><span class="contact-icon"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
      </svg></span>&nbsp;World Trade Center, Bengaluru, India</a></li>
                   </ul>
                </div>
                <div class="footer-col pl-0 social-col">
                  <h4>social</h4>
                  <ul>                    
                    <li><a href="https://www.linkedin.com/company/mildain-digital-agency/" target="_blank">𝐢𝐧</a></li>
                    <li><a href="https://www.instagram.com/mildaindigitalagency/" target="_blank">◎</a></li>
                    <li><a href="https://www.facebook.com/mildainagency/" target="_blank">𝐟</a></li>
                  </ul>
                </div>
              </div>
              <div class="footer-bottom">
                <span>© 2026, MDA91 (Mildain Digital Agency) LLP All Rights Reserved.</span>
                <span>Designed &amp; built in-house by MDA91</span>
              </div>
            </div>
          </div>
        </div>
      </section>

    <!-- </main> -->

    <!-- <footer id="contact">
      <div class="container">
        <div class="footer-content">
          <div class="footer-top">
            <div>
              <div class="logo pt-0">
                <img src="./images/logo250.webp" alt="logo" />
              </div>
              <p>
                A web design, development, and digital marketing studio building
                for the US market and beyond.
              </p>
            </div>
            <div class="footer-col">
              <h4>Studio</h4>
              <ul>
                <li><a href="#services">Services</a></li>
                <li><a href="#work">Work</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#">Careers</a></li>
              </ul>
            </div>
            <div class="footer-col">
              <h4>Services</h4>
              <ul>
                <li><a href="#">Web design</a></li>
                <li><a href="#">Development</a></li>
                <li><a href="#">Digital marketing</a></li>
                <li><a href="#">Brand identity</a></li>
              </ul>
            </div>
            <div class="footer-col">
              <h4>Contact</h4>
              <ul>
                <li><a href="mailto:hello@mda91.com">hello@mda91.com</a></li>
                <li><a href="tel:+18005550091">+1 (800) 555-0091</a></li>
                <li><a href="#">LinkedIn</a></li>
                <li><a href="#">Instagram</a></li>
              </ul>
            </div>
          </div>
          <div class="footer-bottom">
            <span>© 2026 MDA91 Studio. All rights reserved.</span>
            <span>Designed &amp; built in-house by MDA91</span>
          </div>
        </div>
      </div>
    </footer> -->
<!-- =================What we do================ -->
<script>
  function scrollBentoCarousel(direction) {
  const track = document.getElementById('bentoTrack');
  if (!track) return;

  // Har click par kitna door scroll hona hai, uski logic calculation
  const cardWidth = track.querySelector('.bento-card').offsetWidth;
  const gap = 24; // Jo humne CSS standard matrix me lagaya hai
  const scrollStep = cardWidth + gap;

  // Triggering the horizontal smooth directional scroll transform
  track.scrollBy({
    left: scrollStep * direction,
    behavior: 'smooth'
  });
}
</script>
    <!-- ======================console======================= -->
    <script>
      // const words = [
      //   "your homepage.",
      //   "your brand system.",
      //   "your growth engine.",
      //   "your next launch.",
      // ];
      // let wi = 0,
      //   ci = 0,
      //   deleting = false;
      // const el = document.getElementById("typed-target");
      // function tick() {
      //   const w = words[wi];
      //   if (!deleting) {
      //     ci++;
      //     el.textContent = w.slice(0, ci);
      //     if (ci === w.length) {
      //       deleting = true;
      //       setTimeout(tick, 1400);
      //       return;
      //     }
      //   } else {
      //     ci--;
      //     el.textContent = w.slice(0, ci);
      //     if (ci === 0) {
      //       deleting = false;
      //       wi = (wi + 1) % words.length;
      //     }
      //   }
      //   setTimeout(tick, deleting ? 40 : 65);
      // }
      // tick();

      // const track = document.getElementById("marquee");
      // track.innerHTML += track.innerHTML;

      // const io = new IntersectionObserver(
      //   (entries) => {
      //     entries.forEach((e) => {
      //       if (e.isIntersecting) e.target.classList.add("in");
      //     });
      //   },
      //   { threshold: 0.15 },
      // );
      // document.querySelectorAll(".reveal").forEach((el) => io.observe(el));
      const words = [
  "your homepage.",
  "your brand system.",
  "your growth engine.",
  "your next launch.",
];
let wi = 0,
  ci = 0,
  deleting = false;

const el = document.getElementById("typed-target");

function tick() {
  if (!el) return; // Agar element nahi hai toh yahin rok do (Error nahi aayega)

  const w = words[wi];
  if (!deleting) {
    ci++;
    el.textContent = w.slice(0, ci);
    if (ci === w.length) {
      deleting = true;
      setTimeout(tick, 1400);
      return;
    }
  } else {
    ci--;
    el.textContent = w.slice(0, ci);
    if (ci === 0) {
      deleting = false;
      wi = (wi + 1) % words.length;
    }
  }
  setTimeout(tick, deleting ? 40 : 65);
}

// Agar typed-target element maujud hai tabhi typing effect chalao
if (el) {
  tick();
}

// Marquee safety check
const track = document.getElementById("marquee");
if (track) {
  track.innerHTML += track.innerHTML;
}

// Intersection Observer (Reveal animation)
const io = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) e.target.classList.add("in");
    });
  },
  { threshold: 0.15 },
);

document.querySelectorAll(".reveal").forEach((revealEl) => io.observe(revealEl));
    </script>
    <!-- ======================matrics=========================== -->
    <script>
      const counters = document.querySelectorAll(".counter");

      let started = false;

      function startCounter() {
        if (started) return;

        const section = document.querySelector(".stats-section");

        const top = section.getBoundingClientRect().top;

        if (top < window.innerHeight - 100) {
          started = true;

          counters.forEach((counter) => {
            const target = +counter.dataset.target;

            const suffix = counter.dataset.suffix;

            let count = 0;

            const speed = target / 120;

            function update() {
              count += speed;

              if (count < target) {
                counter.innerHTML = Math.floor(count) + suffix;

                requestAnimationFrame(update);
              } else {
                counter.innerHTML = target + suffix;
              }
            }

            update();
          });
        }
      }

      window.addEventListener("scroll", startCounter);

      window.addEventListener("load", startCounter);
    </script>
    <!-- =================core services===================== -->
<script>
   document.addEventListener("DOMContentLoaded", function () {
  const navItems = document.querySelectorAll('.service-nav-item');
  const showcaseImages = document.querySelectorAll('.showcase-img');
  const showcaseDescs = document.querySelectorAll('.showcase-desc');

  // Triggering on strict mouse clicks only
  navItems.forEach(item => {
    item.addEventListener('click', function () {
      
      // If the clicked item is already active, do nothing
      if (this.classList.contains('active')) return;

      const targetKey = this.getAttribute('data-target');
      const targetImg = document.getElementById('img-' + targetKey);
      const targetDesc = document.getElementById('desc-' + targetKey);

      if (targetImg && targetDesc) {
        // 1. Reset states across components
        navItems.forEach(nav => nav.classList.remove('active'));
        showcaseImages.forEach(img => img.classList.remove('active'));
        showcaseDescs.forEach(desc => desc.classList.remove('active'));

        // 2. Commit and set active state to targeted layers
        this.classList.add('active');
        targetImg.classList.add('active');
        targetDesc.classList.add('active');
      }
    });
  });
 });
</script>
<!-- timeline script -->
 <script>
  document.addEventListener("DOMContentLoaded", () => {
    const steps = document.querySelectorAll(".process-step");
    const progressLine = document.getElementById("lineProgress");

    function updateProgress() {
      const windowHeight = window.innerHeight;
      let activeIndex = 0;

      steps.forEach((step, index) => {
        const rect = step.getBoundingClientRect();
        // Calculates trigger when step crosses middle screen
        if (rect.top <= windowHeight * 0.55) {
          activeIndex = index;
        }
      });

      // Update active state classes for circles & text
      steps.forEach((step, idx) => {
        if (idx <= activeIndex) {
          step.classList.add("active");
        } else {
          step.classList.remove("active");
        }
      });

      // Calculate progress line fill percentage
      const totalSteps = steps.length - 1;
      const progressPercent = totalSteps > 0 ? (activeIndex / totalSteps) * 100 : 0;
      progressLine.style.height = `${progressPercent}%`;
    }

    // Smooth Scroll Request Animation Frame (60fps)
    let ticking = false;
    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          updateProgress();
          ticking = false;
        });
        ticking = true;
      }
    });

    // Run once on page load
    updateProgress();
  });
</script>

<!-- popup form script -->
 <script>
/*=========================================================
 DIGITAL MARKETING POPUP CONTROLLER
=========================================================*/

document.addEventListener("DOMContentLoaded", function () {

    const popup = document.getElementById("dmPopupModal");

    if (!popup) return;

    let autoPopupShown = false;
    let reopenTimer = null;

    /* =====================================================
       CHECK AUTO POPUP
    ===================================================== */
    function canShowAutoPopup() {
        return sessionStorage.getItem("dmFormSubmitted") !== "true";
    }


    /* =====================================================
       OPEN POPUP
       CTA + AUTO BOTH
    ===================================================== */
    window.openDmPopup = function () {
        popup.classList.add("active");
        document.body.style.overflow = "hidden";
    };


    /* =====================================================
       CLOSE POPUP
    ===================================================== */
    window.closeDmPopup = function () {

        popup.classList.remove("active");
        document.body.style.overflow = "";

        clearTimeout(reopenTimer);

        // Form submitted hai to auto reopen nahi
        if (!canShowAutoPopup()) return;

        // 15 sec baad reopen
        reopenTimer = setTimeout(function () {

            if (!popup.classList.contains("active")) {
                openDmPopup();
            }

        }, 80000);
    };


    /* =====================================================
       OUTSIDE CLICK
    ===================================================== */
    window.closeDmPopupOnOutside = function (e) {

        if (e.target === popup) {
            closeDmPopup();
        }

    };


    /* =====================================================
       ESCAPE
    ===================================================== */
    document.addEventListener("keydown", function (e) {

        if (
            e.key === "Escape" &&
            popup.classList.contains("active")
        ) {
            closeDmPopup();
        }

    });


    /* =====================================================
       AUTO POPUP - 5 SECOND
    ===================================================== */
    if (canShowAutoPopup()) {

        setTimeout(function () {

            if (
                canShowAutoPopup() &&
                !popup.classList.contains("active") &&
                !autoPopupShown
            ) {

                autoPopupShown = true;
                openDmPopup();

            }

        }, 40000);

    }


    /* =====================================================
       AUTO POPUP - 40% SCROLL
    ===================================================== */
    window.addEventListener("scroll", function () {

        if (!canShowAutoPopup()) return;

        if (autoPopupShown) return;

        const scrollTop = window.scrollY;

        const docHeight =
            document.documentElement.scrollHeight -
            window.innerHeight;

        if (docHeight <= 0) return;

        const scrollPercent =
            (scrollTop / docHeight) * 100;

        if (scrollPercent >= 40) {

            autoPopupShown = true;
            openDmPopup();

        }

    });


    /* =====================================================
       FORM SUBMIT
    ===================================================== */
    window.handleDmFormSubmit = function (e) {

        e.preventDefault();

        sessionStorage.setItem("dmFormSubmitted", "true");

        clearTimeout(reopenTimer);

        //alert("Thank you! Your request has been submitted.");

        popup.classList.remove("active");
        document.body.style.overflow = "";

        e.target.reset();

    };

});
</script>
<!-- ====================scroll kren pr hide menu -->
 <script>
  // Page scroll detect karke nav-toggle checkbox ko uncheck karega
  window.addEventListener('scroll', function() {
    var navToggle = document.getElementById('nav-toggle');
    if (navToggle && navToggle.checked) {
      navToggle.checked = false; // Scroll hote hi menu close ho jayega
    }
  });
</script>
  </body>
</html>