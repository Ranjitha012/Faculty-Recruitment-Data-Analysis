<?php
include 'db.php';
session_start();

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if job ID is provided
if (!isset($_GET['id'])) {
    echo "Invalid job ID.";
    exit();
}

$job_id = $_GET['id'];

// Fetch existing job details
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Job not found.";
    exit();
}

$job = $result->fetch_assoc();

// Update job details when the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $qualification = $_POST['qualification'];
    $branch = $_POST['branch'];
    $last_date = $_POST['last_date'];

    $updateStmt = $conn->prepare("UPDATE jobs SET title = ?, description = ?, qualification = ?, branch = ?, last_date = ? WHERE id = ?");
    $updateStmt->bind_param("sssssi", $title, $description, $qualification, $branch, $last_date, $job_id);

    if ($updateStmt->execute()) {
        echo "Job updated successfully!";
        header("Location: admin.php"); // Redirect to admin dashboard
        exit();
    } else {
        echo "Error updating job: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Job</title>
    <style>
        /* General Body Styling */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #121212;
    color: #ffffff;
    padding: 20px;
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
    margin: auto;
    background-color: #1e1e1e;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0, 255, 200, 0.1);
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Heading */
h1 {
    text-align: center;
    color: #00ffc3;
    margin-bottom: 20px;
}

/* Form Styles */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

label {
    font-weight: bold;
    color: #00ffc3;
}

input[type="text"],
input[type="date"],
textarea,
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

textarea {
    height: 100px;
    resize: vertical;
}

button {
    padding: 10px 20px;
    background-color: #28a745;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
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
    <h1>Edit Job</h1>
    <form method="POST" action="">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo $job['title']; ?>" required><br>

        <label>Description:</label>
        <textarea name="description" required><?php echo $job['description']; ?></textarea><br>

        <label>Qualification:</label>
        <input type="text" name="qualification" value="<?php echo $job['qualification']; ?>" required><br>

        <label>Branch:</label>
        <select name="branch" required>
            <option value="CSE" <?php if ($job['branch'] == "CSE") echo "selected"; ?>>CSE</option>
            <option value="ECE" <?php if ($job['branch'] == "ECE") echo "selected"; ?>>ECE</option>
            <option value="MECH" <?php if ($job['branch'] == "MECH") echo "selected"; ?>>MECH</option>
            <option value="CIVIL" <?php if ($job['branch'] == "CIVIL") echo "selected"; ?>>CIVIL</option>
        </select><br>

        <label>Last Date:</label>
        <input type="date" name="last_date" value="<?php echo $job['last_date']; ?>" required><br>

        <button type="submit">Update Job</button>
        <a href="admin.php"><button type="button">Cancel</button></a>
    </form>
</body>
</html>
