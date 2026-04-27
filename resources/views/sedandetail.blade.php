<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Electric C-Class</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background: #0a0a0a;
  color: #fff;
  overflow-x: hidden;
}

.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    padding: 18px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;

    background: rgba(10, 10, 10, 0.4);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    border-bottom: 1px solid rgba(255,255,255,0.08);
    z-index: 1000;
    transition: 0.3s;
}

/* logo */
.logo {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 3px;
    color: #c0c0c0;
}

/* links */
.nav-links {
    display: flex;
    gap: 30px;
}

.nav-links a {
    position: relative;
    text-decoration: none;
    color: #ddd;
    font-weight: 500;
    transition: 0.3s;
    padding: 5px 0;
}

/* animated underline */
.nav-links a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0%;
    height: 2px;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    transition: 0.3s;
}

.nav-links a:hover {
    color: white;
}

.nav-links a:hover::after {
    width: 100%;
}

/* hamburger (mobile) */
.menu-toggle {
    display: none;
    font-size: 26px;
    cursor: pointer;
    color: white;
}

/* MOBILE */
@media (max-width: 768px) {

    .navbar {
        padding: 15px 20px;
    }

    .menu-toggle {
        display: block;
    }

    .nav-links {
        position: absolute;
        top: 70px;
        right: 20px;
        flex-direction: column;
        background: rgba(0,0,0,0.9);
        padding: 20px;
        border-radius: 12px;
        display: none;
        width: 180px;
    }

    .nav-links.show {
        display: flex;
    }
}


/* HERO */
.hero {
  height: 100vh;
  background: linear-gradient(120deg, #000, #111, #000);
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  position: relative;
}

.hero h1 {
  font-size: 3.5rem;
  letter-spacing: 2px;
  animation: fadeUp 1.5s ease forwards;
}

.hero p {
  margin-top: 20px;
  font-size: 1.2rem;
  max-width: 700px;
  color: #ccc;
  animation: fadeUp 2s ease forwards;
}

.hero button {
  margin-top: 40px;
  padding: 15px 35px;
  border: none;
  background: linear-gradient(90deg, #00c6ff, #0072ff);
  color: white;
  font-size: 1rem;
  cursor: pointer;
  border-radius: 30px;
  transition: 0.4s;
  animation: fadeUp 2.5s ease forwards;
}

.hero button:hover {
  transform: scale(1.1);
  box-shadow: 0 0 20px #00c6ff;
}

/* SECTION */
.section {
  padding: 100px 10%;
  text-align: center;
}

.section h2 {
  font-size: 2.5rem;
  margin-bottom: 20px;
}

.section p {
  color: #bbb;
  max-width: 800px;
  margin: auto;
  line-height: 1.6;
}

/* CARD GRID */
.features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  margin-top: 60px;
}

.card {
  background: #111;
  padding: 30px;
  border-radius: 15px;
  transition: 0.4s;
  position: relative;
  overflow: hidden;
}

.card::before {
  content: "";
  position: absolute;
  width: 200%;
  height: 200%;
  background: linear-gradient(45deg, transparent, #00c6ff, transparent);
  top: -50%;
  left: -50%;
  transform: rotate(25deg);
  opacity: 0;
  transition: 0.5s;
}

.card:hover::before {
  opacity: 0.2;
}

.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,198,255,0.2);
}

.card h3 {
  margin-bottom: 15px;
}

/* FOOTER */
.footer {
  padding: 40px;
  text-align: center;
  background: #000;
  color: #777;
}

/* ANIMATIONS */
@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(40px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* GLOWING LINE */
.glow {
  width: 200px;
  height: 4px;
  margin: 20px auto;
  background: linear-gradient(90deg, transparent, #00c6ff, transparent);
  animation: glowMove 3s infinite linear;
}

@keyframes glowMove {
  0% {transform: translateX(-100%);}
  100% {transform: translateX(100%);}
}

</style>
</head>

<body>

    <div class="navbar">
    <div class="logo">MERCEDES</div>

    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <div class="nav-links" id="navLinks">
        <a href="/">Home</a>
        <a href="/cars">Cars</a>
        <a href="/showroom">Showroom</a>
        <a href="/contact">Contact</a>
    </div>
</div>

<!-- HERO -->
<section class="hero">
  <h1>Reinventing the Midsize</h1>
  <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/6KK7EyoQViANJOoQsjdP3E/7bf211a7a310f2a99ebcbd0e6cf58946/2027-C-SEDAN-BEV-TIM-1-DR.jpg" alt="sedan">
  <div class="glow"></div>
  <p>
    A mesmerizing silhouette meets advanced electric architecture.
    Discover the all-new Electric C-Class Sedan.
  </p>
  <button>Watch World Premiere</button>
</section>

<!-- SECTION 1 -->
<section class="section">
  <h2>A Legacy of Innovation</h2>
  <p>
    The sportiest C-Class ever is now fully electric — blending elegance,
    thrilling performance, and cutting-edge technology into one seamless experience.
  </p>

  <div class="features">
    <div class="card">
      <h3>MBUX Hyperscreen</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/1AE97sHwDeWLqijFldoDTn/0d0a563eed4e6230cc0ffb10f65afe02/2027-C-SEDAN-BEV-LTG-02-DR.jpg" alt="">
      <p>Experience the stunning 39.1-inch digital interface powered by AI-driven personalization.</p>
    </div>

    <div class="card">
      <h3>Electric Performance</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/7LtpM94NtvZos8X6PSrpfm/10566bbade804d9ffc8c36befee445fa/2027-C-SEDAN-BEV-LTG-01-DR.jpg" alt="">
      <p>Instant torque, smooth acceleration, and next-gen electric engineering.</p>
    </div>

    <div class="card">
      <h3>Luxury Interior</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/6ERHLSSJZacC3wO4TyXB7E/7d874a62266239532bedf434215e0a04/2027-C-SEDAN-BEV-FMG-015-2UP-DR.jpg" alt="">
      <p>Flowing shapes and premium materials create a refined driving space.</p>
    </div>
  </div>
</section>

<!-- SECTION 2 -->
<section class="section">
  <h2>Engineered for Comfort</h2>
  <p>
    With AIRMATIC air suspension and an extended wheelbase, every journey
    becomes effortlessly smooth and spacious.
  </p>

  <div class="features">
    <div class="card">
      <h3>AIRMATIC Suspension</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/6XfsFMmKnY7Nn1ooN1NMUM/36d674b24ec38835c1477adc999bc2be/2027-C-SEDAN-BEV-FMG-002-2UP-DR.jpg" alt="">
      <p>Adaptive damping ensures ultimate ride comfort on every road.</p>
    </div>

    <div class="card">
      <h3>Extended Wheelbase</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/4RCnjitpAeEfD86tr9wMr6/d97895d636998433f854c99c9ca4f4b8/2027-C-SEDAN-BEV-FMG-008-2UP-DR.jpg" alt="">
      <p>More space, more comfort, perfect for long-distance travel.</p>
    </div>

    <div class="card">
      <h3>Coupe-Inspired Design</h3>
      <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/2GLcPOLlOmpfwipVnpxKTI/8e7eabe391d46d489e50b6f1db571b2f/2027-C-SEDAN-BEV-FMG-009-2UP-DR.jpg" alt="">
      <p>A bold silhouette blending sportiness with elegance.</p>
    </div>
  </div>
</section>

<!-- SECTION 3 -->
<section class="section">
  <h2>Future-Ready Charging</h2>
  <p>
    Built on an 800-volt architecture, enabling ultra-fast charging and extended range
    for fewer stops and more freedom.
  </p>
</section>

<!-- FOOTER -->
<div class="footer">
  <p>© 2026 Electric C-Class Concept | Designed for the Future</p>
</div>

</body>
</html>
