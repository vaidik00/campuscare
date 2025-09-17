<?php
session_start();
include 'db.php';

// Ensure only admin can access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Fetch all users who are not admins
$result = $conn->query("SELECT id, name, role, assigned_grievance_type FROM users WHERE role != 'admin'");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST["user_id"];
    $grievance_type = $_POST["grievance_type"];

    // Update user role to 'head' and assign grievance type
    $stmt = $conn->prepare("UPDATE users SET role = 'head', assigned_grievance_type = ? WHERE id = ?");
    $stmt->bind_param("si", $grievance_type, $user_id);

    if ($stmt->execute()) {
        $message = "Head assigned successfully!";
    } else {
        $message = "Error assigning head.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Head</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('b2.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #0d0d0d;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.5s ease-in-out;
            overflow-x: hidden;
            overflow-y: hidden;
            margin: 0;
            padding: 20px;
            height: 100vh;
            width: 100vw;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            max-width: 100%;
            overflow-x: auto;
            text-align: center;
        }

        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            position: absolute;
            top: -65px;
        }

        .form-box {
            width: 400px;
        }

        h2 {
            color: #49b3cb;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeIn 2s ease-out;
        }

        .btn-primary, .btn-success {
            background-color: #49b3cb;
            color: rgb(255, 255, 255);
            box-shadow: 0 0 10px rgba(73, 179, 203, 0.4);
            transition: background-color 0.3s;
            border: none;
        }

        .btn-primary:hover, .btn-success:hover {
            background-color: #346879;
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
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Assign Head to Grievance Type</h2>
    </div>

    <?php if (isset($message)) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <div class="form-container">
        <div class="form-box">
            <form method="POST">
                <label>Select User:</label>
                <select name="user_id" class="form-control" required>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <option value="<?= $row['id'] ?>">
                            <?= $row['name'] ?> (<?= $row['role'] == 'head' ? 'Head - ' . ucfirst($row['assigned_grievance_type']) : 'Student' ?>)
                        </option>
                    <?php } ?>
                </select>

                <label class="mt-2">Assign Grievance Type:</label>
                <select name="grievance_type" class="form-control" required>
                    <option value="attendance">Attendance Issue</option>
                    <option value="canteen">Canteen Issue</option>
                    <option value="library">Library Issue</option>
                    <option value="faculty">Faculty Issue</option>
                    <option value="other">Other</option>
                </select>

                <button type="submit" class="btn btn-success mt-3">Assign Head</button>
            </form>
        </div>
    </div>
</body>
</html>
