<!DOCTYPE html>
<html>
<head>
<title>Admin Cars</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#0a0a0a;
    color:white;
    padding:40px;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:#111;
    border-bottom:1px solid rgba(255,255,255,0.08);
    margin-bottom:25px;
    position:sticky;
    top:0;
    z-index:1000;
}

.nav-left h1{
    font-size:20px;
    color:#c0c0c0;
    font-weight:700;
}

.nav-right{
    display:flex;
    gap:20px;
}

.nav-right a{
    color:#aaa;
    text-decoration:none;
    font-weight:500;
    font-size:14px;
    transition:0.3s;
    padding:6px 10px;
    border-radius:6px;
}

.nav-right a:hover{
    color:#fff;
    background:rgba(255,255,255,0.08);
}

.nav-right .logout{
    color:#ff5c5c;
}

.nav-right .logout:hover{
    background:rgba(255,92,92,0.15);
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

h2{
    font-size:28px;
    color:#c0c0c0;
}

.add-btn{
    padding:10px 18px;
    background:linear-gradient(90deg,#c0c0c0,#ffffff);
    color:black;
    text-decoration:none;
    font-weight:600;
    border-radius:25px;
    transition:0.3s;
}

.add-btn:hover{
    transform:scale(1.05);
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:#141414;
    border-radius:15px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(255,255,255,0.08);
}

/* IMAGE */
.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

/* CONTENT */
.card-content{
    padding:15px;
}

.card h3{
    color:#fff;
    margin-bottom:8px;
}

.card p{
    color:#aaa;
    font-size:14px;
    margin-bottom:8px;
}

.price{
    color:silver;
    font-weight:bold;
    font-size:16px;
}

/* EMPTY */
.empty{
    text-align:center;
    color:#777;
    margin-top:50px;
}

</style>
</head>

<body>

<nav class="navbar">
    <div class="nav-left">
        <h1>Admin Panel</h1>
    </div>

    <div class="nav-right">
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/cars">Cars</a>
        <a href="/admin/cars/create">Add Car</a>
        <a href="/logout" class="logout">Logout</a>
    </div>
</nav>

<div class="header">
    <h2>🚗 All Cars</h2>
    <a class="add-btn" href="/admin/cars/create">+ Add New Car</a>
</div>

@if($cars->count())
<div class="grid">

    @foreach($cars as $car)
    <div class="card">

        <!-- IMAGE -->
        <img src="{{ $car->image ?? 'https://via.placeholder.com/400x200' }}" alt="{{ $car->name }}">

        <div class="card-content">
            <h3>{{ $car->name }}</h3>
            <p>{{ $car->description }}</p>
            <p class="price">${{ $car->price }}</p>
        </div>

    </div>
    @endforeach

</div>
@else
<div class="empty">
    No cars available yet.
</div>
@endif

</body>
</html>
