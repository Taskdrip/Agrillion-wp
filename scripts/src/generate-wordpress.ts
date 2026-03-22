import { readFileSync, writeFileSync } from "fs";
import { resolve } from "path";

const logoPath = resolve(__dirname, "../../../attached_assets/file_00000000840472469dd27703b70ccc10_1774164461213.png");
const logo = readFileSync(logoPath).toString("base64");
const logoSrc = "data:image/png;base64," + logo;

const html = `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agrillion Global LLC - Global Agribusiness &amp; Commodity Trading</title>
  <meta name="description" content="Agrillion Global LLC is a premier agribusiness and commodity trading firm connecting premium suppliers with international buyers worldwide.">
  <meta property="og:title" content="Agrillion Global LLC">
  <meta property="og:description" content="Global Agribusiness, Commodity Trading &amp; Consultancy">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0e12; --card: #131820; --card2: #1a2030;
      --border: rgba(255,255,255,0.06);
      --primary: #22c55e; --primary-light: rgba(34,197,94,0.15);
      --accent: #d4a017; --accent-light: rgba(212,160,23,0.15);
      --text: #f1f5f9; --muted: #94a3b8;
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; }
    a { text-decoration: none; color: inherit; }
    img { max-width: 100%; display: block; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* NAV */
    nav { position: sticky; top: 0; z-index: 100; background: rgba(10,14,18,0.92); backdrop-filter: blur(16px); border-bottom: 1px solid var(--border); }
    .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 72px; }
    .nav-logo { display: flex; align-items: center; gap: 12px; }
    .nav-logo img { height: 52px; width: auto; object-fit: contain; }
    .nav-logo span { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; }
    .nav-logo .gold { color: var(--accent); }
    .nav-links { display: flex; gap: 32px; }
    .nav-links a { font-size: 0.875rem; font-weight: 500; color: var(--muted); transition: color .2s; }
    .nav-links a:hover { color: var(--accent); }
    .nav-cta { display: flex; gap: 12px; align-items: center; }
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all .2s; border: none; font-family: inherit; }
    .btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.2); color: var(--text); }
    .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
    .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 4px 20px rgba(34,197,94,.3); }
    .btn-primary:hover { background: #16a34a; transform: translateY(-1px); }
    .btn-accent { background: var(--accent); color: #0a0e12; font-weight: 700; }
    .btn-accent:hover { background: #b8860b; transform: translateY(-1px); }
    .btn-lg { padding: 14px 36px; font-size: 1rem; border-radius: 10px; }

    /* HERO */
    .hero { position: relative; padding: 128px 0 120px; text-align: center; overflow: hidden; }
    .hero-bg { position: absolute; inset: 0; background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(34,197,94,.12) 0%, transparent 70%), radial-gradient(ellipse 60% 40% at 80% 80%, rgba(212,160,23,.08) 0%, transparent 70%); }
    .hero-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 999px; background: var(--accent-light); border: 1px solid rgba(212,160,23,.3); color: var(--accent); font-size: 0.85rem; font-weight: 500; margin-bottom: 32px; }
    .hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2.8rem, 6vw, 5rem); font-weight: 700; line-height: 1.15; margin-bottom: 24px; }
    .gold-text { background: linear-gradient(135deg, #d4a017, #f5d060, #d4a017); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .hero p { font-size: 1.125rem; color: var(--muted); max-width: 640px; margin: 0 auto 40px; }
    .hero-btns { display: flex; flex-wrap: wrap; gap: 16px; justify-content: center; }

    /* ABOUT */
    .about { padding: 96px 0; background: var(--card); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
    .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .section-title { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 700; margin-bottom: 20px; }
    .gold-bar { width: 72px; height: 4px; background: var(--accent); border-radius: 2px; margin-bottom: 28px; }
    .about p { color: var(--muted); font-size: 1rem; line-height: 1.8; margin-bottom: 24px; }
    .about ul { list-style: none; display: flex; flex-direction: column; gap: 16px; }
    .about li { display: flex; align-items: flex-start; gap: 12px; color: var(--text); font-size: 0.95rem; }
    .check-icon { width: 22px; height: 22px; background: var(--primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px; }
    .check-icon svg { width: 12px; height: 12px; }
    .about-img { position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 32px 64px rgba(0,0,0,.5); border: 1px solid var(--border); }
    .about-img img { width: 100%; height: 480px; object-fit: cover; }

    /* SERVICES */
    .services { padding: 96px 0; }
    .section-header { text-align: center; margin-bottom: 60px; }
    .section-header h2 { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 700; margin-bottom: 12px; }
    .section-header p { color: var(--muted); max-width: 560px; margin: 0 auto; }
    .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; }
    .service-card { background: var(--card2); border: 1px solid var(--border); border-radius: 16px; padding: 36px 28px; transition: all .3s; }
    .service-card:hover { transform: translateY(-6px); border-color: rgba(34,197,94,.25); box-shadow: 0 20px 40px rgba(0,0,0,.4); }
    .service-icon { width: 56px; height: 56px; background: var(--primary-light); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; }
    .service-icon svg { width: 26px; height: 26px; }
    .service-card h3 { font-size: 1.05rem; font-weight: 600; margin-bottom: 12px; }
    .service-card p { color: var(--muted); font-size: 0.875rem; line-height: 1.7; }

    /* STATS */
    .stats { padding: 80px 0; background: linear-gradient(135deg, rgba(34,197,94,.05), rgba(212,160,23,.03)); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; text-align: center; }
    .stat-item h3 { font-family: 'Playfair Display', serif; font-size: 2.8rem; font-weight: 700; color: var(--accent); margin-bottom: 8px; }
    .stat-item p { color: var(--muted); font-size: 0.875rem; font-weight: 500; }

    /* COMMODITIES */
    .commodities { padding: 96px 0; }
    .commodity-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 20px; }
    .commodity-card { background: var(--card2); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; transition: all .3s; }
    .commodity-card:hover { transform: translateY(-4px); border-color: rgba(212,160,23,.3); box-shadow: 0 12px 32px rgba(0,0,0,.4); }
    .commodity-img { height: 150px; overflow: hidden; position: relative; }
    .commodity-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .commodity-card:hover .commodity-img img { transform: scale(1.06); }
    .commodity-body { padding: 18px; }
    .commodity-body h4 { font-weight: 600; margin-bottom: 6px; font-size: 0.95rem; }
    .commodity-body p { color: var(--muted); font-size: 0.78rem; margin-bottom: 12px; line-height: 1.5; }
    .commodity-price { display: inline-block; padding: 4px 10px; background: var(--primary-light); color: var(--primary); border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
    .commodity-origin { display: inline-block; padding: 3px 8px; background: var(--accent-light); color: var(--accent); border-radius: 5px; font-size: 0.7rem; font-weight: 500; margin-right: 6px; }

    /* CONTACT */
    .contact { padding: 96px 0; background: var(--card); border-top: 1px solid var(--border); }
    .contact-box { display: grid; grid-template-columns: 1fr 1.2fr; border-radius: 24px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 40px 80px rgba(0,0,0,.4); }
    .contact-info { background: linear-gradient(160deg, #16a34a 0%, #22c55e 100%); padding: 48px 40px; position: relative; overflow: hidden; }
    .contact-info::before { content: ''; position: absolute; top: -80px; right: -80px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,.08); }
    .contact-info h3 { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700; color: #fff; margin-bottom: 14px; position: relative; }
    .contact-info > p { color: rgba(255,255,255,.85); margin-bottom: 36px; font-size: 0.95rem; line-height: 1.7; position: relative; }
    .contact-detail { margin-bottom: 24px; position: relative; }
    .contact-detail strong { display: block; color: #fff; font-size: 0.8rem; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 6px; }
    .contact-detail span, .contact-detail a { color: rgba(255,255,255,.85); font-size: 0.95rem; line-height: 1.7; display: block; }
    .contact-detail a:hover { color: #fff; }
    .contact-form-wrap { background: var(--bg); padding: 48px 40px; }
    .contact-form-wrap h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; margin-bottom: 28px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 0.825rem; font-weight: 500; color: var(--muted); margin-bottom: 7px; }
    .form-group input, .form-group textarea { width: 100%; background: var(--card2); border: 1px solid var(--border); border-radius: 8px; padding: 12px 14px; color: var(--text); font-size: 0.9rem; font-family: inherit; outline: none; transition: border-color .2s; }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--primary); }
    .form-group textarea { min-height: 110px; resize: vertical; }
    .btn-submit { width: 100%; padding: 14px; background: var(--primary); color: #fff; border: none; border-radius: 10px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all .2s; font-family: inherit; }
    .btn-submit:hover { background: #16a34a; transform: translateY(-1px); }

    /* FOOTER */
    footer { background: #060910; border-top: 1px solid var(--border); padding: 56px 0 28px; }
    .footer-inner { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 48px; margin-bottom: 40px; }
    .footer-brand img { height: 52px; margin-bottom: 16px; }
    .footer-brand p { color: var(--muted); font-size: 0.875rem; max-width: 280px; line-height: 1.7; }
    .footer-links h4 { font-weight: 600; font-size: 0.875rem; margin-bottom: 18px; color: var(--text); }
    .footer-links a { display: block; color: var(--muted); font-size: 0.875rem; margin-bottom: 10px; transition: color .2s; }
    .footer-links a:hover { color: var(--accent); }
    .footer-bottom { border-top: 1px solid var(--border); padding-top: 24px; text-align: center; color: var(--muted); font-size: 0.8rem; }

    /* HAMBURGER */
    .hamburger { display: none; background: transparent; border: 1.5px solid rgba(255,255,255,.15); border-radius: 8px; padding: 8px 10px; cursor: pointer; color: var(--text); }
    .mobile-menu { display: none; position: fixed; inset: 0; background: var(--bg); z-index: 200; flex-direction: column; padding: 88px 24px 40px; gap: 4px; }
    .mobile-menu.open { display: flex; }
    .mobile-menu a { font-size: 1.15rem; font-weight: 600; padding: 16px 0; border-bottom: 1px solid var(--border); color: var(--text); }
    .close-btn { position: absolute; top: 20px; right: 20px; background: transparent; border: none; color: var(--text); font-size: 1.75rem; cursor: pointer; line-height: 1; }

    @media (max-width: 900px) {
      .about-grid { grid-template-columns: 1fr; }
      .about-img { display: none; }
      .contact-box { grid-template-columns: 1fr; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .footer-inner { grid-template-columns: 1fr; gap: 32px; }
      .nav-links, .nav-cta { display: none; }
      .hamburger { display: block; }
    }
    @media (max-width: 560px) {
      .hero { padding: 80px 0 72px; }
      .form-row { grid-template-columns: 1fr; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<nav>
  <div class="container">
    <div class="nav-inner">
      <a href="#" class="nav-logo">
        <img src="${logoSrc}" alt="Agrillion Global Logo">
        <span>Agrillion <span class="gold">Global</span></span>
      </a>
      <div class="nav-links">
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#commodities">Commodities</a>
        <a href="#contact">Contact</a>
      </div>
      <div class="nav-cta">
        <a href="#contact" class="btn btn-outline">Partner With Us</a>
        <a href="#contact" class="btn btn-accent">Get a Quote</a>
      </div>
      <button class="hamburger" onclick="document.getElementById('mobileMenu').classList.toggle('open')" aria-label="Menu">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
    </div>
  </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <button class="close-btn" onclick="document.getElementById('mobileMenu').classList.remove('open')">&times;</button>
  <a href="#about" onclick="document.getElementById('mobileMenu').classList.remove('open')">About</a>
  <a href="#services" onclick="document.getElementById('mobileMenu').classList.remove('open')">Services</a>
  <a href="#commodities" onclick="document.getElementById('mobileMenu').classList.remove('open')">Commodities</a>
  <a href="#contact" onclick="document.getElementById('mobileMenu').classList.remove('open')">Contact</a>
  <a href="#contact" class="btn btn-accent" style="margin-top:20px;text-align:center;" onclick="document.getElementById('mobileMenu').classList.remove('open')">Get a Quote</a>
</div>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="hero-badge">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
      Global Agricultural Trade
    </div>
    <h1>Connecting the World's<br><span class="gold-text">Finest Commodities</span></h1>
    <p>Agrillion Global connects premium suppliers with international buyers. We specialize in sourcing, trading, and importing high-quality agricultural products worldwide.</p>
    <div class="hero-btns">
      <a href="#commodities" class="btn btn-primary btn-lg">
        Explore Commodities
        <svg style="margin-left:8px" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
      <a href="#contact" class="btn btn-outline btn-lg">Partner With Us</a>
    </div>
  </div>
</section>

<section id="about" class="about">
  <div class="container">
    <div class="about-grid">
      <div>
        <h2 class="section-title">Who We Are</h2>
        <div class="gold-bar"></div>
        <p>Agrillion Global LLC is a premier agribusiness and commodity trading firm. We bridge the gap between rich agricultural origins and the global market, ensuring quality, transparency, and sustainable practices at every step.</p>
        <ul>
          <li><div class="check-icon"><svg fill="none" stroke="#22c55e" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>Extensive network of verified global suppliers</span></li>
          <li><div class="check-icon"><svg fill="none" stroke="#22c55e" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>Rigorous quality control and assurance</span></li>
          <li><div class="check-icon"><svg fill="none" stroke="#22c55e" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>End-to-end logistics and supply chain management</span></li>
          <li><div class="check-icon"><svg fill="none" stroke="#22c55e" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>Market intelligence and strategic consultancy</span></li>
          <li><div class="check-icon"><svg fill="none" stroke="#22c55e" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>Smart Agritech solutions for modern, precision and mechanized farming</span></li>
        </ul>
      </div>
      <div class="about-img">
        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80" alt="Agriculture Field" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section id="services" class="services">
  <div class="container">
    <div class="section-header">
      <h2>Our Expertise</h2>
      <p>Comprehensive solutions for the global agricultural supply chain.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon"><svg fill="none" stroke="#22c55e" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
        <h3>Commodity Trading</h3>
        <p>Sourcing and supplying premium cocoa, cashew, sesame, ginger, and palm oil at competitive market rates.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><svg fill="none" stroke="#22c55e" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <h3>Import &amp; Export</h3>
        <p>Seamless cross-border logistics, customs clearance, documentation, and international freight forwarding.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><svg fill="none" stroke="#22c55e" stroke-width="1.5" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
        <h3>Procurement &amp; Sourcing</h3>
        <p>Custom procurement solutions tailored to your specific requirements, quality standards, and budget.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><svg fill="none" stroke="#22c55e" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></div>
        <h3>Consultancy</h3>
        <p>Strategic market insights, agribusiness advisory, trade intelligence, and investment consultation.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><svg fill="none" stroke="#22c55e" stroke-width="1.5" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div>
        <h3>Agritech Solutions</h3>
        <p>Smart technology solutions for modern, precision and mechanized farming operations across global markets.</p>
      </div>
    </div>
  </div>
</section>

<section class="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item"><h3>40+</h3><p>Countries Served</p></div>
      <div class="stat-item"><h3>500+</h3><p>Verified Partners</p></div>
      <div class="stat-item"><h3>10K+</h3><p>Metric Tons Traded</p></div>
      <div class="stat-item"><h3>15+</h3><p>Years Experience</p></div>
    </div>
  </div>
</section>

<section id="commodities" class="commodities">
  <div class="container">
    <div class="section-header">
      <h2>Our Commodities</h2>
      <p>Premium agricultural products sourced from verified suppliers across Africa and Asia.</p>
    </div>
    <div class="commodity-grid">
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1614082242765-7c98ca0f3df3?auto=format&fit=crop&w=600&q=80" alt="Cocoa Beans" loading="lazy"></div>
        <div class="commodity-body"><h4>Cocoa Beans</h4><p>Premium grade, fermented &amp; sun-dried. Ivory Coast origin.</p><span class="commodity-origin">Ivory Coast</span><span class="commodity-price">$3,200&ndash;$3,500/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1598215682855-46747201c137?auto=format&fit=crop&w=600&q=80" alt="Cashew Nuts" loading="lazy"></div>
        <div class="commodity-body"><h4>Raw Cashew Nuts</h4><p>Grade A, moisture below 9%. Nigeria &amp; Benin origin.</p><span class="commodity-origin">Nigeria</span><span class="commodity-price">$1,800&ndash;$2,100/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1606757523956-62b87e2213e4?auto=format&fit=crop&w=600&q=80" alt="Sesame Seeds" loading="lazy"></div>
        <div class="commodity-body"><h4>Sesame Seeds</h4><p>99.97% purity, natural &amp; hulled. Sudan origin.</p><span class="commodity-origin">Sudan</span><span class="commodity-price">$1,400&ndash;$1,600/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1599940778173-e28ac29b79b8?auto=format&fit=crop&w=600&q=80" alt="Ginger Root" loading="lazy"></div>
        <div class="commodity-body"><h4>Ginger Root</h4><p>Fresh &amp; dried, high essential oils. Nigeria origin.</p><span class="commodity-origin">Nigeria</span><span class="commodity-price">$900&ndash;$1,200/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1620706857370-e1b9770e8bb1?auto=format&fit=crop&w=600&q=80" alt="Crude Palm Oil" loading="lazy"></div>
        <div class="commodity-body"><h4>Crude Palm Oil</h4><p>Grade A, FFA below 5%. Malaysia origin.</p><span class="commodity-origin">Malaysia</span><span class="commodity-price">$1,100&ndash;$1,300/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1599909631544-1ea58a9e0c76?auto=format&fit=crop&w=600&q=80" alt="Black Pepper" loading="lazy"></div>
        <div class="commodity-body"><h4>Black Pepper</h4><p>Vietnam is the largest exporter, followed by India and Brazil, dominating the global spice trade.</p><span class="commodity-origin">Vietnam</span><span class="commodity-price">$4,500&ndash;$5,200/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1601648764658-cf37e8c89b70?auto=format&fit=crop&w=600&q=80" alt="Chili Red Pepper" loading="lazy"></div>
        <div class="commodity-body"><h4>Chili / Red Pepper</h4><p>Widely traded due to high demand for heat and color in global cuisine, particularly from India.</p><span class="commodity-origin">India</span><span class="commodity-price">$2,000&ndash;$2,500/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=600&q=80" alt="Turmeric" loading="lazy"></div>
        <div class="commodity-body"><h4>Turmeric</h4><p>India is the dominant producer and exporter for its culinary and health-related uses worldwide.</p><span class="commodity-origin">India</span><span class="commodity-price">$1,600&ndash;$2,000/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1543218024-57a70143c369?auto=format&fit=crop&w=600&q=80" alt="Cinnamon Cassia" loading="lazy"></div>
        <div class="commodity-body"><h4>Cinnamon / Cassia</h4><p>Extensively traded for food and beverage manufacturing, with Indonesia and Sri Lanka as major sources.</p><span class="commodity-origin">Indonesia</span><span class="commodity-price">$2,800&ndash;$3,500/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1638440163297-a1e10e80e2c3?auto=format&fit=crop&w=600&q=80" alt="Cardamom" loading="lazy"></div>
        <div class="commodity-body"><h4>Cardamom</h4><p>A high-value commodity, with India leading in production of this premium spice.</p><span class="commodity-origin">India</span><span class="commodity-price">$15,000&ndash;$20,000/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1585412730-4bda7d9b0e41?auto=format&fit=crop&w=600&q=80" alt="Cumin Seeds" loading="lazy"></div>
        <div class="commodity-body"><h4>Cumin Seeds</h4><p>Key ingredient in international food manufacturing and global seasoning industries.</p><span class="commodity-origin">India</span><span class="commodity-price">$2,500&ndash;$3,000/MT</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1593640408182-31c228b007a3?auto=format&fit=crop&w=600&q=80" alt="Saffron" loading="lazy"></div>
        <div class="commodity-body"><h4>Saffron</h4><p>One of the most expensive traded spices in the world. Premium sourced from Iran and Kashmir.</p><span class="commodity-origin">Iran / Kashmir</span><span class="commodity-price">$2,500&ndash;$3,200/kg</span></div>
      </div>
      <div class="commodity-card">
        <div class="commodity-img"><img src="https://images.unsplash.com/photo-1578622850278-e2da9e3c90b6?auto=format&fit=crop&w=600&q=80" alt="Vanilla" loading="lazy"></div>
        <div class="commodity-body"><h4>Vanilla</h4><p>One of the most expensive traded spices globally. Premium beans from Madagascar and Indonesia.</p><span class="commodity-origin">Madagascar</span><span class="commodity-price">$400&ndash;$650/kg</span></div>
      </div>
    </div>
    <div style="text-align:center;margin-top:48px;">
      <a href="#contact" class="btn btn-accent btn-lg">Request a Quote</a>
    </div>
  </div>
</section>

<section id="contact" class="contact">
  <div class="container">
    <div class="section-header">
      <h2>Get In Touch</h2>
      <p>Ready to source premium commodities or expand your global reach?</p>
    </div>
    <div class="contact-box">
      <div class="contact-info">
        <h3>Partner With Us</h3>
        <p>Our team of commodity trading experts is ready to help you source, procure and trade agricultural products at the best global rates.</p>
        <div class="contact-detail">
          <strong>Headquarters</strong>
          <span>312 W 2nd St, Casper,<br>Wyoming 82601, USA</span>
        </div>
        <div class="contact-detail">
          <strong>Phone</strong>
          <a href="tel:+13072434047">+1 (307) 243-4047</a>
        </div>
        <div class="contact-detail">
          <strong>Email</strong>
          <a href="mailto:info@agrillionglobal.com">info@agrillionglobal.com</a>
          <a href="mailto:support@agrillionglobal.com">support@agrillionglobal.com</a>
        </div>
      </div>
      <div class="contact-form-wrap">
        <h3>Send Us a Message</h3>
        <form id="contactForm" onsubmit="handleFormSubmit(event)">
          <div class="form-row">
            <div class="form-group"><label>Full Name *</label><input type="text" name="name" placeholder="John Doe" required></div>
            <div class="form-group"><label>Company</label><input type="text" name="company" placeholder="Company Ltd"></div>
          </div>
          <div class="form-group"><label>Email Address *</label><input type="email" name="email" placeholder="john@example.com" required></div>
          <div class="form-group"><label>Subject</label><input type="text" name="subject" placeholder="Inquiry about Cocoa Beans"></div>
          <div class="form-group"><label>Message *</label><textarea name="message" placeholder="How can we help you?" required></textarea></div>
          <button type="submit" class="btn-submit" id="submitBtn">Send Message</button>
          <p id="formSuccess" style="display:none;margin-top:14px;color:#22c55e;font-weight:500;font-size:.95rem;">&#10003; Message sent! We will get back to you shortly.</p>
        </form>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">
        <img src="${logoSrc}" alt="Agrillion Global">
        <p>Connecting the world&rsquo;s finest agricultural commodities with global buyers and partners since 2010.</p>
      </div>
      <div class="footer-links">
        <h4>Company</h4>
        <a href="#about">About Us</a>
        <a href="#services">Services</a>
        <a href="#commodities">Commodities</a>
        <a href="#contact">Contact</a>
      </div>
      <div class="footer-links">
        <h4>Contact Us</h4>
        <a href="#">312 W 2nd St, Casper, WY 82601</a>
        <a href="tel:+13072434047">+1 (307) 243-4047</a>
        <a href="mailto:info@agrillionglobal.com">info@agrillionglobal.com</a>
        <a href="mailto:support@agrillionglobal.com">support@agrillionglobal.com</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Agrillion Global LLC. All rights reserved. &nbsp;&bull;&nbsp; 312 W 2nd St, Casper, Wyoming 82601, USA</p>
    </div>
  </div>
</footer>

<script>
function handleFormSubmit(e) {
  e.preventDefault();
  var btn = document.getElementById('submitBtn');
  var success = document.getElementById('formSuccess');
  btn.textContent = 'Sending\u2026';
  btn.disabled = true;
  setTimeout(function() {
    btn.style.display = 'none';
    success.style.display = 'block';
    document.getElementById('contactForm').reset();
  }, 1000);
}
document.querySelectorAll('a[href^="#"]').forEach(function(a) {
  a.addEventListener('click', function(e) {
    var id = this.getAttribute('href');
    if (id === '#') return;
    var target = document.querySelector(id);
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
  });
});
</script>
</body>
</html>`;

writeFileSync('/home/runner/workspace/agrillion-global-wordpress.html', html);
const size = html.length;
console.log('File written. Size:', (size / 1024).toFixed(0), 'KB');
