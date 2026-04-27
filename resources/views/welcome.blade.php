<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mercedes Showroom</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

/* Background */
body {
    background: #0a0a0a;
    color: white;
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

/* Profile Dropdown */
.profile-dropdown {
    position: relative;
}

.profile-trigger {
    background: linear-gradient(135deg, #c0c0c0 0%, #a0a0a0 100%);
    border: none;
    padding: 8px 16px;
    border-radius: 20px;
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-trigger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(192, 192, 192, 0.3);
}

.profile-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: rgba(20, 20, 20, 0.95);
    border: 1px solid rgba(192, 192, 192, 0.2);
    border-radius: 12px;
    min-width: 200px;
    margin-top: 10px;
    display: none;
    z-index: 1001;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
}

.profile-menu.show {
    display: block;
}

.profile-menu a,
.profile-menu form {
    display: block;
    padding: 12px 16px;
    color: #c0c0c0;
    text-decoration: none;
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.profile-menu a:hover,
.profile-menu form:hover {
    background: rgba(192, 192, 192, 0.1);
    color: #ffffff;
}

.profile-menu a:last-child,
.profile-menu form:last-child {
    border-bottom: none;
}

.profile-menu form {
    padding: 0;
}

.profile-menu form button {
    width: 100%;
    background: transparent;
    border: none;
    padding: 12px 16px;
    color: #ff6b6b;
    text-align: left;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.profile-menu form button:hover {
    background: rgba(255, 107, 107, 0.1);
}

.profile-info {
    padding: 12px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    font-size: 12px;
    color: #888;
}

.profile-info strong {
    color: #c0c0c0;
    display: block;
    margin-bottom: 3px;
}

.auth-buttons {
    display: flex;
    gap: 10px;
}

.auth-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.login-btn {
    background: transparent;
    color: #c0c0c0;
    border: 1px solid #c0c0c0;
}

.login-btn:hover {
    background: rgba(192, 192, 192, 0.1);
    color: #ffffff;
}

.register-btn {
    background: linear-gradient(135deg, #c0c0c0 0%, #a0a0a0 100%);
    color: #000;
}

.register-btn:hover {
    transform: translateY(-2px);
}

/* Success Message */
.success-notification {
    position: fixed;
    top: 80px;
    right: 20px;
    background: rgba(76, 175, 80, 0.15);
    border-left: 4px solid #4caf50;
    color: #4caf50;
    padding: 15px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    z-index: 999;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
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

    .profile-menu {
        right: -20px;
    }

    .auth-buttons {
        flex-direction: column;
        gap: 8px;
    }

    .auth-btn {
        width: 100%;
        text-align: center;
    }
}

/* HERO */
.hero {
    height: 100vh;
    background: url('/images/hero.jpg') center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.6);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.hero h1 {
    font-size: 64px;
    font-weight: 700;
}

.hero p {
    font-size: 18px;
    margin-top: 10px;
    color: #ccc;
}

.btn {
    margin-top: 25px;
    padding: 12px 28px;
    border: none;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    color: black;
    font-weight: 600;
    cursor: pointer;
    border-radius: 30px;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

.more{
    margin-top: 15px;
    padding: 10px 20px;
    border: none;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    color: black;
    font-weight: 600;
    cursor: pointer;
    border-radius: 25px;
    transition: 0.3s;
}

/* CARS */
.cars {
    padding: 100px 60px;
    text-align: center;
}

.cars h2 {
    font-size: 36px;
    margin-bottom: 40px;
}

.car-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.car-card {
    background: #141414;
    border-radius: 16px;
    overflow: hidden;
    transition: 0.4s;
    border: 1px solid rgba(255,255,255,0.05);
}

.car-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(255,255,255,0.08);
}

.car-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.car-card h3 {
    padding: 15px;
    font-size: 18px;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 30px;
    background: #050505;
    color: #777;
    border-top: 1px solid rgba(255,255,255,0.1);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .navbar {
        padding: 15px 20px;
    }

    .nav-links {
        display: none;
    }

    .hero h1 {
        font-size: 40px;
    }

    .cars {
        padding: 60px 20px;
    }
}

/* SPOTLIGHT SECTION */
.spotlight{
    padding: 100px 60px;
    text-align: center;
    background: #0a0a0a;
}

.spotlight h2{
    font-size: 36px;
    margin-bottom: 10px;
    color: #fff;
}

.spotlight .sub{
    color: #aaa;
    margin-bottom: 40px;
    font-size: 15px;
}

.spot-grid{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.spot-card{
    background: #141414;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.05);
    transition: 0.3s;
    text-align: left;
}

.spot-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(255,255,255,0.08);
}

.spot-card img{
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.spot-card h3{
    padding: 15px 15px 5px 15px;
    font-size: 18px;
    color: #fff;
}

.spot-card p{
    padding: 0 15px 20px 15px;
    font-size: 13px;
    color: #aaa;
    line-height: 1.5;
}

/* RESPONSIVE FIX */
@media (max-width: 768px){

    .spotlight{
        padding: 60px 20px;
    }

    .spotlight h2{
        font-size: 28px;
    }

    .spot-card img{
        height: 160px;
    }
}
/* FUTURE SECTION */
.future{
    padding: 100px 60px;
    background: #0a0a0a;
}

.future h2{
    font-size: 36px;
    text-align: center;
}

.future .sub{
    text-align: center;
    color: #aaa;
    margin-top: 8px;
    margin-bottom: 40px;
}

.future-card{
    display: flex;
    gap: 40px;
    align-items: center;
    background: #141414;
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 16px;
    overflow: hidden;
}

.future-text{
    flex: 1;
    padding: 40px;
}

.future-text .tag{
    font-size: 12px;
    letter-spacing: 2px;
    color: silver;
}

.future-text h3{
    font-size: 28px;
    margin: 15px 0;
}

.future-text p{
    color: #aaa;
    line-height: 1.6;
    font-size: 14px;
}

.future-btn{
    margin-top: 20px;
    padding: 10px 22px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    cursor: pointer;
    font-weight: 600;
}

.future-img{
    flex: 1;
}

.future-img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* RESPONSIVE */
@media(max-width: 768px){
    .future{
        padding: 60px 20px;
    }

    .future-card{
        flex-direction: column;
    }

    .future-text{
        padding: 25px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">MERCEDES</div>

    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <div class="nav-links" id="navLinks">
        <a href="/showroom" style="margin-left: 50px;">Showroom</a>
        <a href="/cars">Cars</a>
        <a href="/contact">Contact</a>

        @auth
            <div class="profile-dropdown" style="margin-top: 15px;">
                <div class="profile-menu" id="profileMenu">
                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        {{ auth()->user()->email }}
                    </div>
                    <a href="{{ route('profile.show') }}">👤 My Profile</a>
                    <a href="/admin/dashboard">📊 Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">🚪 Logout</button>
                    </form>
                </div>
            </div>
        @else

        @endauth
    </div>

    @auth
        <div class="profile-dropdown" style="margin-left: auto;">
            <button class="profile-trigger" onclick="toggleProfileMenu()">
                👤 {{ auth()->user()->name }}
                <span>▼</span>
            </button>
            <div class="profile-menu" id="profileMenu">
                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    {{ auth()->user()->email }}
                </div>
                <a href="{{ route('profile.show') }}">👤 My Profile</a>
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/dashboard">📊 Admin Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">🚪 Logout</button>
                </form>
            </div>
        </div>
    @else
        <div class="auth-buttons">
            <a href="{{ route('login') }}" class="auth-btn login-btn">Sign In</a>
            <a href="{{ route('register') }}" class="auth-btn register-btn">Register</a>
        </div>
    @endauth
</div>

@if (session('success'))
    <div class="success-notification">
        ✓ {{ session('success') }}
    </div>
@endif

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h1>Drive the Future</h1>
        <p>Luxury. Performance. Innovation. Experience the world of Mercedes Benz.</p>
        <a href="/cars"><button class="btn">Explore Models</button></a>
    </div>
</div>

<!-- CARS -->
<section class="cars" id="cars">
    <h2>Latest Models</h2>

    <div class="car-grid">

        @forelse($cars as $car)

            <div class="car-card">

                <img src="{{ $car->image ?? 'https://via.placeholder.com/400' }}" alt="{{ $car->name }}">

                <h3>{{ $car->name }}</h3>

                <p style="color:#aaa; font-size:13px; padding:0 15px;">
                    {{ $car->description }}
                </p>

                <button class="more">View Details</button>

            </div>

        @empty

            <p style="color:#aaa;">No cars available yet.</p>

        @endforelse

    </div>
</section>

<!-- SPOTLIGHT SECTION -->
<section class="spotlight">

    <h2>In The Spotlight</h2>
    <p class="sub">Discover Mercedes-Benz</p>

    <div class="spot-grid">

        <div class="spot-card">
            <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/20ltH4E10QEvhi6b7nt1TX/1bdfab31d1758352b257b3563ea3f2cf/Homepage_SPOTLIGHT_Compare-L.png" alt="">
            <h3>Compare Vehicles</h3>
            <p>Compare Mercedes-Benz vehicles side by side to discover the best luxury vehicle for you.</p>
        </div>

        <div class="spot-card">
            <img src="https://www.mbusa.com/content/dam/mb-nafta/us/Homepage/2023/ice-spotlight/ICE-3-SPOTLIGHT-002-Updated-XL.jpg" alt="">
            <h3>Mercedes-Benz App</h3>
            <p>Find remote connection, location tracking, and vehicle maintenance in our vehicle app.</p>
        </div>

        <div class="spot-card">
            <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/2s5TCGgbRlu3mHWxab5gaA/7f64a24ace584e4dcd40187466f1bca7/Homepage_SPOTLIGHT_FAQs.png" alt="">
            <h3>Customer Service FAQs</h3>
            <p>Find recall information, maintenance help, and Mercedes me support.</p>
        </div>

    </div>

</section>


<!-- FUTURE VEHICLES -->
<section class="future">
    <h2>Future Vehicles</h2>
    <p class="sub">Upcoming Releases</p>

    <div class="future-card">

        <div class="future-text">
            <span class="tag">INTRODUCING</span>
            <h3>The all-new Electric Mercedes-Benz C-Class Sedan</h3>

            <p>
                A long-established style icon, the all-new 2027 Electric C-Class Sedan
                elevates with exhilarating performance, unmatched ride comfort,
                and awe-inspiring technology.
            </p>

            <a href="/sedandetail"><button class="future-btn">Explore</button></a>
        </div>

        <div class="future-img">
            <img src="https://images.eu.ctfassets.net/enfsrdhqaxqf/3DmxypVsLloJOnJkl52T7T/c636be0038645dd57a1a24ed4335c98a/_2027-C-SEDAN-BEV.jpg" alt="C-Class EV">
        </div>

    </div>
</section>

<!-- FOOTER -->
<div class="footer">
    © 2026 Mercedes Showroom. All rights reserved.
</div>

<script>
    function toggleMenu() {
        const navLinks = document.getElementById('navLinks');
        navLinks.classList.toggle('show');
    }

    function toggleProfileMenu() {
        const profileMenus = document.querySelectorAll('#profileMenu');
        profileMenus.forEach(menu => {
            menu.classList.toggle('show');
        });
    }

    // Close profile menu when clicking outside
    document.addEventListener('click', function(event) {
        const profileDropdowns = document.querySelectorAll('.profile-dropdown');
        profileDropdowns.forEach(dropdown => {
            if (!dropdown.contains(event.target)) {
                dropdown.querySelector('#profileMenu')?.classList.remove('show');
            }
        });
    });

    // Close nav menu when clicking outside
    document.addEventListener('click', function(event) {
        const navLinks = document.getElementById('navLinks');
        const menuToggle = document.querySelector('.menu-toggle');
        if (navLinks && menuToggle && !navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
            navLinks.classList.remove('show');
        }
    });
</script>

</body>
</html>
