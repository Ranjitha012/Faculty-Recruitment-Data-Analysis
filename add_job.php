<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $qualification = implode(", ", $_POST['qualification']);
    $branch = $_POST['branch'];
    $last_date = $_POST['last_date'];
    $posted_by = 1; // Change this dynamically based on the logged-in user

    $stmt = $conn->prepare("INSERT INTO jobs (title, description, qualification, branch, last_date, posted_by) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $title, $description, $qualification, $branch, $last_date, $posted_by);
    
    if ($stmt->execute()) {
        echo "Job added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Job</title>
    <style>
        /* Base Reset */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #121212;
    color: #ffffff;
}

/* Page Title */
h1 {
    text-align: center;
    margin-top: 30px;
    color: #00ffc3;
}

/* Form Container */
form {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background-color: #1e1e1e;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0, 255, 195, 0.2);
}

/* Form Inputs */
input[type="text"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    background-color: #2a2a2a;
    border: 1px solid #444;
    border-radius: 8px;
    color: #fff;
    resize: vertical;
}

/* Textarea style */
textarea {
    height: 100px;
}

/* Buttons */
button {
    padding: 12px 20px;
    margin-top: 10px;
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

/* Loader */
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

/* Link Button Wrapper */
a button {
    margin: 10px 10px 20px;
}

/* Loader Spinner Animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Responsive */
@media (max-width: 768px) {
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
        <a href="admin.php">
        <button>Back to Dashboard</button>
    </a>
    <a href="logout.php" style="float: right;">
        <button>Logout</button>
    </a>

    <h1>Add Job</h1>
    <form method="POST" action="" enctype="multipart/form-data">
        <label>Job Title:</label>
        <input type="text" name="title" placeholder="Enter job title" required><br>
        
        <label>Job Description:</label>
        <textarea name="description" placeholder="Enter job description" required></textarea><br>
        
        <label>Required Qualification:</label>
        <select name="qualification[]" multiple required>
            <option value="SSLC">SSLC</option>
            <option value="10+2">10+2</option>
            <option value="Diploma">Diploma</option>
            <option value="Engineering Degree">Engineering Degree</option>
            <option value="M.E">M.E</option>
            <option value="MCA">MCA</option>
            <option value="MBA">MBA</option>
            <option value="M.Com">M.Com</option>
            <option value="PhD">PhD</option>
            <option value="Others">Others</option>
        </select><br>
        
        <label>Branch:</label>
        <select name="branch" required>
            <option value="CSE">CSE</option>
            <option value="ECE">ECE</option>
            <option value="MECH">MECH</option>
            <option value="CIVIL">CIVIL</option>
        </select><br>
        
        <label>Last Date to Apply:</label>
        <input type="date" name="last_date" required><br>
        
        <button type="submit">Add Job</button>
    </form>
</body>
</html>