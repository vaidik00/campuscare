<?php
// Assuming you have already started a session and retrieved the user's full name
session_start();
$fullName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #121212;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }
        #sidebar {
            height: 100vh;
            background: linear-gradient(145deg, #232323, #1b1b1b);
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.6);
        }
        #sidebar .nav-link {
            color: #49b3cb;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.3s ease;
        
        }
        #sidebar .nav-link:hover {
            color: #fff;
            background:rgb(56, 114, 128);
            transform: scale(1.05);
          
        }
        #content {
            padding: 30px;
            animation: slideIn 1s ease;
            text-align: center;
        }
        #header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: #1f1f1f;
            border-bottom: 2px solid #49b3cb;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.6);
            transition: all 0.3s ease;
        }
       
        .img-fluid {
            width: 230px;
            height: 150px;
            margin: 20px auto;
            display: block;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.7);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .img-fluid:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.9);
        }
        h2, p {
            text-align: center;
            margin: 20px auto;
            max-width: 800px;
            color: #49b3cb;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            line-height: 1.8;
            animation: fadeIn 2s ease-out;
        }
        p {
           
            font-size: 1.2em; /* Slightly larger font size for the paragraph */
            color: #fff; /* Dark grey text for better readability */
            line-height: 1.6; /* Increased line-height for better spacing */
            margin-top: 20px;
            max-width: 800px; /* Max width to avoid long lines */
            margin-left: auto;
            margin-right: auto;
            font-family: 'Poppins', sans-serif; /* Changed font */
            animation: fadeIn 2s ease-out;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Added shadow to p */
        }
       
        #header h5 {
            color: #49b3cb;
        }
        .btn {
            background: #49b3cb;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .btn:hover {
            background:rgb(47, 125, 141);
            transform: translateY(-3px);
        }
       
        @keyframes fadeIn {
            5% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h4 {
            animation: fadeIn 2s ease-out;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky">
                    <h4 class="text-white px-3 py-3 text-center"><b>CampusCare</b></h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="submit_grievance.php">
                            <i class="fas fa-file-upload"></i>
</i><b>  Submit a Grievance</b>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="student_history.php">
                                <i class="fas fa-history"></i><b>  View past Grievances</b>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main id="content" class="col-md-9 ms-sm-auto col-lg-10">
                <div id="header">
                    <h5><b>Welcome, <?php echo $fullName; ?>!</b></h5>
                    <div>
                        <a href="logout.php" class="btn">Logout</a>
                    </div>
                </div>
                <img src="cc_bg.png" alt="CampusCare Logo" class="img-fluid">
                <h2><b>Welcome to Your Dashboard</b></h2>
                <p><b>At CampusCare, we believe that your feedback is crucial to creating a better campus environment.
                     We encourage you to submit grievances related to any concerns you have, whether it's related to facilities,
                      services, or any other issue. Our aim is to address your concerns in a timely and efficient manner,
                       ensuring that your voice is heard and acted upon.</b></p>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
