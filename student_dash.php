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
    <style>
        body {
            background: url("background.jpeg") no-repeat center center/cover;
            background-color: black; /* Set background to solid black */
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .container-fluid {
            background: url("background.jpeg") center center/cover;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 30px;
            margin: 40px auto;
            max-width: 900px;
            transition: transform 0.3s ease;
        }
        .container-fluid:hover {
            transform: translateY(-5px);
        }

        h2, h3, p {
            color: #49b3cb;
            font-weight: 700;
            text-align: center;
        }  

        #content {
            padding: 20px;
        }

        #header {
            color:rgb(7, 35, 63);
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color:rgb(241, 244, 244);
            border-bottom: 1px solid #dee2e6;
        }
       
        .card {
            
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #003366;
            text-align: center;
        }

        .card h4 {
            color: #487cb1;
            font-weight: 600;
        }

        .card p {
            color: #555555;
            font-size: 0.95rem;
        }

        .btn-primary {
            width: 200px;
            height:60px;
            border-color: #003366;
            font-size: 1rem;
            padding: 10px 25px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            background: linear-gradient(135deg, #4baac1, #357e95);
            margin: 10px;
        }

        .btn-primary:hover {
            border-color: #00509e;
            background: linear-gradient(135deg, #358da1, #2a6779);
        }

        .btn-danger {
            font-size: 1rem;
            background: linear-gradient(135deg, #4baac1, #357e95);
            color: white;
            padding: 5px 15px;
        }

        .btn-danger:hover {
            border-color: #00509e;
            background: linear-gradient(135deg, #358da1, #2a6779);
        }

        .info-card {
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #003366;
            position: relative;
            overflow: hidden;
        }

        .info-card h4 {
            color: #487cb1;
            font-weight: 600;
            text-align: center;
        }

        .info-card p {
            color: #555555;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .btn-primary {
                font-size: 0.9rem;
                padding: 8px 20px;
                background: linear-gradient(135deg, #4baac1, #357e95);
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <!-- Main Content -->
            <main id="content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div id="header">
                    <h5><b>Welcome to CampusCare, <?php echo $fullName; ?>! We're here to help.</b></h5>
                    <div>
                        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                    </div>
                </div>
                

                <!-- Main Dashboard Card -->
                <div class="card justify-content-center">
                    <img src="logo.jpg" alt="CampusCare Logo" class="img-fluid" style="max-height: 100px; width: auto; display: block; margin: 0 auto;">
                    <p>Easily file grievances and track their resolution progress.</p>
                    <!-- Buttons placed horizontally -->
                    <div class="d-flex justify-content-center">
                        <a href="student_dashboard.html" class="btn btn-primary">Submit a Grievance</a>
                        <a href="student_history.php" class="btn btn-primary">View Past Grievances</a>
                    </div>
                    
                </div>

                <h2>Quick Tip</h2>
                <p>Be specific and concise when describing your grievance. This helps us address your concerns more efficiently.</p>
            </main>
            
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
