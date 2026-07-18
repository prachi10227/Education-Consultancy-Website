
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduNest | Education Consultancy</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:Arial, Helvetica, sans-serif;
}

/* Navbar */

.navbar{
    box-shadow:0 2px 8px rgba(12, 11, 12, 0.1);
}

.navbar-brand{
    font-weight:bold;
    font-size:28px;
}

/* Hero Section */

.hero{
    background:linear-gradient(rgba(41, 48, 54, 0.6),rgba(43, 42, 49, 0.6)),
    url("https://images.unsplash.com/photo-1523050854058-8df90110c9f1");
    background-size:cover;
    background-position:center;
    color:white;
    padding:120px 0;
}

.hero h1{
    font-size:50px;
    font-weight:bold;
}

.hero p{
    font-size:20px;
}

/* Cards */

.card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

/* Why Us */

.icon{
    font-size:45px;
}

/* Footer */

footer{
    background:#0d6efd;
    color:white;
    padding:20px;
    text-align:center;
}

</style>

</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="index.php">EduNest</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
    <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
    <a class="nav-link active" href="index.php">Home</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="about.php">About</a>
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

<!-- Hero Section -->

<section class="hero text-center">

<div class="container">

<h1>Find Your Dream College</h1>

<p>
Get admission guidance from India's trusted education consultants.
</p>

<a href="colleges.php" class="btn btn-warning btn-lg mt-3">
Explore Colleges
</a>

</div>

</section>

<!-- Search -->

<section class="container py-5">

<h2 class="text-center mb-4">
Search Courses
</h2>

<div class="row justify-content-center">

<div class="col-md-8">

<div class="input-group">

<form action="colleges.php" method="GET" class="d-flex">

<input
type="text"
name="search"
class="form-control"
placeholder="Search College or Course...">

<button type="submit" class="btn btn-primary">
Search
</button>

</form>

</div>

</div>

</div>

</section>

<!-- Featured Colleges -->

<section class="container py-5">

<h2 class="text-center mb-5">
Featured Colleges
</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card">

<img src="https://images.unsplash.com/photo-1562774053-701939374585"
class="card-img-top">

<div class="card-body">

<h5>Guru Gobind Singh Indraprastha University (GGSIPU)</h5>

<p>BCA | B.Tech | BBA | MCA</p>

<a href="colleges.php" class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644"
class="card-img-top">

<div class="card-body">

<h5>Delhi University (DU)</h5>

<p>BCA | B.Com | BA | B.Sc</p>

<a href="colleges.php" class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<img src="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a"
class="card-img-top">

<div class="card-body">

<h5>Amity University</h5>

<p>BCA | B.Tech | MBA | MCA</p>

<a href="colleges.php" class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

</div>

</section>

<!-- Why Choose Us -->

<section class="bg-light py-5">

<div class="container">

<h2 class="text-center mb-5">

Why Choose EduNest?

</h2>

<div class="row text-center">

<div class="col-md-4">

<div class="icon">
🎓
</div>

<h4>Expert Guidance</h4>

<p>
Professional counsellors help you choose the best college.
</p>

</div>

<div class="col-md-4">

<div class="icon">
🏫
</div>

<h4>Top Colleges</h4>

<p>
100+ Partner Colleges across India.
</p>

</div>

<div class="col-md-4">

<div class="icon">
💼
</div>

<h4>Career Support</h4>

<p>
Admission assistance and career counselling.
</p>

</div>

</div>

</div>

</section>

<!-- Testimonials -->

<section class="container py-5">

<h2 class="text-center mb-5">

Student Testimonials

</h2>

<div class="row">

<div class="col-md-4">

<div class="card p-3">

<p>

★★★★★

Excellent guidance and smooth admission process.

</p>

<b>- Rahul Sharma</b>

</div>

</div>

<div class="col-md-4">

<div class="card p-3">

<p>

★★★★★

Helped me get admission into my dream college.

</p>

<b>- Priya Singh</b>

</div>

</div>

<div class="col-md-4">

<div class="card p-3">

<p>

★★★★★

Very supportive team throughout the admission process.

</p>

<b>- Aman Gupta</b>

</div>

</div>

</div>

</section>

<!-- Call To Action -->

<section class="bg-primary text-white text-center py-5">

<div class="container">

<h2>

Ready to Start Your Journey?

</h2>

<p>

Register today and let us help you choose the right college.

</p>

<a href="register.php" class="btn btn-warning btn-lg">
Register Now
</a>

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
