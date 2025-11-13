<?php
include 'db.php';
session_start();

$message = ""; // For popup messages

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = "applicant";

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        // Check for duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already in use!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, dob, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $dob, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        /* Your existing styles */
        <?= /* copy your full style from previous code */ "" ?>
        
        /* Popup Modal */
        .popup-overlay {
            display: <?= empty($message) ? 'none' : 'flex' ?>;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-box {
            background: #1e1e1e;
            color: #fff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px #03dac6;
        }

        .popup-box button {
            padding: 10px 20px;
            background-color: #03dac6;
            color: #000;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .popup-box button:hover {
            background-color: #018786;
        }
/* General Page Styling */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #121212;
    color: #ffffff;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    animation: fadeIn 1s ease-in;
}

h1, h2, h3 {
    text-align: center;
}

/* Container for Forms */
.form-container, .content-box {
    background: #1e1e1e;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    max-width: 400px;
    width: 90%;
    text-align: center;
}

input, select, button {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 5px;
}

input, select {
    background-color: #2c2c2c;
    color: white;
}

button {
    background-color: #03dac6;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #018786;
}

a {
    color: #03dac6;
    text-decoration: none;
    transition: color 0.3s ease;
}

a:hover {
    color: #ffffff;
}

/* Index Page Styling */
.index-container {
    position: relative;
    height: 100vh;
    width: 100vw;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
    z-index: 2;
}

video.background-video {
    position: fixed;
    right: 0;
    bottom: 0;
    min-width: 100%;
    min-height: 100%;
    z-index: -1;
    object-fit: cover;
    filter: brightness(0.4);
}

/* Tables */
table {
    border-collapse: collapse;
    width: 90%;
    margin-top: 20px;
    background: #1e1e1e;
    color: #fff;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: left;
}

th {
    background-color: #03dac6;
    color: black;
}

td {
    border-bottom: 1px solid #333;
}

/* Animations */
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Loading Spinner */
.loader {
    border: 8px solid #2c2c2c;
    border-top: 8px solid #03dac6;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
    margin: 30px auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Button Container */
.button-row {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

/* Responsive */
@media screen and (max-width: 768px) {
    .form-container, .content-box, table {
        width: 95%;
    }
}

        </style>
</head>
<body class="dark">
    <!-- Popup Modal -->
    <div class="popup-overlay" id="popup">
        <div class="popup-box">
            <p><?= htmlspecialchars($message) ?></p>
            <button onclick="document.getElementById('popup').style.display='none'">OK</button>
        </div>
    </div>

    <div class="form-container">
        <h2>Register to Apply for Jobs</h2>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required><br>
            <input type="date" name="dob" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
