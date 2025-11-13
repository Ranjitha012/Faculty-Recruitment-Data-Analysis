<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['branch'] = $user['branch'];
        
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } elseif ($user['role'] == 'staff') {
            header("Location: staff_dashboard.php");
        } elseif ($user['role'] == 'principal') {
            header("Location: principal_dashboard.php");
        } else {
            header("Location: apply_job.php"); // Redirect regular users to job application
        }
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Job Portal</title>
    <style>
        /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Dark Mode Background */
body {
    background-color: #121212;
    color: #ffffff;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Loader */
.loader {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(18, 18, 18, 0.9);
    z-index: 9999;
}

.loader::after {
    content: "";
    display: block;
    position: absolute;
    top: 50%;
    left: 50%;
    width: 60px;
    height: 60px;
    margin: -30px 0 0 -30px;
    border: 6px solid #00ffc3;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* Animation for Loader */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Container */
.container {
    width: 100%;
    max-width: 400px;
    padding: 30px;
    background-color: #1e1e1e;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0, 255, 200, 0.2);
}

/* Animate Form Box */
.form-box.animate {
    animation: fadeIn 1s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #00ffc3;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

input {
    padding: 10px;
    border: none;
    border-radius: 8px;
    background-color: #2c2c2c;
    color: #ffffff;
    outline: none;
    transition: all 0.3s;
}

input:focus {
    background-color: #3a3a3a;
    box-shadow: 0 0 5px #00ffc3;
}

button {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background-color: #00ffc3;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background-color: #00d6a1;
}

p {
    text-align: center;
    font-size: 14px;
    color: #ccc;
}

a {
    color: #00ffc3;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.error-msg {
    background: #ff4d4d;
    color: #fff;
    padding: 8px;
    margin-bottom: 10px;
    border-radius: 6px;
    text-align: center;
}

        </style>
</head>
<body>
    <!-- Loader -->
    <div class="loader" id="loader"></div>

    <div class="container">
        <div class="form-box animate">
            <h1>Login</h1>

            <?php if (isset($error)) { echo "<p class='error-msg'>$error</p>"; } ?>

            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <button type="submit">Login</button>
            </form>
            <p style="margin-top: 10px;">Don't have an account? <a href="register_user.php">Register here</a></p>
        </div>
    </div>

    <script>
        document.onreadystatechange = function () {
            const loader = document.getElementById("loader");
            if (document.readyState !== "complete") {
                loader.style.display = "block";
            } else {
                loader.style.display = "none";
            }
        };
    </script>
</body>
</html>
