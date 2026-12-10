
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MDA91 - Selected Works Portfolio</title>

<style>
:root {
  --gradient-brand: linear-gradient(135deg,#ff5f8f 0%,#ff4d94 20%,#d946ef 50%,#8b5cf6 75%,#6366f1 100%);
}

*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif}

.portfolio-section{
  position:relative;
  isolation:isolate;
  overflow:hidden;
  padding:80px 5%;
  background:linear-gradient(135deg,#faf8ff,#f0f8ff,#fff5fa);
  color:#171525;
}

.portfolio-section:before,
.portfolio-section:after{
  content:"";
  position:absolute;
  z-index:-1;
  width:500px;
  height:600px;
  pointer-events:none;
  opacity:.65;
  background:
    repeating-linear-gradient(0deg,transparent 0 27px,#d946ef55 28px,transparent 30px),
    repeating-linear-gradient(90deg,transparent 0 27px,#8b5cf655 28px,transparent 30px);
  mask-image:radial-gradient(ellipse,black 10%,transparent 70%);
}
.portfolio-section:before{
  top:-100px;
  right:-100px;
  border-radius:45%;
  transform:perspective(350px) rotateY(-25deg) rotateZ(-20deg);
}
.portfolio-section:after{
  bottom:-180px;
  left:-160px;
  transform:perspective(300px) rotateY(25deg) rotateZ(20deg);
}

.portfolio-heading{text-align:center;margin-bottom:45px}
.portfolio-heading span{
  display:inline-block;
  background:var(--gradient-brand);
  -webkit-background-clip:text;
  background-clip:text;
  color:transparent;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:3px;
  font-size:13px;
}
.portfolio-heading h2{
  font-size:clamp(32px,4vw,52px);
  margin:14px 0;
  background:var(--gradient-brand);
  -webkit-background-clip:text;
  background-clip:text;
  color:transparent;
}
.portfolio-heading p{color:#69697c;line-height:1.7}

.portfolio-grid{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:24px;
  max-width:1400px;
  margin:auto;
}

.portfolio-item{
  height:426px;
  position:relative;
  overflow:hidden;
  border-radius:20px;
  background:#e9e6f7;
  border:1px solid #e2d8f8;
  isolation:isolate;
  text-decoration:none;
  box-shadow:0 8px 25px rgba(48,38,100,.08);
  transition:transform .35s,box-shadow .35s,border-color .35s;
}

.portfolio-item img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  transition:transform .6s;
}

.portfolio-item:before{
  content:"";
  position:absolute;
  inset:0;
  z-index:1;
  background:var(--gradient-brand);
  opacity:.25;
  transition:opacity .4s;
  pointer-events:none;
}

.portfolio-item:after{
  content:"";
  position:absolute;
  inset:35% 0 0;
  z-index:1;
  background:linear-gradient(transparent,rgba(20,18,40,.88));
  pointer-events:none;
}

.portfolio-item h3{
  position:absolute;
  z-index:2;
  bottom:22px;
  left:22px;
  right:18px;
  margin:0;
  color:#fff;
  font-size:22px;
  line-height:1.4;
}

.portfolio-item small{
  display:block;
  color:#f5d8ff;
  font-size:11px;
  margin-bottom:8px;
  text-transform:uppercase;
  letter-spacing:1.8px;
}

.portfolio-item:hover{
  transform:translateY(-6px);
  border-color:#d946ef;
  box-shadow:0 18px 35px rgba(217,70,239,.2);
}
.portfolio-item:hover img{transform:scale(1.07)}
.portfolio-item:hover:before{opacity:.48}

@media(max-width:900px){
  .portfolio-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .portfolio-item{height:320px}
}
@media(max-width:560px){
  .portfolio-section{padding:55px 18px}
  .portfolio-grid{grid-template-columns:1fr;gap:18px}
  .portfolio-item{height:300px}
  .portfolio-item h3{font-size:21px}
  .portfolio-section:before{right:-280px;opacity:.4}
}
</style>
</head>

<body>

<section class="portfolio-section" id="portfolio">
  <div class="portfolio-heading">
    <span>Creative Work • Digital Experiences</span>
    <h2>Selected Works &amp; Projects</h2>
    <p>Creative design, smart development and digital marketing that make brands stand out.</p>
  </div>

  <div class="portfolio-grid">

    <a class="portfolio-item" href="#portfolio" aria-label="Brand Identity">
      <img src="https://images.unsplash.com/photo-1634942536790-2534db3a2e4e?auto=format&fit=crop&w=800&q=80" alt="Brand identity design" loading="lazy">
      <h3><small>01 / Branding</small>Brand Identity</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Website Design">
      <img src="https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=800&q=80" alt="Website design" loading="lazy">
      <h3><small>02 / Web Design</small>Website Design</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Social Media Creatives">
      <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=800&q=80" alt="Social media marketing creatives" loading="lazy">
      <h3><small>03 / Social Media</small>Social Media Creatives</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="UI UX Design">
      <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80" alt="UI UX interface design" loading="lazy">
      <h3><small>04 / User Experience</small>UI/UX Design</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Video Editing">
      <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=800&q=80" alt="Video production and editing" loading="lazy">
      <h3><small>05 / Video</small>Video Editing</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Digital Marketing">
      <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Digital marketing analytics" loading="lazy">
      <h3><small>06 / Marketing</small>Digital Marketing</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Landing Pages">
      <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80" alt="Frontend development workspace" loading="lazy">
      <h3><small>07 / Development</small>Landing Pages</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Logo Design">
      <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&w=800&q=80" alt="Graphic design" loading="lazy">
      <h3><small>08 / Graphic Design</small>Logo Design</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Advertising Creatives">
      <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=800&q=80" alt="Advertising creatives" loading="lazy">
      <h3><small>09 / Advertising</small>Ad Creatives</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Frontend Development">
      <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80" alt="Web development team" loading="lazy">
      <h3><small>10 / Coding</small>Frontend Development</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Marketing Campaigns">
      <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80" alt="Marketing strategy planning" loading="lazy">
      <h3><small>11 / Strategy</small>Marketing Campaigns</h3>
    </a>

    <a class="portfolio-item" href="#portfolio" aria-label="Motion Graphics">
      <img src="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=800&q=80" alt="Creative visual project" loading="lazy">
      <h3><small>12 / Creative</small>Motion &amp; Visuals</h3>
    </a>

  </div>
</section>

</body>
</html>
