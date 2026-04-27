<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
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
    </style>
</head>
<body>

<div class="box">

<h2>Payment Page</h2>

@php
    $data = session('checkout');
@endphp

@if($data)
    <p><b>Car:</b> {{ $data['car'] }}</p>
    <p><b>Color:</b> {{ $data['color'] }}</p>
    <p><b>Wheels:</b> {{ $data['wheels'] }}</p>
    <p><b>Total:</b> ${{ $data['total'] }}</p>
@else
    <p>No data found.</p>
@endif

</div>

</body>
</html>
