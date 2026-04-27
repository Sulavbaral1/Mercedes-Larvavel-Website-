<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact - Mercedes Showroom</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#0a0a0a;
    color:white;
}

/* NAV */
.nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 40px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.nav a{
    color:#ccc;
    text-decoration:none;
    margin:0 15px;
}

.nav a:hover{
    color:white;
}

/* HEADER */
.header{
    text-align:center;
    padding:60px 20px 20px;
}

.header h1{
    font-size:42px;
    margin-bottom:10px;
}

.header p{
    color:#aaa;
}

/* CONTAINER */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

/* FORM CARD */
.form-box{
    width:100%;
    max-width:500px;
    background:#141414;
    padding:30px;
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.05);
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* INPUTS */
input, textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background:#0a0a0a;
    color:white;
    outline:none;
}

textarea{
    height:120px;
    resize:none;
}

input:focus, textarea:focus{
    border-color:silver;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(90deg,#c0c0c0,#ffffff);
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* CONTACT INFO */
.info{
    text-align:center;
    margin-top:30px;
    color:#aaa;
    font-size:14px;
}

/* RESPONSIVE */
@media(max-width:600px){
    .nav{
        flex-direction:column;
        gap:10px;
    }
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
    <h1>Contact Us</h1>
    <p>We’re here to help you find your perfect Mercedes</p>
</div>

<!-- FORM -->
<div class="container">
    <div class="form-box">

       <form action="/contact" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="text" name="subject" placeholder="Subject">
    <textarea name="message" placeholder="Your Message" required></textarea>

    <button type="submit">Send Message</button>
</form>

        <div class="info">
            📍 Mercedes Showroom<br>
            📞 +977-98XXXXXXX<br>
            ✉ support@mercedes.com
        </div>

    </div>
</div>

</body>
</html>
