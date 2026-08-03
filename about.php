<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/f19af8a373.js" crossorigin="anonymous"></script>
  <title>GoMechanic</title>
  <link rel="stylesheet" href="style.css">
</head>

<body style="background: linear-gradient(to right, #2a9d8f, #264653); color: white;">
  <?php include('navbar.php'); ?>

  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Roboto', sans-serif;
        line-height: 1.6;
    }

    .about-container {
        width: 80%;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 40px;
        border-radius: 12px;
        color: white;
        text-align: center;
    }

    h1, h2, h3 {
        color: #f4a261;
    }

    .why-choose-us {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        margin-top: 30px;
        gap: 30px;
    }

    .feature {
        background: rgba(255, 255, 255, 0.2);
        padding: 20px;
        width: 30%;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        transition: transform 0.3s ease-in-out;
        text-align: center;
    }

    .feature:hover {
        transform: translateY(-10px);
    }

    p {
        font-size: 1rem;
        margin-bottom: 20px;
        line-height: 1.8;
        color: white;
    }

    footer {
        background: rgba(255, 255, 255, 0.15);
        padding: 10px;
        text-align: center;
        color: white;
        position: fixed;
        bottom: 0;
        width: 100%;
    }

    @media (max-width: 768px) {
        .why-choose-us {
            flex-direction: column;
            align-items: center;
        }

        .feature {
            width: 80%;
            margin-bottom: 20px;
        }
    }
  </style>

  <section class="about-us">
      <div class="about-container">
          <h1>About Us</h1>
          <p>Welcome to <strong>GoMechanic</strong>, the ultimate platform designed to connect you with top-rated, reliable, and certified mechanics in your area. Our mission is to provide an easy and efficient way for car owners to find trusted auto repair professionals.</p>

          <h2>Why Choose Us?</h2>
          <div class="why-choose-us">
              <div class="feature">
                  <h3>Expert Mechanics</h3>
                  <p>Our mechanics are certified and experienced in handling all types of vehicle repairs, from simple fixes to complex problems.</p>
              </div>
              <div class="feature">
                  <h3>Wide Network</h3>
                  <p>We offer a vast network of mechanics nationwide, ensuring you can find a trusted professional no matter where you are.</p>
              </div>
              <div class="feature">
                  <h3>Quick Service</h3>
                  <p>We value your time. Our platform helps you find available mechanics fast, so you can get back on the road without any hassle.</p>
              </div>
          </div>

          <h2>Our Values</h2>
          <p>At GoMechanic, we prioritize transparency, trust, and customer satisfaction. Our goal is to make car repairs stress-free by helping you find the best professionals for every job.</p>

          <h2>Our Story</h2>
          <p>GoMechanic started with the idea of simplifying the search for quality auto repair services. We wanted to create a platform where users could easily connect with experienced mechanics without the uncertainty of quality or price. After months of research, we built a user-friendly platform to help you find the right mechanic at the right time.</p>
      </div>
  </section>

  <footer>
      &copy; 2026 GoMechanic. All rights reserved.
  </footer>
</body>
</html>
