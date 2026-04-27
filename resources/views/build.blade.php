<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Build EQE 320+</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0b0b0b;
    color:white;
}

.container{
    display:flex;
    flex-wrap:wrap;
}

.preview{
    flex:1;
    min-width:400px;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background:#111;
}

.preview img{
    width:80%;
    transition:0.3s;
}

.panel{
    flex:1;
    min-width:400px;
    padding:30px;
    overflow-y:auto;
    height:100vh;
}

.section{
    margin-bottom:40px;
}

.grid{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.thumb{
    width:70px;
    height:70px;
    border-radius:8px;
    overflow:hidden;
    border:2px solid transparent;
    cursor:pointer;
}

.thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.thumb.active{
    border:2px solid #00c6ff;
    transform:scale(1.1);
}

.option{
    display:flex;
    justify-content:space-between;
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
    cursor:pointer;
}

.option.active{
    background:#111;
    border-left:3px solid #00c6ff;
}

.price-box{
    position:sticky;
    bottom:0;
    background:#000;
    padding:20px;
}

.price{
    font-size:22px;
    margin-bottom:10px;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:30px;
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:white;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

<!-- LEFT -->
<div class="preview">
    <img id="carImage" src="{{ asset('images/iris.jpg') }}">
</div>

<!-- RIGHT -->
<div class="panel">

<h1>2026 EQE 320+ Sedan</h1>

<!-- FORM -->
<form method="POST" action="/checkout" id="buildForm">
@csrf

<input type="hidden" name="car" value="EQE 320+">
<input type="hidden" name="color" id="inputColor">
<input type="hidden" name="wheels" id="inputWheels">
<input type="hidden" name="total" id="inputTotal">

<!-- COLOR -->
<div class="section">
<h2>Color</h2>

<p id="colorName">Black ($0)</p>

<div class="grid">

<div class="thumb active"
onclick="selectColor(this,0,'Black','{{ asset('images/iris.jpg') }}')">
<img src="{{ asset('images/iris.jpg') }}">
</div>

<div class="thumb"
onclick="selectColor(this,0,'White','{{ asset('images/iris2.jpg') }}')">
<img src="{{ asset('images/iris2.jpg') }}">
</div>

<div class="thumb"
onclick="selectColor(this,500,'Red','{{ asset('images/iris3.jpg') }}')">
<img src="{{ asset('images/iris3.jpg') }}">
</div>

<div class="thumb"
onclick="selectColor(this,700,'Silver','{{ asset('images/iris4.jpg') }}')">
<img src="{{ asset('images/iris4.jpg') }}">
</div>

</div>
</div>

<!-- WHEELS -->
<div class="section">
<h2>Wheels</h2>

<p id="wheelName">Standard ($0)</p>

<div class="grid">

<div class="thumb active"
onclick="selectWheel(this,0,'Standard')">
<img src="{{ asset('images/standard.jpg') }}">
</div>

<div class="thumb"
onclick="selectWheel(this,1200,'Sports')">
<img src="{{ asset('images/sports.jpg') }}">
</div>

</div>
</div>

<!-- OPTIONS -->
<div class="section">
<h2>Options</h2>

<div class="option" onclick="toggleOption(this,2200,'AMG Line Exterior')">
AMG Line Exterior <span>$2,200</span>
</div>

<div class="option" onclick="toggleOption(this,400,'Rear Spoiler')">
Rear Spoiler <span>$400</span>
</div>

<div class="option" onclick="toggleOption(this,160,'Wheel Lock Bolts')">
Wheel Lock Bolts <span>$160</span>
</div>

</div>

<!-- PRICE -->
<div class="price-box">

<div class="price" id="totalPrice">$60,000</div>

<button type="submit">Proceed to Payment</button>

</div>

</form>

</div>
</div>

<script>
let basePrice = 60000;
let colorPrice = 0;
let wheelPrice = 0;
let optionsPrice = 0;

let selectedOptions = new Set();

function updatePrice(){
    let total = basePrice + colorPrice + wheelPrice + optionsPrice;

    document.getElementById("totalPrice").innerText =
        "$" + total.toLocaleString();

    document.getElementById("inputTotal").value = total;
}

/* COLOR */
function selectColor(el, price, name, imageUrl){

    el.parentElement.querySelectorAll(".thumb")
        .forEach(t => t.classList.remove("active"));

    el.classList.add("active");

    colorPrice = price;

    document.getElementById("colorName").innerText =
        name + " ($" + price + ")";

    document.getElementById("carImage").src = imageUrl;

    document.getElementById("inputColor").value = name;

    updatePrice();
}

/* WHEEL */
function selectWheel(el, price, name){

    el.parentElement.querySelectorAll(".thumb")
        .forEach(t => t.classList.remove("active"));

    el.classList.add("active");

    wheelPrice = price;

    document.getElementById("wheelName").innerText =
        name + " ($" + price + ")";

    document.getElementById("inputWheels").value = name;

    updatePrice();
}

/* OPTIONS (FIXED) */
function toggleOption(el, price, name){

    if(selectedOptions.has(name)){
        selectedOptions.delete(name);
        optionsPrice -= price;
        el.classList.remove("active");
    } else {
        selectedOptions.add(name);
        optionsPrice += price;
        el.classList.add("active");
    }

    updatePrice();
}

/* SAFE SUBMIT */
document.getElementById("buildForm").addEventListener("submit", function(){

    document.getElementById("inputTotal").value =
        basePrice + colorPrice + wheelPrice + optionsPrice;
});
</script>

</body>
</html>
