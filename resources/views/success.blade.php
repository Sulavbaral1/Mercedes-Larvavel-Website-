<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Success</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background: radial-gradient(circle at top, #1a1a1a, #0b0b0b 60%);
    color:white;
    overflow-x:hidden;
}

/* FLOATING ANIMATION BACKGROUND */
.bg-glow{
    position:fixed;
    width:600px;
    height:600px;
    background:#00c6ff;
    filter:blur(150px);
    opacity:0.15;
    top:-200px;
    left:-200px;
    animation: float 6s ease-in-out infinite;
}

@keyframes float{
    0%,100%{ transform:translate(0,0); }
    50%{ transform:translate(100px,80px); }
}

/* MAIN CARD */
.container{
    max-width:750px;
    margin:80px auto;
    background:rgba(255,255,255,0.04);
    backdrop-filter: blur(12px);
    border:1px solid rgba(255,255,255,0.1);
    padding:35px;
    border-radius:20px;
    box-shadow:0 20px 60px rgba(0,0,0,0.7);
    animation: fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

/* SUCCESS HEADER */
.success{
    text-align:center;
    margin-bottom:30px;
}

.badge{
    display:inline-block;
    padding:10px 18px;
    background:linear-gradient(90deg,#00ff9d,#00c6ff);
    color:#000;
    border-radius:30px;
    font-weight:bold;
    font-size:13px;
    box-shadow:0 0 20px rgba(0,255,157,0.4);
    animation: pulse 2s infinite;
}

@keyframes pulse{
    0%{ transform:scale(1); }
    50%{ transform:scale(1.05); }
    100%{ transform:scale(1); }
}

.success h1{
    margin:15px 0 5px;
    font-size:28px;
}

.success p{
    color:#aaa;
}

/* SECTIONS */
.section{
    margin-top:25px;
    padding:18px;
    background:rgba(255,255,255,0.03);
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.05);
}

.section h3{
    margin-bottom:15px;
    color:#00c6ff;
}

/* ROWS */
.row{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.row:last-child{
    border:none;
}

.label{
    color:#aaa;
}

.value{
    font-weight:bold;
}

.total{
    font-size:22px;
    color:#00ff9d;
}

/* BUTTON */
.btn{
    margin-top:30px;
    display:block;
    text-align:center;
    padding:15px;
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:white;
    text-decoration:none;
    border-radius:40px;
    font-weight:bold;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,198,255,0.3);
}

.btn:hover{
    transform:scale(1.03);
    box-shadow:0 15px 35px rgba(0,198,255,0.5);
}
</style>
</head>

<body>

<div class="bg-glow"></div>

@php
$data = session('checkout');
@endphp

<div class="container">

    <div class="success">
        <div class="badge">✔ PAYMENT SUCCESSFUL</div>
        <h1>Thank You {{ $data['customer_name'] ?? 'Customer' }} 🎉</h1>
        <p>Your order has been confirmed and is being processed.</p>
    </div>

    <div class="section">
        <h3>Customer Details</h3>

        <div class="row">
            <div class="label">Payment Date</div>
            <div class="value">{{ $data['paid_at'] ?? now() }}</div>
        </div>
    </div>

    <div class="section">
        <h3>Order Summary</h3>

        <div class="row">
            <div class="label">Car</div>
            <div class="value">{{ $data['car'] ?? '' }}</div>
        </div>

        <div class="row">
            <div class="label">Color</div>
            <div class="value">{{ $data['color'] ?? '' }}</div>
        </div>

        <div class="row">
            <div class="label">Wheels</div>
            <div class="value">{{ $data['wheels'] ?? '' }}</div>
        </div>

        <div class="row">
            <div class="label">Total Paid</div>
            <div class="value total">${{ $data['total'] ?? 0 }}</div>
        </div>
    </div>

    <a href="/" class="btn">Back to Home</a>

</div>

</body>
</html>
