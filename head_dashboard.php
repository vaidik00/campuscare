<?php
session_start();
include 'db.php';

// Ensure the user is logged in and is a head
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "head") {
    header("Location: login.php");
    exit();
}

$head_id = $_SESSION["user_id"];

// Get assigned grievance type
$stmt = $conn->prepare("SELECT assigned_grievance_type FROM users WHERE id = ?");
$stmt->bind_param("i", $head_id);
$stmt->execute();
$result = $stmt->get_result();
$head = $result->fetch_assoc();
$stmt->close();

$grievance_type = $head['assigned_grievance_type'];

// Fetch grievances of this type
$stmt = $conn->prepare("SELECT grievances.*, users.name FROM grievances JOIN users ON grievances.student_id = users.id WHERE grievances.grievance_type = ?");
$stmt->bind_param("s", $grievance_type);
$stmt->execute();
$grievances = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Head Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet"> <!-- Custom CSS -->
    <style>
        body {
            background: url('b2.jpg') no-repeat center center fixed;
            background-size: cover; 
            background-color: #0d0d0d;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            height: 100vh;
            width: 100vw;
        }
        h2 {
            color: #49b3cb;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
            font-weight: 500;
        }
        .table th {
            background-color: rgba(0, 0, 0, 0.9);
            color: #49b3cb;
        }
        .table td {
            vertical-align: middle;
            color: black;
            box-shadow: 0 0 10px rgba(73, 179, 203, 0.4);
        }
        .btn-primary, .btn-outline-primary {
            background-color: rgb(48, 106, 183);
            color: rgb(255, 255, 255);
            box-shadow: 0 0 10px rgba(73, 179, 203, 0.4);
        }
        .btn-primary:hover, .btn-outline-primary:hover {
            background-color: #3a3a3a;
            box-shadow: 0 0 15px rgba(73, 179, 203, 0.6);
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4">Grievances for <?= ucfirst($grievance_type) ?> Issues</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle text-center">
            <thead>
            <tr>
                <th>Student</th>
                <th>Description</th>
                <th>Attachment</th>
                <th>Chat</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $grievances->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <?php if ($row['attachment']) { ?>
                            <a href="<?= htmlspecialchars($row['attachment']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                        <?php } else { echo "No Attachment"; } ?>
                    </td>
                    <td>
                        <a href="view_chat.php?grievance_id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Open Chat</a>
                    </td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
