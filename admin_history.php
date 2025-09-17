<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["grievance_id"], $_POST["status"])) {
    $grievance_id = $_POST["grievance_id"];
    $new_status = $_POST["status"];

    $stmt = $conn->prepare("UPDATE grievances SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $grievance_id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit();
}

// ✅ Updated query to show latest grievances first
$stmt = $conn->prepare("SELECT grievances.*, users.name FROM grievances JOIN users ON grievances.student_id = users.id ORDER BY grievances.id DESC");
$stmt->execute();
$grievances = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grievance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url("b2.jpg") no-repeat center center/cover;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: white;
        }

        .dashboard-container {
            background: rgba(30, 30, 30, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 12px;
            padding: 30px;
            margin-top: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #49b3cb;
            margin-bottom: 25px;
        }

        table {
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #357e95;
            color: white;
        }

        td {
            background-color: rgba(255, 255, 255, 0.03);
            color: white;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #49b3cb;
            outline: none;
            box-shadow: 0 0 8px rgba(73, 179, 203, 0.5);
        }

        .btn-success, .btn-primary {
            font-weight: 600;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        .btn-success {
            background: linear-gradient(135deg, #4baac1, #357e95);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #358da1, #2a6779);
            box-shadow: 0 0px 10px rgba(61, 85, 91, 0.5);
            transform: scale(1.02);
        }

        .btn-primary {
            background-color: #49b3cb;
        }

        .btn-primary:hover {
            background-color: #36859b;
        }

        a {
            color: #49b3cb;
        }

        a:hover {
            color: #36859b;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            table {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container dashboard-container">
        <h2>Manage Grievances</h2>
        <table class="table table-bordered text-white">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Grievance Type</th>
                    <th>Description</th>
                    <th>Attachment</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <th>Chat</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $grievances->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= ucfirst($row['grievance_type']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <?php if ($row['attachment']) { ?>
                                <a href="<?= $row['attachment'] ?>" target="_blank">View File</a>
                            <?php } else { echo "No Attachment"; } ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['status']) ?></strong></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="grievance_id" value="<?= $row['id'] ?>">
                                <select name="status" class="form-control">
                                    <option value="Pending" <?= $row['status'] == "Pending" ? "selected" : "" ?>>Pending</option>
                                    <option value="In Progress" <?= $row['status'] == "In Progress" ? "selected" : "" ?>>In Progress</option>
                                    <option value="Resolved" <?= $row['status'] == "Resolved" ? "selected" : "" ?>>Resolved</option>
                                    <option value="Rejected" <?= $row['status'] == "Rejected" ? "selected" : "" ?>>Rejected</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success mt-2">Update</button>
                            </form>
                        </td>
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
