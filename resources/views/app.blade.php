<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="hgqGWeh38gPcBQuhPcYlM_Nf7D9NBDLc7ZBB3HEFc6U">

  <!-- Primary Meta Tags -->
  <title>Mohamed Reda Keshk — Full-Stack Developer | Laravel & Vue.js Portfolio</title>
  <meta name="description" content="Portfolio of Mohamed Reda Keshk (محمد رضا كشك). Full-Stack Developer with 2 years of experience building Laravel, PHP and Vue.js web apps, REST APIs, SaaS and ERP platforms. Available for freelance and full-time opportunities.">
  <meta name="keywords" content="Mohamed Reda Keshk, Mohamed Keshk, Keshk, كشك, محمد رضا كشك, Full-Stack Developer, Laravel Developer Egypt, PHP Developer, Vue.js, RESTful API, SaaS, Portfolio">
  <meta name="author" content="Mohamed Reda Keshk">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <link rel="canonical" href="https://keshk-portfolio.vercel.app/">

  <!-- JSON-LD: Person schema (tells Google exactly who you are) -->
  @verbatim
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Person",
    "name": "Mohamed Reda Keshk",
    "alternateName": ["Keshk", "كشك", "محمد كشك"],
    "url": "https://keshk-portfolio.vercel.app/",
    "image": "https://keshk-portfolio.vercel.app/assets/img/og-image-v2.jpg",
    "jobTitle": "Full-Stack Developer",
    "description": "Full-Stack Developer with 2 years of experience building Laravel, PHP and Vue.js web apps, REST APIs, SaaS and ERP platforms.",
    "knowsAbout": ["Laravel", "PHP", "Vue.js", "RESTful API", "SaaS", "ERP", "MySQL", "Full-Stack Development"],
    "nationality": "Egyptian",
    "sameAs": [
      "https://github.com/m7mdreda74",
      "https://keshk-portfolio.vercel.app/"
    ],
    "worksFor": {
      "@type": "Organization",
      "name": "Freelance"
    }
  }
  </script>

  <!-- JSON-LD: WebSite schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Mohamed Reda Keshk Portfolio",
    "alternateName": "Keshk Portfolio",
    "url": "https://keshk-portfolio.vercel.app/",
    "description": "Portfolio of Mohamed Reda Keshk. Full-Stack Developer with 2 years of experience building Laravel, PHP and Vue.js web apps, REST APIs, SaaS and ERP platforms.",
    "author": {
      "@type": "Person",
      "name": "Mohamed Reda Keshk"
    }
  }
  </script>
  @endverbatim



  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://keshk-portfolio.vercel.app/">
  <meta property="og:title" content="Mohamed Reda Keshk — Full-Stack Developer">
  <meta property="og:description" content="Full-Stack Developer with 2 years of experience building Laravel, PHP and Vue.js web apps, REST APIs, SaaS and ERP platforms.">
  <meta property="og:image" content="https://keshk-portfolio.vercel.app/assets/img/og-image-v2.jpg">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Mohamed Reda Keshk — Full-Stack Developer">
  <meta property="og:site_name" content="Mohamed Reda Keshk">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Mohamed Reda Keshk — Full-Stack Developer">
  <meta name="twitter:description" content="Full-Stack Developer with 2 years of experience building Laravel, PHP and Vue.js web apps, REST APIs, SaaS and ERP platforms.">
  <meta name="twitter:image" content="https://keshk-portfolio.vercel.app/assets/img/og-image-v2.jpg">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/smelt-logo.svg') }}" rel="icon">
  <link href="{{ asset('assets/img/smelt-logo.svg') }}" rel="apple-touch-icon">

  <!-- Preload hero image (LCP element) -->
  <link rel="preload" as="image" href="/assets/img/smelt-hero.svg">

  <!-- Preconnect for fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Non-render-blocking Google Fonts (preload + onload trick) -->
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>

  <!-- Critical CSS only (needed for first paint) -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,600&family=Space+Grotesk:wght@400;500;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

  <!-- Non-critical CSS → loaded async (not needed for first paint) -->
  <link rel="preload" as="style" href="{{ asset('assets/vendor/aos/aos.css') }}" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" as="style" href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" as="style" href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">

  @vite(['resources/js/app.js', 'resources/css/app.css'])
  <link href="{{ asset('assets/css/smelt.css') }}" rel="stylesheet">

  <style>
    /* Prevent white flash — dark background shows immediately */
    html, body { overflow-x: hidden !important; max-width: 100vw; background: #050505; }

    /* ── Static hero shown instantly before Vue loads ── */
    #static-hero {
      position: relative;
      min-height: 100vh;
      background: #050505;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }
    #static-hero .sh-content {
      position: relative;
      z-index: 2;
      color: #fff;
      padding: 20px;
    }
    #static-hero .sh-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 18px;
      border-radius: 999px;
      border: 1px solid rgba(229,192,121,.35);
      background: rgba(229,192,121,.08);
      color: #f4dfa8;
      font-size: 13px;
      margin-bottom: 20px;
    }
    #static-hero .sh-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #4ade80;
      box-shadow: 0 0 8px rgba(74,222,128,.7);
      animation: sh-blink 1.8s ease-in-out infinite;
    }
    #static-hero h1 {
      font-size: clamp(2rem, 5vw, 3.6rem);
      font-weight: 800;
      color: #fff !important;
      margin-bottom: 12px;
    }
    #static-hero h1 span { color: #f4dfa8; }
    #static-hero p {
      font-size: clamp(1rem, 2.5vw, 1.4rem);
      color: rgba(255,255,255,.7);
      margin-bottom: 30px;
    }
    #static-hero .sh-btns a {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 28px;
      border-radius: 50px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      margin: 6px;
    }
    #static-hero .sh-btn-primary {
      background: linear-gradient(135deg,#e5c079,#f4dfa8);
      color: #fff;
      box-shadow: 0 6px 24px rgba(229,192,121,.45);
    }
    #static-hero .sh-btn-outline {
      border: 1.5px solid rgba(229,192,121,.45);
      color: #f4dfa8;
      background: rgba(229,192,121,.06);
    }
    #static-hero .sh-tagline {
      font-size: 12px;
      color: rgba(255,255,255,.5);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }
    @keyframes sh-blink {
      0%, 100% { opacity: 1; }
      50%       { opacity: 0.3; }
    }
    /* Hide static hero once Vue mounts content */
    #app:not(:empty) ~ #static-hero { display: none; }

    @media (max-width: 575.98px) {
      #static-hero {
        min-height: 100svh;
        padding: 96px 16px 32px;
      }

      #static-hero .sh-content {
        width: 100%;
        padding: 0;
      }

      #static-hero h1 {
        font-size: clamp(1.9rem, 9vw, 2.7rem);
        line-height: 1.15;
        overflow-wrap: anywhere;
      }

      #static-hero h1 span {
        display: inline;
      }

      #static-hero .sh-tagline {
        font-size: 11px;
        line-height: 1.7;
        letter-spacing: 1px;
      }

      #static-hero .sh-btns {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        max-width: 320px;
        margin-inline: auto;
      }

      #static-hero .sh-btns a {
        justify-content: center;
        width: 100%;
        min-height: 48px;
        margin: 5px 0;
      }
    }
  </style>
</head>
<body class="index-page smelt">
  <div id="smelt-splash" aria-hidden="true"><img src="/assets/img/smelt-logo.svg" alt=""><div class="smelt-splash-word"><span>K</span><span>E</span><span>S</span><span>H</span><span>K</span></div><div class="smelt-splash-bar"><i></i></div><p>CODE THAT TURNS TO GOLD</p></div>
  <div id="smelt-progress"></div><canvas id="smelt-dust"></canvas><div id="smelt-cursor"></div>

  <div id="app"></div>

  <!-- ⚡ Static hero — visible INSTANTLY, replaced by Vue when ready -->
  <div id="static-hero" aria-hidden="true">
    <div class="sh-content">
      <div class="sh-badge">
        <span class="sh-dot"></span>
        Available for work
      </div>
      <h1>I'm <span>Mohamed Reda Keshk</span></h1>
      <p>A Full-Stack Developer</p>
      <p class="sh-tagline">Building Robust Systems · Clean APIs · Scalable Architectures</p>
      <div class="sh-btns">
        <a href="#about" class="sh-btn-primary"><i class="bi bi-person-lines-fill"></i> About Me</a>
        <a href="#contact" class="sh-btn-outline"><i class="bi bi-envelope-fill"></i> Hire Me</a>
      </div>
    </div>
  </div>

  <!-- Vendor JS — deferred -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}" defer></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}" defer></script>

  <script src="{{ asset('assets/js/smelt.js') }}" defer></script>
</body>
</html>
