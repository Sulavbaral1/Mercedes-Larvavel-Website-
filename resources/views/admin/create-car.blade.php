<!DOCTYPE html>
<html>
<head>
<title>Add Car</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: radial-gradient(circle at top, #1a1a1a, #0a0a0a);
    color: white;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.container {
    width: 100%;
    max-width: 500px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 28px;
    letter-spacing: 1px;
    color: #c0c0c0;
}

/* INPUTS */
input, textarea {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    color: white;
    outline: none;
    transition: 0.3s;
    font-size: 14px;
}

input:focus, textarea:focus {
    border-color: silver;
    box-shadow: 0 0 10px rgba(192,192,192,0.3);
}

/* TEXTAREA */
textarea {
    resize: none;
    height: 100px;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 30px;
    background: linear-gradient(90deg, #c0c0c0, #ffffff);
    color: black;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
}

/* SMALL LABEL STYLE FEEL */
input::placeholder, textarea::placeholder {
    color: #aaa;
}

/* MOBILE */
@media (max-width: 600px) {
    .container {
        margin: 20px;
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h2>🚗 Add New Mercedes</h2>

    @if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/admin/cars/store">
    @csrf

    <input type="text" name="name" placeholder="Car Name">

    <textarea name="description" placeholder="Description"></textarea>

    <input type="text" name="price" placeholder="Price">

    <input type="text" name="image" placeholder="Image URL">

    <button type="submit">Save Car</button>
</form>

</div>

</body>
</html>
