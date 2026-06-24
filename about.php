<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8f5f2;
    font-family:Arial, sans-serif;
}

/* Banner */

.about-banner{
    background:black;
    color:white;
    text-align:center;
    padding:80px 20px;
}

.about-banner h1{
    font-size:55px;
    font-weight:bold;
}

/* About Section */

.about-section{
    padding:80px 0;
}

.about-img{
    width:100%;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.about-content{
    padding:20px;
}

.about-content h2{
    font-size:40px;
    font-weight:bold;
    margin-bottom:20px;
}

.about-content p{
    font-size:18px;
    color:#555;
    line-height:1.8;
}

/* Features */

.feature-box{
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    transition:0.4s;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.feature-box:hover{
    transform:translateY(-10px);
}

.feature-box h4{
    margin-top:15px;
    font-weight:bold;
}

/* Button */

.btn-custom{
    background:black;
    color:white;
    padding:12px 30px;
    border-radius:30px;
    text-decoration:none;
    transition:0.3s;
}

.btn-custom:hover{
    background:#c59d5f;
    color:white;
}

/* Responsive */

@media(max-width:768px){

.about-banner h1{
    font-size:38px;
}

.about-content{
    margin-top:30px;
}

}

</style>

</head>

<body>

<section class="about-banner">

<h1>About Our Boutique</h1>

<p>Luxury Fashion With Elegant Style</p>

</section>

<section class="about-section">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<img 
src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070"
class="about-img"
>

</div>

<div class="col-md-6">

<div class="about-content">

<h2>Who We Are</h2>

<p>
We provide premium luxury fashion collections with elegant modern styles.
Our boutique focuses on quality, comfort, beauty, and trend-setting fashion
for every occasion.
</p>

<p>
From bridal collections to modern western outfits, we deliver stylish and
premium fashion experiences for our customers.
</p>

<a href="index.php" class="btn-custom">
Back Home
</a>

</div>

</div>

</div>

<div class="row mt-5 g-4">

<div class="col-md-4">

<div class="feature-box">

<h4>Premium Quality</h4>

<p>
High-quality fabrics with elegant finishing and comfort.
</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-box">

<h4>Luxury Collections</h4>

<p>
Modern boutique collections designed with unique fashion trends.
</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-box">

<h4>Fast Delivery</h4>

<p>
Safe and quick delivery service for all your fashion orders.
</p>

</div>

</div>

</div>

</div>

</section>

</body>
</html>