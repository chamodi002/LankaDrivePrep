<?php
// --- DATABASE CONNECTION ---
// Make sure this path is correct for your project structure
// This file should contain your database connection logic
require_once 'db_connect.php'; 

// --- FETCH STUDY MATERIALS ---
$materials_sql = "SELECT title, filepath FROM study_materials";
$materials_result = mysqli_query($conn, $materials_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Materials | LankaDrivePrep</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* --- Your existing CSS goes here --- */
    /* I've omitted it for brevity, but you should keep it */
       :root {
      --primary: #F3BD00;
      --secondary: #757575;
      --light: #F3F6F8;
      --dark: #0C2B4B;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #eef3f9;
      margin: 0;
      padding: 0;
      color: #333;
      line-height: 1.6;
    }

    /*** Topbar icons yellow ***/
    .fa-map-marker-alt, .fa-clock, .fa-phone-alt, .fa-envelope {
      color: #F3BD00 !important;
    }

    /*** Navbar ***/
    .navbar.sticky-top {
      top: -100px;
      transition: .5s;
    }

    .navbar .navbar-brand,
    .navbar a.btn {
      height: 80px
    }

    .navbar .navbar-nav .nav-link {
      margin-right: 30px;
      padding: 25px 0;
      color: var(--dark);
      font-weight: 500;
      text-transform: uppercase;
      outline: none;
    }

    .navbar .navbar-nav .nav-link:hover,
    .navbar .navbar-nav .nav-link.active {
      color: var(--primary);
    }

    .navbar .dropdown-toggle::after {
      border: none;
      content: "\f107";
      font-family: "Font Awesome 5 Free";
      font-weight: 900;
      vertical-align: middle;
      margin-left: 8px;
    }

    /*** Navbar brand icon yellow ***/
    .navbar-brand .fa-car {
      color: #F3BD00 !important;
    }

    /*** Get Started button yellow ***/
    .navbar .btn-primary {
      background-color: #F3BD00;
      border-color: #F3BD00;
    }

    .navbar .btn-primary:hover {
      background-color: #d4a000;
      border-color: #d4a000;
    }

    @media (max-width: 991.98px) {
      .navbar .navbar-nav .nav-link  {
        margin-right: 0;
        padding: 10px 0;
      }

      .navbar .navbar-nav {
        border-top: 1px solid #EEEEEE;
      }
    }

    @media (min-width: 992px) {
      .navbar .nav-item .dropdown-menu {
        display: block;
        border: none;
        margin-top: 0;
        top: 150%;
        opacity: 0;
        visibility: hidden;
        transition: .5s;
      }

      .navbar .nav-item:hover .dropdown-menu {
        top: 100%;
        visibility: visible;
        transition: .5s;
        opacity: 1;
      }
    }
    
    header {
      background: linear-gradient(135deg, #002244, #004488);
      color: #fff;
      padding: 3rem 1rem;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      position: relative;
      overflow: hidden;
    }
    
    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100"><polygon fill="rgba(255,255,255,0.1)" points="0,0 1000,0 1000,60 0,100"/></svg>');
      background-size: cover;
    }
    
    header > * {
      position: relative;
      z-index: 1;
    }
    
    h1 {
      color: white;
      margin-bottom: 0.5rem;
      font-size: 2.8rem;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .header-subtitle {
      font-size: 1.3rem;
      color: #cce5ff;
      margin-bottom: 0;
      font-weight: 300;
    }
    
    main {
      padding: 4rem 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .material-section {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
    }
    
    .card {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 8px 32px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: none;
      position: relative;
      overflow: hidden;
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #007BFF, #0056b3);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 16px 40px rgba(0,0,0,0.15);
    }
    
    .card:hover::before {
      transform: scaleX(1);
    }
    
    .card h3 {
      color: #002244;
      margin-top: 0;
      margin-bottom: 1rem;
      font-size: 1.4rem;
      font-weight: 600;
    }
    
    .card-icon {
      font-size: 2.5rem;
      color: #007BFF;
      margin-bottom: 1rem;
    }
    
    .card a {
      text-decoration: none;
      color: #007BFF;
      display: inline-block;
      margin-top: 1rem;
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      transition: all 0.3s ease;
      border: 2px solid transparent;
      margin-right: 0.5rem;
    }
    
    .card a:hover {
      background: #007BFF;
      color: white;
      text-decoration: none;
      border-color: #007BFF;
    }
    
    .download-btn {
      background: #28a745;
      color: white !important;
      border-color: #28a745;
    }
    
    .download-btn:hover {
      background: #218838;
      border-color: #218838;
    }
    
    video, iframe {
      width: 100%;
      height: 200px;
      border: none;
      border-radius: 12px;
      margin-top: 1rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
 .footer .btn.btn-link {
            display: block;
            margin-bottom: 5px;
            padding: 0;
            text-align: left;
            color: var(--light);
            font-weight: normal;
            text-transform: capitalize;
            transition: .3s;
        }

        .footer .btn.btn-link::before {
            position: relative;
            content: "\f105";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            color: var(--light);
            margin-right: 10px;
        }

        .footer .btn.btn-link:hover {
            color: var(--primary);
            letter-spacing: 1px;
            box-shadow: none;
        }

        .copyright {
            background: #092139;
        }

        .copyright a {
            color: var(--primary);
        }

        .copyright a:hover {
            color: var(--light);
        }

        body {
            font-family: 'Work Sans', sans-serif;
            background: #eef3f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background: linear-gradient(to right, #002244, #004488);
            color: #fff;
            padding: 2rem 1rem;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        main {
            padding: 3rem 2rem;
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: whitesmoke;
            margin-bottom: 0.5rem;
            font-size: 2.5rem;
        }

        p.header-subtitle {
            font-size: 1.2rem;
            color: #cce5ff;
        }

        .material-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #002244;
            margin-top: 0;
            font-size: 1.3rem;
        }

        .card a {
            text-decoration: none;
            color: #007BFF;
            display: inline-block;
            margin-top: 0.75rem;
            font-weight: 500;
        }

        .card a:hover {
            text-decoration: underline;
        }

        iframe {
            width: 100%;
            height: 200px;
            border: none;
            border-radius: 8px;
            margin-top: 0.75rem;
        }

        footer {
            text-align: center;
            padding: 2rem 1rem;
            background: #f1f1f1;
            color: #777;
            margin-top: 4rem;
        }
  </style>
</head>
<body>
  <div class="container-fluid bg-dark text-light p-0">
    <div class="row gx-0 d-none d-lg-flex">
      <div class="col-lg-7 px-5 text-start">
        <div class="h-100 d-inline-flex align-items-center me-4">
          <small class="fa fa-map-marker-alt text-primary me-2"></small>
          <small>Colombo, Sri Lanka</small>
        </div>
        <div class="h-100 d-inline-flex align-items-center">
          <small class="far fa-clock text-primary me-2"></small>
          <small>24/7 Online Access</small>
        </div>
      </div>
      <div class="col-lg-5 px-5 text-end">
        <div class="h-100 d-inline-flex align-items-center me-4">
          <small class="fa fa-phone-alt text-primary me-2"></small>
          <small>+94 77 123 4567</small>
        </div>
        <div class="h-100 d-inline-flex align-items-center">
          <small class="fa fa-envelope text-primary me-2"></small>
          <small>support@lankadriveprep.lk</small>
        </div>
      </div>
    </div>
  </div>
  <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center border-end px-4 px-lg-5">
            <h2 class="m-0"><i class="fa fa-car text-primary me-2"></i>Drivin</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="index.html" class="nav-item nav-link">Home</a>
            <a href="about.html" class="nav-item nav-link">About</a>
            <a href="study-materials.html" class="nav-item nav-link active">Study Materials</a>
            <a href="mcq-practice_home.html" class="nav-item nav-link">MCQ Practice</a>
            <a href="mock_exam_home.html" class="nav-item nav-link">Mock Exams</a>
            <a href="contact.html" class="nav-item nav-link">Contact</a>
            <a href="view_ads.php" class="nav-item nav-link">Advertisements</a>
            <a href="profile.php" class="nav-item nav-link">My Profile</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">More</a>
                <div class="dropdown-menu bg-light m-0">
                    <a href="image-evaluation.html" class="dropdown-item">Image Evaluation (AI)</a>
                    <a href="Game_Gamified.html" class="dropdown-item">Game Gamified</a>
                    <a href="FAQs.html" class="dropdown-item">FAQ</a>
                    <a href="lankabot.html" class="dropdown-item">LankaBot Assistant</a>
                    <a href="404.html" class="dropdown-item">404 Page</a>
                </div>
                </div>
                <a href="contact.html" class="nav-item nav-link active">Contact</a>
            </div>
        </div>
    </nav>
    <header>
    <h1>Study Materials</h1>
    <p class="header-subtitle">Prepare for your driving theory exam with comprehensive, interactive content</p>
  </header>

  <main>
    <section class="material-section">
      
      <?php
      if (mysqli_num_rows($materials_result) > 0) {
        // Loop through each row of the study_materials table
        while ($row = mysqli_fetch_assoc($materials_result)) {
          $title = htmlspecialchars($row['title']);
          $filepath = htmlspecialchars($row['filepath']);
      ?>
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-file-pdf"></i>
        </div>
        <h3><?php echo $title; ?></h3>
        <p>Official guide document. Click to view or download.</p>
        <a href="<?php echo $filepath; ?>" target="_blank">
          <i class="fas fa-eye"></i> View PDF
        </a>
        <a href="<?php echo $filepath; ?>" download class="download-btn">
          <i class="fas fa-download"></i> Download
        </a>
      </div>
      <?php
        } // end while loop
      } else {
        // This message will show if the table is empty
        echo "<p>No study materials found.</p>";
      }
      ?>
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-video"></i>
        </div>
        <h3>Practical Driving Demo</h3>
        <p>Step-by-step video demonstration of practical driving techniques and maneuvers.</p>
        <video controls>
          <source src="video/license1.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
        <a href="video/license1.mp4" download class="download-btn">
          <i class="fas fa-download"></i> Download Video
        </a>
      </div>
      
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-play-circle"></i>
        </div>
        <h3>Animated Tutorials</h3>
        <p>Interactive video tutorials covering various driving scenarios and techniques.</p>
        <iframe src="https://www.youtube.com/embed/WS9USCIKu4w" allowfullscreen></iframe>
        <a href="https://www.youtube.com/watch?v=WS9USCIKu4w" target="_blank">
          <i class="fas fa-external-link-alt"></i> Watch Full Playlist
        </a>
      </div>
      
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-traffic-light"></i>
        </div>
        <h3>Traffic Scenarios</h3>
        <p>Real-world traffic situations and how to handle them safely and legally.</p>
        <video controls>
          <source src="video/traffic_video.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
        <a href="video/traffic_video.mp4" download class="download-btn">
          <i class="fas fa-download"></i> Download Video
        </a>
      </div>
      
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-road"></i>
        </div>
        <h3>Understanding Road Markings</h3>
        <p>Complete guide to road markings, their meanings, and proper responses.</p>
        <iframe src="https://www.youtube.com/embed/EMAB7TCJvTo" allowfullscreen></iframe>
        <a href="https://www.youtube.com/watch?v=EMAB7TCJvTo" target="_blank">
          <i class="fas fa-external-link-alt"></i> Watch Video
        </a>
      </div>

    </section>
  </main>

  <div class="container-fluid bg-dark text-light footer my-6 mb-0 py-6 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-3 col-md-6">
          <h4 class="text-white mb-4">Get In Touch</h4>
          <h2 class="text-primary mb-4"><i class="fa fa-car text-white me-2"></i>LankaDrivePrep</h2>
          <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Kurunegala, Sri Lanka</p>
          <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+94 71 234 5678</p>
          <p class="mb-2"><i class="fa fa-envelope me-3"></i>lankadriveprep@gmail.com</p>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4 class="text-light mb-4">Quick Links</h4>
          <a class="btn btn-link" href="about.html">About Us</a>
          <a class="btn btn-link" href="contact.html">Contact Us</a>
          <a class="btn btn-link" href="quiz.html">MCQ Practice</a>
          <a class="btn btn-link" href="mock-exam.html">Mock Exam</a>
          <a class="btn btn-link" href="resources.html">Study Materials</a>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4 class="text-light mb-4">Platform Features</h4>
          <a class="btn btn-link" href="#">Bilingual Content</a>
          <a class="btn btn-link" href="#">Auto-Graded Mock Exams</a>
          <a class="btn btn-link" href="#">Learner Dashboard</a>
          <a class="btn btn-link" href="#">Gamification</a>
          <a class="btn btn-link" href="#">Video Tutorials</a>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4 class="text-light mb-4">Newsletter</h4>
          <form action="">
            <div class="input-group">
              <input type="text" class="form-control p-3 border-0" placeholder="Your Email Address">
              <button class="btn btn-primary">Sign Up</button>
            </div>
          </form>
          <h6 class="text-white mt-4 mb-3">Follow Us</h6>
          <div class="d-flex pt-2">
            <a class="btn btn-square btn-outline-light me-1" href="#"><i class="fab fa-twitter"></i></a>
            <a class="btn btn-square btn-outline-light me-1" href="#"><i class="fab fa-facebook-f"></i></a>
            <a class="btn btn-square btn-outline-light me-1" href="#"><i class="fab fa-youtube"></i></a>
            <a class="btn btn-square btn-outline-light me-0" href="#"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
      <div class="row">
        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
          &copy; <a href="#">LankaDrivePrep</a>, All Rights Reserved.
        </div>
        <div class="col-md-6 text-center text-md-end">
          Developed by <a href="#">L.M.C.J. Rajapaksha (KG/BSCSD/14/44)</a>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>