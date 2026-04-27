<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body{
    background:#0b0b0b;
    color:white;
    font-family:Arial;
    padding:40px;
}

.box{
    max-width:500px;
    margin:auto;
    background:#111;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}

button{
    width:100%;
    padding:15px;
    border:none;
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:white;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="box">

<h2>Checkout</h2>

<!-- ORDER SUMMARY -->
<p><b>Car:</b> {{ $data['car'] ?? '' }}</p>
<p><b>Color:</b> {{ $data['color'] ?? '' }}</p>
<p><b>Total:</b> ${{ $data['total'] ?? 0 }}</p>

<hr>

<!-- CUSTOMER INFO -->
<form method="POST" action="/checkout">
@csrf

<input type="text" name="customer_name" placeholder="Full Name" required>
<input type="text" name="address" placeholder="Address" required>
<input type="email" name="email" placeholder="Email" required>

<button type="submit">Proceed to Stripe Payment</button>

</form>

</div>

</body>
</html>
