<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <style>
        .navbar {
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
        }
        .navbar-brand img {
            width: 150px;
            border-radius: 10px;
            border: 2px solid white;
            transition: transform 0.3s ease-in-out;
        }
        .navbar-brand img:hover {
            transform: scale(1.1);
        }
        .navbar-nav .nav-item {
            margin-right: 15px;
        }
        .nav-link {
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s ease-in-out;
        }
        .nav-link:hover {
            color: #f8c12c !important;
        }
        .navbar-toggler {
            border: none;
            outline: none;
        }
        .navbar-toggler-icon {
            filter: invert(1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="Reach">
    </a>
  
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
                <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="findmacanic.php">Book a Mechanic</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="userregistration.php">User Registration</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="workerregistration.php">Mechanic Registration</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-warning text-dark px-4" href="login.php">Login</a>
            </li>
        </ul>
    </div>
</nav>

</body>
</html>
