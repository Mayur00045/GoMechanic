<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>GoMechanic</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/f19af8a373.js" crossorigin="anonymous"></script>

    <style>
        /* Beautiful Gradient Background */
        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        /* Glassmorphism effect for sections */
        .glass-box {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Call-to-Action Button */
        .btn-custom {
            background-color: #f8b400;
            color: black;
            font-size: 18px;
            padding: 12px 30px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #ffcc00;
            transform: scale(1.05);
        }

        /* Rounded Images with Shadow */
        .rounded-image {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
        }

        /* Carousel */
        .carousel-inner img {
            border-radius: 20px;
        }

        .carousel-indicators li {
            background-color: #f8b400;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
        }

        /* Section Dividers */
        .section-divider {
            border: 2px solid #f8b400;
            width: 70%;
            margin: 30px auto;
        }

        h2, h3 {
            font-weight: bold;
            color: #f8b400;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>

    <?php include('navbar.php'); ?>

    <!-- Banner Section -->
    <div class="container mt-4 glass-box">
        <img src="images/banner3.png" alt="Banner" class="rounded-image">
    </div>

    <hr class="section-divider">

    <!-- Timeline Section -->
    <div class="container glass-box">
        <img src="images/t1.png" alt="Timeline" class="rounded-image">
    </div>

    <hr class="section-divider">

    <!-- Call-to-Action Section -->
    <div class="text-center">
        <h2>SERVICE DUE? CAR TROUBLE?</h2>
        <h3>Wait no more, Get started with GoMechanic!</h3>
        <a href="userregistration.php" class="btn btn-custom mt-3">Get Started</a>
    </div>

    <hr class="section-divider">

    <!-- Benefits Section -->
    <div class="container glass-box">
        <img src="images/benefits.png" alt="Benefits" class="rounded-image">
    </div>

    <hr class="section-divider">

    <!-- Reach Section -->
    <div class="container glass-box">
        <img src="images/reach.png" alt="Reach" class="rounded-image">
    </div>

    <hr class="section-divider">

    <!-- Customer Reviews Section -->
    <div class="container">
        <h2 class="text-center">Customer Reviews</h2>
        <div id="reviewCarousel" class="carousel slide mt-3 glass-box" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#reviewCarousel" data-slide-to="0" class="active"></li>
                <li data-target="#reviewCarousel" data-slide-to="1"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/rev1.png" class="d-block w-100 rounded-image" alt="First Review">
                </div>
                <div class="carousel-item">
                    <img src="images/rev2.png" class="d-block w-100 rounded-image" alt="Second Review">
                </div>
            </div>
            <a class="carousel-control-prev" href="#reviewCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#reviewCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>

    <hr class="section-divider">

   
</body>

</html>
