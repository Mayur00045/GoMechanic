<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoMechanic - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }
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
        #earningsbtn {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        #earningsbtn:hover {
            background-color: #1e7e34;
            color: white;
        }
        #logoutbtn {
            background-color: #34a1eb;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 18px;
            transition: background 0.3s ease;
        }
        #logoutbtn:hover {
            background-color: red;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="adminhome.php">
        <img src="images/logo.png" alt="GoMechanic">
    </a>
  
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="adminhome.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="addnewcity.php">Add City</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="addnewarea.php">Add Area</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="service_location.php">Service Locations</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manageprofessional.php">Mechanics</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manageusers.php">Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="adminviewrequests.php">Requests</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_queries.php">Queries</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="viewfeedback.php">Feedbacks</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="earningsbtn" href="admin_earnings.php">&#8377; Earnings</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="logoutbtn" href='../logout.php'>Logout</a>
            </li>
        </ul>
    </div>
</nav>

</body>
</html>