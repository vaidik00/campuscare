<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $grievance_type = $_POST["grievance_type"];
    $description = trim($_POST["description"]);
    $attachment = null;

    // File upload handling
    if (!empty($_FILES["attachment"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["attachment"]["name"]);
        
        // Move the uploaded file
        if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $target_file)) {
            $attachment = $target_file;
        }
    }

    // Insert grievance
    $stmt = $conn->prepare("INSERT INTO grievances (student_id, grievance_type, description, attachment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $grievance_type, $description, $attachment);

    if ($stmt->execute()) {
        $message = "Grievance submitted successfully!";
    } else {
        $message = "Error submitting grievance.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Grievance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: url("background.jpeg") no-repeat center center/cover;
            background-color: black;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            background: linear-gradient(135deg, rgba(30, 30, 30, 0.9), rgba(50, 50, 50, 0.95));
            
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 30px;
            margin: 40px auto 40px auto;
            max-width: 900px;
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2,
        h3,
        p {
            color: #49b3cb;
            font-weight: 700;
            text-align: center;
        }

        .btn-primary {
            border-color: #003366;
            font-size: 1rem;
            padding: 10px 25px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            background: linear-gradient(135deg, #4baac1, #357e95);
        }

        .btn-primary:hover {
            border-color: #00509e;
            background: linear-gradient(135deg, #358da1, #2a6779);
        }

        .form-label {
            font-weight: 600;
            color: #358da1;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #49b3cb;
            outline: none;
            box-shadow: 0 0 8px rgba(73, 179, 203, 0.5);
        }

        .radio-group {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping */
            gap: 2rem; /* Space between the radio items */
            justify-content: center; /* Center items horizontally */
        }

        .radio-item {
            display: flex;
            align-items: center;
            font-size: 1rem;
            padding: 5px 10px;
            background: #f1f5f8;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease, transform 0.3s ease;
            min-width: 150px; /* Minimum width for each item */
        }

        .radio-item:hover {
            background: #e0e7ff;
            transform: translateX(5px);
        }

        .radio-item input {
            margin-right: 10px;
            width: 20px;
            height: 20px;
        }

        /* Make sure that the last button is centered */
        .radio-item:nth-child(5) {
            flex-basis: 20%; /* Take full width in the last row */
            text-align: center;
        }

        .info-card {
            background: #f9fafb;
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
    <div class="container mt-4">
        <h2>CampusCare</h2>
        <?php if ($message) { echo "<div class='alert alert-info'>$message</div>"; } ?>
        <div class="text-muted">
            <p>Easily file grievances and track their resolution progress.</p>
        </div>
        <div class="info-card">
            <h4>Quick Tip</h4>
            <p>Be specific and concise when describing your grievance. This helps us address your concerns more efficiently.</p>
        </div>
        <h3 class="mt-4">File a Grievance</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="grievance_type" class="form-label">Category</label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" id="website" name="grievance_type" value="attendance">
                        <i class="fas fa-laptop"></i>
                        <label for="website">Attendance Issue</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="canteen" name="grievance_type" value="canteen">
                        <i class="fas fa-utensils"></i>
                        <label for="canteen">Canteen Food</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="exam" name="grievance_type" value="faculty">
                        <i class="fas fa-pen"></i>
                        <label for="exam">Faculty Issues</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="library" name="grievance_type" value="library">
                        <i class="fas fa-book"></i>
                        <label for="library">Library Resources</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="other" name="grievance_type" value="Other">
                        <i class="fas fa-ellipsis-h"></i>
                        <label for="other">Other</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Attach Image/Video (Optional):</label>
                <input type="file" name="attachment" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary mt-3">Submit Grievance</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
