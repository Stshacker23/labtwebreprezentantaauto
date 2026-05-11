<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoElite — Reprezentanța Auto</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
</head>
<body>

<nav>
    <div class="nav-logo">⚙ AutoElite</div>
    <div class="nav-links">
        <a href="index.html" class="active">Acasă</a>
        <a href="pages/masinicuparcurs.html">Mașini cu parcurs</a>
        <a href="pages/service.html">Service</a>
        <a href="pages/contact.html">Contact</a>
    </div>
    <a href="#" id="cart-link" class="cart-btn">🛒 Coș (<span id="cart-count">0</span>)</a>
</nav>

<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">Reprezentanță Auto Premium</span>
        <h1 class="hero-title">Mașina visului tău<br>te așteaptă</h1>
        <p class="hero-subtitle">Automobile de calitate superioară și service profesionist în inima Chișinăului.</p>
        <div class="hero-cta">
            <a href="pages/masinicuparcurs.html" class="btn btn-primary">Mașini cu parcurs</a>
            <a href="pages/service.html" class="btn btn-outline">Servicii Auto</a>
        </div>
    </div>
    <div class="hero-badges">
        <div class="badge"><span class="badge-num">3+</span><span class="badge-label">Mărci premium</span></div>
        <div class="badge"><span class="badge-num">15+</span><span class="badge-label">Ani experiență</span></div>
        <div class="badge"><span class="badge-num">500+</span><span class="badge-label">Clienți mulțumiți</span></div>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Modelele noastre <span class="accent">noi</span></h2>
    <p class="section-sub">Descoperă gama noastră de automobile premium direct din showroom</p>
    <div class="filter-container">
        <label for="filter">Filtrează după marcă:</label>
        <select id="filter">
            <option value="all">Toate</option>
            <option value="BMW">BMW</option>
            <option value="Audi">Audi</option>
            <option value="Mercedes">Mercedes</option>
        </select>
    </div>
    <div class="car-container" id="car-container">
        <div class="car-card" data-marca="BMW">
            <div class="card-img-wrap"><img src="img/bmw.jpg" alt="BMW Seria 3"><span class="card-badge">Nou</span></div>
            <div class="card-body">
                <h3>BMW Seria 3</h3>
                <p class="price">45.000 €</p>
                <ul class="specs"><li>🔧 2.0L TwinPower Turbo</li><li>⚡ 184 CP</li><li>📅 2024</li></ul>
                <button class="btn btn-primary add-to-cart" data-name="BMW Seria 3" data-price="45000">Adaugă în coș</button>
            </div>
        </div>
        <div class="car-card" data-marca="Audi">
            <div class="card-img-wrap"><img src="img/audi.jpg" alt="Audi A4"><span class="card-badge">Popular</span></div>
            <div class="card-body">
                <h3>Audi A4</h3>
                <p class="price">42.500 €</p>
                <ul class="specs"><li>🔧 2.0L TFSI</li><li>⚡ 150 CP</li><li>📅 2024</li></ul>
                <button class="btn btn-primary add-to-cart" data-name="Audi A4" data-price="42500">Adaugă în coș</button>
            </div>
        </div>
        <div class="car-card" data-marca="Mercedes">
            <div class="card-img-wrap"><img src="img/mercedes.jpg" alt="Mercedes C-Class"><span class="card-badge">Recomandat</span></div>
            <div class="card-body">
                <h3>Mercedes C-Class</h3>
                <p class="price">47.000 €</p>
                <ul class="specs"><li>🔧 2.0L EQ Boost</li><li>⚡ 204 CP</li><li>📅 2024</li></ul>
                <button class="btn btn-primary add-to-cart" data-name="Mercedes C-Class" data-price="47000">Adaugă în coș</button>
            </div>
        </div>
    </div>
</section>

<section class="section why-us">
    <h2 class="section-title">De ce să alegi <span class="accent">AutoElite?</span></h2>
    <div class="features-grid">
        <div class="feature-card"><div class="feature-icon">🏆</div><h3>Calitate garantată</h3><p>Toate vehiculele sunt verificate tehnic și beneficiază de garanție extinsă.</p></div>
        <div class="feature-card"><div class="feature-icon">🔧</div><h3>Service autorizat</h3><p>Echipa noastră de mecanici certificați asigură întreținere profesională.</p></div>
        <div class="feature-card"><div class="feature-icon">💳</div><h3>Finanțare flexibilă</h3><p>Rate avantajoase și soluții de leasing adaptate nevoilor tale.</p></div>
        <div class="feature-card"><div class="feature-icon">📞</div><h3>Suport 24/7</h3><p>Suntem mereu disponibili pentru orice întrebare sau asistență.</p></div>
    </div>
</section>

<div id="cart-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>🛒 Coșul tău</h2>
        <div id="cart-items"></div>
        <div class="cart-total" id="cart-total"></div>
        <div id="order-form-wrap" style="display:none;margin-top:16px">
            <input id="order-name"  type="text"  placeholder="Numele tău *"       style="width:100%;padding:10px;margin-bottom:8px;background:#1a1a1a;border:1px solid #333;border-radius:6px;color:#e0e0e0">
            <input id="order-phone" type="tel"   placeholder="Număr de telefon *"  style="width:100%;padding:10px;margin-bottom:8px;background:#1a1a1a;border:1px solid #333;border-radius:6px;color:#e0e0e0">
            <input id="order-email" type="email" placeholder="Email (opțional)"    style="width:100%;padding:10px;margin-bottom:12px;background:#1a1a1a;border:1px solid #333;border-radius:6px;color:#e0e0e0">
        </div>
        <div id="order-status" style="display:none;margin-bottom:10px;font-weight:600"></div>
        <button id="checkout-btn" class="btn btn-primary">Finalizează comanda</button>
    </div>
</div>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-logo">⚙ AutoElite</span>
            <p>Reprezentanță auto de încredere în Chișinău, Moldova. Vânzări, service și consultanță auto din 2009.</p>
        </div>
        <div class="footer-links">
            <h4>Navigare</h4>
            <a href="index.html">Acasă</a>
            <a href="pages/masinicuparcurs.html">Mașini cu parcurs</a>
            <a href="pages/service.html">Service</a>
            <a href="pages/contact.html">Contact</a>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p>📍 Strada Exemplu 10, Chișinău</p>
            <p>📞 +373 600 00000</p>
            <p>✉️ contact@autoelite.md</p>
        </div>
    </div>
    <div class="footer-bottom"><p>© 2025 AutoElite. Toate drepturile rezervate.</p></div>
</footer>

<script src="js/cart.js"></script>
</body>
</html>
