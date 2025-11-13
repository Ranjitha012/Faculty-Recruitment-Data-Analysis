<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $branch = $_POST['branch'];

    if ($_POST['password'] != $_POST['confirm_password']) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, dob, email, password, role, branch) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $dob, $email, $password, $role, $branch);
        
        if ($stmt->execute()) {
            echo "<script>alert('User added successfully.'); window.location.href='admin.php';</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        /* Reset & base styles */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #121212;
    color: #fff;
}

/* Page title */
h1 {
    text-align: center;
    margin-top: 30px;
    color: #00ffc3;
}

/* Form styling */
form {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px;
    background-color: #1e1e1e;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0, 255, 195, 0.2);
}

/* Input fields & selects */
input[type="text"],
input[type="email"],
input[type="date"],
input[type="password"],
select {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    background-color: #2a2a2a;
    border: 1px solid #444;
    border-radius: 8px;
    color: #fff;
}

/* Buttons */
button {
    padding: 12px 20px;
    margin: 5px 0;
    background-color: #00ffc3;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #00cfa3;
}

/* Loader animation */
.loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #121212;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.loader::after {
    content: "";
    width: 60px;
    height: 60px;
    border: 6px solid #00ffc3;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* Container for page content */
.container {
    display: none; /* Not used here, but reserved if needed */
}

/* Button links */
a button {
    display: inline-block;
    margin: 10px 10px 20px;
}

/* Spinner animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Responsive */
@media (max-width: 600px) {
    form {
        padding: 20px;
    }
    h1 {
        font-size: 24px;
    }
}

        </style>
</head>
<body>
    <div class="loader" id="loader"></div>
    <div class="container">
        <!-- your page content here -->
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
    <h1>Add User</h1>
    
    <!-- Back to Dashboard & Logout Buttons -->
    <a href="admin.php">
        <button>Back to Dashboard</button>
    </a>
    <a href="logout.php" style="float: right;">
        <button>Logout</button>
    </a>
    
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="date" name="dob" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <select name="branch" required>
            <option value="CSE">CSE</option>
            <option value="ECE">ECE</option>
            <option value="MECH">MECH</option>
            <option value="CIVIL">CIVIL</option>
        </select><br>
        <select name="role" required>
            <option value="staff">Staff</option>
            <option value="principal">Principal</option>
        </select><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
        <button type="submit">Add User</button>
    </form>
</body>
</html>
