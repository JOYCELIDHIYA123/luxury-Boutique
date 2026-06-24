<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Boutique</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body{
      background:#f8f5f2;
      font-family:Arial;
    }

    .hero{
      height:100vh;
      background:url('https://images.unsplash.com/photo-1496747611176-843222e1e57c?q=80&w=2070') center/cover;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:white;
    }

    .hero h1{
      font-size:70px;
      font-weight:bold;
    }

    .btn-shop{
      padding:12px 30px;
      background:black;
      color:white;
      border:none;
      border-radius:30px;
    }

    .card img{
      height:350px;
      object-fit:cover;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Luxury Boutique</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
<li class="nav-item">
   <a class="nav-link active" href="index.php">Home</a>
</li>

<li class="nav-item">
   <a class="nav-link active" href="services.php">services</a>
</li>

<li class="nav-item">
   <a class="nav-link  active" href="about.php">About</a>
</li>

<li class="nav-item">
   <a class="nav-link  active" href="contact.php">Contact</a>
</li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div>
    <h1>Luxury Fashion</h1>
    <p>Elegant Boutique Collections</p>

  </div>
</section>

<div class="container py-5">

  <h2 class="text-center mb-5">Trending Collections</h2>

  <div class="row">

    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow">
        <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?q=80&w=1974" class="card-img-top">
        <div class="card-body text-center">
          <h5>Elegant Dress</h5>
       
         
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070" class="card-img-top">
        <div class="card-body text-center">
          <h5>Party Wear</h5>
         
         
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow">
        <img src="https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?q=80&w=1974" class="card-img-top">
        <div class="card-body text-center">
          <h5>Modern Style</h5>
         
        
        </div>
      </div>
    </div>

  </div>
</div>

<footer class="bg-dark text-white text-center p-4">
  <p>© 2026 Luxury Boutique | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>