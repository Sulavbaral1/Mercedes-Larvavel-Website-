<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Mercedes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0a0a0a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:100%;
    max-width:400px;
    background:#141414;
    padding:30px;
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.05);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#c0c0c0;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background:#0a0a0a;
    color:white;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(90deg,#c0c0c0,#ffffff);
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
}

a{
    color:#aaa;
    font-size:13px;
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="box">

    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf

        <input type="text" name="name" placeholder="Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <a href="/login">Already have an account? Login</a>

</div>

</body>
</html>
