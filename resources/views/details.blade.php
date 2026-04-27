<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ $car['name'] ?? 'Car Detail' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#0a0a0a;
    color:white;
}

/* HERO */
.hero{
    height:60vh;
    background:url('{{ $car["image"] ?? "https://images.unsplash.com/photo-1619767886558-efdc259cde1a" }}') center/cover no-repeat;
    position:relative;
    display:flex;
    align-items:flex-end;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,0.9), rgba(0,0,0,0.2));
}

.hero-content{
    position:relative;
    padding:40px;
}

.hero h1{
    font-size:42px;
    margin-bottom:10px;
}

.price-tag{
    font-size:20px;
    color:#c0c0c0;
}

/* SECTION */
.section{
    padding:40px;
}

/* SPECS */
.specs{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    margin-top:20px;
}

.spec-box{
    background:#141414;
    padding:20px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.05);
}

.spec-box h3{
    color:#aaa;
    font-size:13px;
    margin-bottom:8px;
}

.spec-box p{
    font-size:18px;
    font-weight:bold;
}

/* COLORS */
.colors{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-top:20px;
}

.color{
    width:60px;
    height:60px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,0.2);
    cursor:pointer;
    transition:0.3s;
}

.color:hover{
    transform:scale(1.1);
    border-color:white;
}

/* CTA */
.cta{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-top:30px;
}

.cta button{
    flex:1;
    padding:12px;
    border:none;
    border-radius:25px;
    cursor:pointer;
    font-weight:bold;
    background:linear-gradient(90deg,#c0c0c0,#ffffff);
    transition:0.3s;
}

.cta button:hover{
    transform:scale(1.05);
}

/* FOOTER SPACE */
.bottom{
    padding:40px;
    color:#aaa;
    font-size:13px;
}
</style>

</head>

<body>

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h1>{{ $car['name'] ?? 'EQB 250+ SUV' }}</h1>
        <div class="price-tag">
            ${{ $car['price'] ?? '53,050' }} 
        </div>
    </div>
</div>

<!-- SPECS -->
<div class="section">

    <h2>Performance</h2>

    <div class="specs">

        <div class="spec-box">
            <h3>Acceleration</h3>
            <p>8.5 sec</p>
        </div>

        <div class="spec-box">
            <h3>Power</h3>
            <p>188 hp</p>
        </div>

        <div class="spec-box">
            <h3>Torque</h3>
            <p>284 lb-ft</p>
        </div>

    </div>
</div>

<!-- COLORS -->
<div class="section">

    <h2>Exterior Colors</h2>

    <p style="color:#aaa;font-size:13px;margin-top:5px;">
        Not all available options shown
    </p>

    <div class="colors">

        <div class="color" style="background:white"></div>
        <div class="color" style="background:black"></div>
        <div class="color" style="background:#2c2c2c"></div>
        <div class="color" style="background:silver"></div>
        <div class="color" style="background:#1e3a8a"></div>
        <div class="color" style="background:#7f1d1d"></div>

    </div>
</div>

<!-- CTA -->
<div class="section">

    <h2>Next Steps</h2>

    <div class="cta">

        <a href="/build">
            <button>Build</button>
        </a>

        <button>Request a Quote</button>
        <button>Schedule Test Drive</button>
        <button>Apply for Financing</button>
        <button>Compare</button>

    </div>

</div>

<!-- FOOTER -->
<div class="bottom">
    © Mercedes-Benz Showroom Experience
</div>

</body>
</html>
