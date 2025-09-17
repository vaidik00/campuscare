<?php
include 'db.php'; // Database connection

// Start session
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Check if passwords match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        header("Location: login.html ");
        exit();
    } else {
        $_SESSION['error'] = "Error: Could not register.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Grievance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: url("b2.jpg") no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container-fluid {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .left-side {
            background: linear-gradient(135deg, #000000, #302f2f);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
            border-radius: 12px 0 0 12px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.08);
        }

        .left-side img {
            width: 208px;
            height: 120px;
            margin-bottom: 30px;
            border-radius: 7px;
            transition: transform 0.5s ease;
        }

        .left-side img:hover {
            transform: scale(1.1);
        }

        .left-side h1 {
            font-size: 30px;
        }

        .register-card {
            width: 100%;
            max-width: 419px;
            border-radius: 11px;
            background: rgba(30, 30, 30, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .register-card-body {
            padding: 50px;
            color: #fff;
        }

        .register-card-body h2 {
            text-align: center;
        }

        .register-footer {
            text-align: center;
        }

        .form-group {
            width: 100%;
            margin-bottom: 25px;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease-in-out;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #49b3cb;
            outline: none;
            box-shadow: 0 0 8px rgba(73, 179, 203, 0.5);
        }

        .btn-custom {
            width: 100%;
            background: linear-gradient(135deg, #4baac1, #357e95);
            color: white;
            border-radius: 8px;
            padding: 14px;
            font-size: 18px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, #358da1, #2a6779);
            box-shadow: 0 0px 10px rgba(61, 85, 91, 0.5);
            transform: scale(1.02);
        }

        h1,
        h2,
        label {
            color: #49b3cb;
        }

        .register-footer a {
            color: #49b3cb;
            font-weight: 500;
            transition: color 0.3s ease-in-out;
        }

        .register-footer a:hover {
            color: #36859b;
        }

        .error-msg {
            color: red;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }

        @media (max-width: 992px) {
            .container-fluid {
                flex-direction: column;
                height: auto;
                padding: 20px;
            }

            .left-side {
                width: 100%;
                border-radius: 12px 12px 0 0;
                padding: 30px;
            }

            .register-card {
                border-radius: 0 0 12px 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="left-side">
            <img src="logo.jpg" alt="Logo">
            
        </div>
        <div class="register-card">
            <div class="register-card-body">
                <h2>Register</h2>
                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn-custom">Register</button>
                </form>
            </div>
            <div class="register-footer">
                Already have an account? <a href="login.html">Login</a>
            </div>
        </div>
    </div>
</body>

</html>
