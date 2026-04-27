<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Coupes - Mercedes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: radial-gradient(circle at top, #111 0%, #050505 100%);
    color:white;
}

/* NAV */
.nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    border-bottom:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}

.nav a{
    color:#aaa;
    text-decoration:none;
    margin-left:20px;
    font-size:14px;
    letter-spacing:0.5px;
    transition:0.3s;
}

.nav a:hover{
    color:white;
}

/* HEADER */
.header{
    text-align:center;
    padding:80px 20px 40px;
}

.header h1{
    font-size:48px;
    letter-spacing:2px;
    margin-bottom:10px;
}

.header p{
    color:#888;
    font-size:15px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));
    gap:30px;
    padding:40px 60px;
}

/* CARD */
.card{
    background: rgba(255,255,255,0.03);
    border-radius:18px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    transition:all 0.4s ease;
    position:relative;
}

.card:hover{
    transform:translateY(-10px) scale(1.02);
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

/* IMAGE */
.card img{
    width:100%;
    height:190px;
    object-fit:cover;
    transition:transform 0.5s ease;
}

.card:hover img{
    transform:scale(1.1);
}

/* CONTENT */
.card h3{
    padding:15px 18px 5px;
    font-size:20px;
}

.price{
    padding:0 18px;
    color:#e5e5e5;
    font-weight:600;
    font-size:15px;
}

/* BUTTONS */
.buttons{
    display:flex;
    gap:10px;
    padding:18px;
}

.buttons a{
    flex:1;
    text-align:center;
    padding:10px;
    border-radius:25px;
    font-weight:600;
    font-size:13px;
    text-decoration:none;
    color:black;
    background:linear-gradient(90deg,#c0c0c0,#ffffff);
    transition:all 0.3s ease;
}

.buttons a:hover{
    transform:scale(1.08);
    box-shadow:0 5px 20px rgba(255,255,255,0.3);
}

/* OPTIONAL: badge */
.card::after{
    content:"NEW";
    position:absolute;
    top:12px;
    left:12px;
    background:#ffffff;
    color:#000;
    font-size:10px;
    padding:4px 8px;
    border-radius:10px;
    font-weight:bold;
}
</style>
</head>

<body>

<!-- NAV -->
<div class="nav">
    <div><b>MERCEDES</b></div>
    <div>
        <a href="/">Home</a>
        <a href="/showroom">Coupes</a>
        <a href="/contact">Contact</a>
    </div>
</div>

<!-- HEADER -->
<div class="header">
    <h1>Coupes</h1>
    <p>Seduction. Style. Performance.</p>
</div>

<!-- GRID -->
<div class="grid">
@foreach($cars as $car)

    <div class="card">

        <img src="{{ $car['image'] }}">

        <h3>{{ $car['name'] }}</h3>

        <p class="price">Starting at ${{ number_format($car['price']) }}</p>

        <div class="buttons">
    <a href="/details/{{ $car['id'] }}">Details</a>
    <a href="/build/{{ $car['id'] }}">Build</a>
</div>

    </div>

@endforeach
</div>

</body>
</html>
