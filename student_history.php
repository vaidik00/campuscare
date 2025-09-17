<?php
session_start();
include 'db.php';

// Ensure the user is logged in as a student
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["user_id"];

// ✅ Fetch grievances submitted by the student, ordered by latest first
$stmt = $conn->prepare("SELECT * FROM grievances WHERE student_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$grievances = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        }
        .container {
            max-width: 100%;
            overflow-x: auto;
        }
        h2 {
            text-align: center;
            color: #49b3cb;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeIn 2s ease-out;
        }
        .btn-primary {
            background-color: rgb(48, 106, 183);
            color: rgb(255, 255, 255);
            box-shadow: 0 0 10px rgba(73, 179, 203, 0.4);
            transition: background-color 0.3s;
        }
        .btn-primary:hover {
            background-color: #3a3a3a;
            box-shadow: 0 0 15px rgba(73, 179, 203, 0.6);
        }
        .table th {
            background-color: rgba(0, 0, 0, 0.9);
            color: #49b3cb;
            letter-spacing: 1px;
        }
        .table td {
            vertical-align: middle;
            color: black;
            box-shadow: 0 0 10px rgba(73, 179, 203, 0.4);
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
        <h2>Your Grievances</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Grievance Type</th>
                    <th>Description</th>
                    <th>Attachment</th>
                    <th>Status</th>
                    <th>Chat</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $grievances->fetch_assoc()) { ?>
                    <tr>
                        <td><?= ucfirst($row['grievance_type']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <?php if ($row['attachment']) { ?>
                                <a href="<?= $row['attachment'] ?>" target="_blank" class="btn btn-primary btn-sm">View File</a>
                            <?php } else { echo "No Attachment"; } ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['status']) ?></strong></td>
                        <td>
                            <a href="view_chat.php?grievance_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Open Chat</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
