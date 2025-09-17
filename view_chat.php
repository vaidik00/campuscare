<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$grievance_id = $_GET['grievance_id'] ?? null;

if (!$grievance_id) {
    die("Invalid grievance ID");
}

// Fetch grievance details
$stmt = $conn->prepare("SELECT grievance_type FROM grievances WHERE id = ?");
$stmt->bind_param("i", $grievance_id);
$stmt->execute();
$result = $stmt->get_result();
$grievance = $result->fetch_assoc();
$stmt->close();

// Fetch messages
$stmt = $conn->prepare("SELECT messages.*, users.name FROM messages JOIN users ON messages.sender_id = users.id WHERE messages.grievance_id = ? ORDER BY sent_at ASC");
$stmt->bind_param("i", $grievance_id);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();

// Handle message submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["message"])) {
    $message = trim($_POST["message"]);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (grievance_id, sender_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $grievance_id, $user_id, $message);
        $stmt->execute();
        $stmt->close();

        header("Location: view_chat.php?grievance_id=" . $grievance_id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - <?= ucfirst($grievance['grievance_type']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('b2.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #49b3cb;
        }

        h3 {
            color: #49b3cb;
        }

        .chat-box {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
        }

        .chat-message {
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 5px;
        }

        .sent {
            background-color: #e0f1d2;
            text-align: right;
        }

        .received {
            background-color: #f1f0f0;
            text-align: left;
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
    </style>
</head>
<body>
    <div class="container mt-4">
        <h3>Chat for <?= ucfirst($grievance['grievance_type']) ?> Issue</h3>
        <div class="chat-box">
            <?php while ($row = $messages->fetch_assoc()) { ?>
                <div class="chat-message <?= $row['sender_id'] == $user_id ? 'sent' : 'received' ?>">
                    <strong><?= htmlspecialchars($row['name']) ?>:</strong> <?= htmlspecialchars($row['message']) ?>
                    <br><small><?= $row['sent_at'] ?></small>
                </div>
            <?php } ?>
        </div>

        <form method="POST" class="mt-3">
            <textarea name="message" class="form-control" required placeholder="Type a message..."></textarea>
            <button type="submit" class="btn btn-primary mt-2">Send</button>
        </form>
    </div>
</body>
</html>
