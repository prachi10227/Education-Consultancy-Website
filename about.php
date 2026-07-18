<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us | EduNest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family: Arial, sans-serif;
}

/* Navbar */
.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* Banner */
.banner{
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1');
    background-size:cover;
    background-position:center;
    color:white;
    padding:100px 0;
    text-align:center;
}

.banner h1{
    font-size:50px;
    font-weight:bold;
}

/* Cards */

.card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

/* Team */

.team img{
    width:150px;
    height:150px;
    object-fit:cover;
    border-radius:50%;
    margin-bottom:15px;
}

/* Footer */

footer{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:40px;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="index.php">EduNest</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="colleges.php">Colleges</a>
</li>

<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Banner -->

<section class="banner">

<div class="container">

<h1>About EduNest</h1>

<p class="lead">
Helping students find the right college and build a successful future.
</p>

</div>

</section>

<!-- About -->

<section class="container py-5">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f"
class="img-fluid rounded shadow">

</div>

<div class="col-lg-6">

<h2>Who We Are</h2>

<p>

EduNest is an education consultancy dedicated to helping students
choose the best colleges and courses based on their interests, academic
background, and career goals.

</p>

<p>

Our experienced counselors provide complete admission guidance,
career counseling, documentation support, and personalized
recommendations.

</p>

</div>

</div>

</section>

<!-- Mission Vision -->

<section class="bg-light py-5">

<div class="container">

<div class="row">

<div class="col-md-6">

<div class="card p-4 h-100">

<h3>🎯 Our Mission</h3>

<p>

To guide students toward quality education by providing trusted,
transparent, and professional admission counseling.

</p>

</div>

</div>

<div class="col-md-6">

<div class="card p-4 h-100">

<h3>🌟 Our Vision</h3>

<p>

To become India's most trusted education consultancy by connecting
students with the best educational opportunities.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- Services -->

<section class="container py-5">

<h2 class="text-center mb-5">Our Services</h2>

<div class="row text-center">

<div class="col-md-4">

<div class="card p-4">

<h4>🎓 Admission Guidance</h4>

<p>

Helping students choose the right college and course.

</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h4>📄 Documentation</h4>

<p>

Support with application forms and admission documents.

</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h4>💼 Career Counseling</h4>

<p>

Professional advice to help students achieve career goals.

</p>

</div>

</div>

</div>

</section>

<!-- Team -->

<section class="bg-light py-5 team">

<div class="container">

<h2 class="text-center mb-5">

Meet Our Team

</h2>

<div class="row text-center">

<div class="col-md-4">

<img src="https://randomuser.me/api/portraits/men/32.jpg">

<h5>Rahul Sharma</h5>

<p>Senior Career Counselor</p>

</div>

<div class="col-md-4">

<img src="https://randomuser.me/api/portraits/women/45.jpg">

<h5>Priya Verma</h5>

<p>Admission Expert</p>

</div>

<div class="col-md-4">

<img src="https://randomuser.me/api/portraits/men/52.jpg">

<h5>Amit Singh</h5>

<p>Student Advisor</p>

</div>

</div>

</div>

</section>

<!-- Statistics -->

<section class="container py-5">

<div class="row text-center">

<div class="col-md-3">

<h1 class="text-primary">5000+</h1>

<p>Students Guided</p>

</div>

<div class="col-md-3">

<h1 class="text-primary">100+</h1>

<p>Partner Colleges</p>

</div>

<div class="col-md-3">

<h1 class="text-primary">50+</h1>

<p>Expert Counselors</p>

</div>

<div class="col-md-3">

<h1 class="text-primary">98%</h1>

<p>Student Satisfaction</p>

</div>

</div>

</section>

<!-- Footer -->

<footer>

<p>

© 2026 EduNest | All Rights Reserved

</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>