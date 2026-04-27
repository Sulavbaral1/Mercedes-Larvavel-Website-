<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mercedes Cars</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #0a0a0a;
    color: white;
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 18px 60px;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
    position: sticky;
    top: 0;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.logo {
    font-weight: 800;
    letter-spacing: 2px;
    color: silver;
}

.navbar a {
    color: #ddd;
    text-decoration: none;
    margin-left: 20px;
}

.navbar a:hover {
    color: white;
}

/* HEADER */
.header {
    text-align: center;
    padding: 80px 20px 40px;
}

.header h1 {
    font-size: 42px;
}

.header p {
    color: #aaa;
}

/* GRID */
.car-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 40px 60px;
}

/* CARD */
.car-card {
    background: #141414;
    border-radius: 18px;
    overflow: hidden;
    transition: 0.3s;
    border: 1px solid rgba(255,255,255,0.05);
}

.car-card:hover {
    transform: translateY(-10px);
}

.car-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.car-info {
    padding: 20px;
}

.car-info h3 {
    margin: 0;
}

.car-info p {
    color: #aaa;
    font-size: 14px;
}

.price {
    display: block;
    margin: 10px 0;
    color: silver;
    font-weight: bold;
}

button {
    padding: 10px 15px;
    border: none;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    color: black;
    font-weight: 600;
    border-radius: 25px;
    cursor: pointer;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 30px;
    color: #777;
    margin-top: 40px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">MERCEDES</div>
    <div>
        <a href="/">Home</a>
        <a href="/cars">Cars</a>
        <a href="#">Contact</a>
    </div>
</div>

<!-- HEADER -->
<div class="header">
    <h1>Our Mercedes Collection</h1>
    <p>Luxury vehicles engineered for performance and comfort</p>
</div>

<!-- CAR LIST -->
<div class="car-grid">

    <div class="car-card">
        <img src="https://parkers-images.bauersecure.com/wp-images/22257/cut-out/930x620/mercedes-c-class.jpg">
        <div class="car-info">
            <h3>Mercedes C-Class</h3>
            <p>Sporty luxury sedan</p>
            <span class="price">$45,000</span>
            <button>View Details</button>
        </div>
    </div>

    <div class="car-card">
        <img src="https://www.motortrend.com/files/671009706009ab00079dfbaa/001-2025-mercedes-benz-e350-4matic-front-view.jpg">
        <div class="car-info">
            <h3>Mercedes E-Class</h3>
            <p>Executive comfort sedan</p>
            <span class="price">$60,000</span>
            <button>View Details</button>
        </div>
    </div>

    <div class="car-card">
        <img src="https://cdn.motor1.com/images/mgl/E6P9Mv/s1/2024-mercedes-amg-s63-e-performance-exterior-front-quarter.jpg">
        <div class="car-info">
            <h3>Mercedes S-Class</h3>
            <p>Luxury flagship sedan</p>
            <span class="price">$110,000</span>
            <button>View Details</button>
        </div>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 Mercedes Showroom
</div>

</body>
</html>
