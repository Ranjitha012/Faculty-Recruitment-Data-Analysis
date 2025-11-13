<?php
include 'db.php';
session_start();

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if user ID is provided
if (!isset($_GET['id'])) {
    echo "Invalid user ID.";
    exit();
}

$user_id = $_GET['id'];

// Fetch existing user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "User not found.";
    exit();
}

$user = $result->fetch_assoc();

// Update user details when the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $branch = $_POST['branch'];

    $updateStmt = $conn->prepare("UPDATE users SET name = ?, dob = ?, email = ?, role = ?, branch = ? WHERE id = ?");
    $updateStmt->bind_param("sssssi", $name, $dob, $email, $role, $branch, $user_id);

    if ($updateStmt->execute()) {
        echo "User updated successfully!";
        header("Location: admin.php"); // Redirect to admin dashboard
        exit();
    } else {
        echo "Error updating user: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
     <title>Edit User</title>
    <style>
        /* General Body Styling */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #121212;
    color: #ffffff;
}

/* Loader */
.loader {
    position: fixed;
    width: 100vw;
    height: 100vh;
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
    border-top: 6px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Container */
.container {
    max-width: 600px;
    margin: 80px auto;
    background-color: #1e1e1e;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0, 255, 200, 0.15);
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Heading */
h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #00ffc3;
}

/* Form Styling */
form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

label {
    font-weight: bold;
    margin-bottom: 5px;
    color: #00ffc3;
}

input[type="text"],
input[type="email"],
input[type="date"],
select {
    padding: 10px;
    border-radius: 8px;
    border: none;
    background-color: #2a2a2a;
    color: #fff;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
}

/* Buttons */
button {
    padding: 12px 20px;
    background-color: #28a745;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    background-color: #218838;
    transform: scale(1.03);
}

button[type="button"] {
    background-color: #dc3545;
    margin-left: 10px;
}

button[type="button"]:hover {
    background-color: #c82333;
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

<body>
    <h1>Edit User</h1>
    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br>

        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?php echo $user['dob']; ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br>

        <label>Branch:</label>
        <select name="branch" required>
            <option value="CSE" <?php if ($user['branch'] == "CSE") echo "selected"; ?>>CSE</option>
            <option value="ECE" <?php if ($user['branch'] == "ECE") echo "selected"; ?>>ECE</option>
            <option value="MECH" <?php if ($user['branch'] == "MECH") echo "selected"; ?>>MECH</option>
            <option value="CIVIL" <?php if ($user['branch'] == "CIVIL") echo "selected"; ?>>CIVIL</option>
        </select><br>

        <label>Role:</label>
        <select name="role" required>
            <option value="staff" <?php if ($user['role'] == "staff") echo "selected"; ?>>Staff</option>
            <option value="principal" <?php if ($user['role'] == "principal") echo "selected"; ?>>Principal</option>
        </select><br>

        <button type="submit">Update User</button>
        <a href="admin.php"><button type="button">Cancel</button></a>
    </form>
</body>
</html>
