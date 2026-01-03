<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | HopeStream Vision</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .about-header {
            background: linear-gradient(45deg, #2c3e50, #000000);
            padding: 100px 0;
            color: white;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }
        .vision-card {
            border: none;
            border-top: 5px solid var(--primary-color);
            transition: 0.5s;
            background: #ffffff;
        }
        .vision-card:hover {
            background: var(--primary-color);
            color: white !important;
        }
        .vision-card:hover .text-muted {
            color: #eee !important;
        }
        .counter-box {
            background: rgba(255, 107, 0, 0.1);
            padding: 30px;
            border-radius: 20px;
            border: 1px dashed var(--primary-color);
        }
    </style>
</head>
<body class="bg-light">

<?php include('includes/header.php'); ?>

<header class="about-header text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">Our <span style="color: var(--primary-color);">Legacy</span></h1>
        <p class="lead opacity-75">Transparency. Compassion. Global Impact.</p>
    </div>
</header>

<div class="container my-5 py-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6 position-relative">
            <div style="position: absolute; top: -20px; left: -20px; width: 100px; height: 100px; background: var(--primary-color); z-index: -1; border-radius: 10px;"></div>
            <img src="https://images.unsplash.com/photo-1509059852496-f3822ae057bf?q=80&w=1470&auto=format&fit=crop" class="img-fluid rounded-3 shadow-lg" alt="Team Work">
        </div>
        
        <div class="col-md-6">
            <h6 class="text-uppercase fw-bold" style="color: var(--primary-color); letter-spacing: 2px;">Who we are</h6>
            <h2 class="display-5 fw-bold mb-4">A Stream of Hope for Every Heart</h2>
            <p class="text-muted mb-4">HopeStream started with a simple idea: <b>Technology can bridge the gap between kindness and need.</b> We don't just collect donations; we create sustainable ecosystems for education, health, and nutrition.</p>
            
            <div class="row g-4">
                <div class="col-6">
                    <div class="counter-box">
                        <h3 class="fw-bold mb-0">15+</h3>
                        <small>Active Countries</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="counter-box">
                        <h3 class="fw-bold mb-0">100%</h3>
                        <small>Transparency</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 pt-5 text-center">
        <div class="col-md-4 mb-4">
            <div class="card vision-card shadow-sm p-4 h-100">
                <h4 class="fw-bold">Global Reach</h4>
                <p class="text-muted">Serving communities across borders without any discrimination of race or religion.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card vision-card shadow-sm p-4 h-100">
                <h4 class="fw-bold">Direct Aid</h4>
                <p class="text-muted">90% of your contribution goes directly to the field operations and the needy people.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card vision-card shadow-sm p-4 h-100">
                <h4 class="fw-bold">Education First</h4>
                <p class="text-muted">We believe education is the only way to break the permanent cycle of poverty.</p>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

</body>
</html>