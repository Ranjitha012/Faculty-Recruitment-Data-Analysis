<?php 
include 'db.php'; 
session_start(); 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { 
    header("Location: login.php"); 
    exit(); 
}  

$jobStmt = $conn->prepare("SELECT * FROM jobs"); 
$jobStmt->execute(); 
$jobResult = $jobStmt->get_result();  

$userStmt = $conn->prepare("SELECT * FROM users"); 
$userStmt->execute(); 
$userResult = $userStmt->get_result(); 
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        /* Dark Background and Font */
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
    max-width: 1200px;
    margin: 0 auto;
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Headings */
h1, h2 {
    text-align: center;
    color: #00ffc3;
    margin-bottom: 20px;
}

/* Navigation Buttons */
a.button-link, a[href*="add_"], a[href="logout.php"] {
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
    margin: 10px 5px;
    font-weight: bold;
    display: inline-block;
    transition: 0.3s;
}

a[href*="add_job"] {
    background-color: #28a745;
    color: white;
}
a[href*="add_user"] {
    background-color: #007bff;
    color: white;
}
a[href="logout.php"] {
    background-color: #dc3545;
    color: white;
    float: right;
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #1e1e1e;
    margin-top: 20px;
    box-shadow: 0 0 10px rgba(0,255,200,0.1);
}

th, td {
    border: 1px solid #444;
    padding: 12px;
    text-align: center;
}

th {
    background-color: #00ffc3;
    color: #000;
}

tr:hover {
    background-color: #2a2a2a;
}

/* Edit/Delete Buttons */
button {
    padding: 6px 12px;
    margin: 4px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s ease;
}

button:hover {
    transform: scale(1.05);
}

button:active {
    transform: scale(0.97);
}

a button {
    background-color: #ffc107;
    color: #000;
}

button[onclick*="delete"] {
    background-color: #dc3545;
    color: white;
}

/* Responsive */
@media screen and (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    td, th {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    td::before, th::before {
        position: absolute;
        top: 12px;
        left: 10px;
        font-weight: bold;
        text-align: left;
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
        function deleteUser(userId) { 
            if (confirm('Are you sure you want to delete this user?')) { 
                window.location.href = 'delete_user.php?id=' + userId; 
            } 
        } 

        function deleteJob(jobId) { 
            if (confirm('Are you sure you want to delete this job?')) { 
                window.location.href = 'delete_job.php?id=' + jobId; 
            } 
        }
    </script>
</head> 
<body> 
    <h1>Admin Dashboard</h1>

    <a href="add_job.php" style="padding: 10px; background: green; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 10px;">Add Job</a> 
    <a href="add_user.php" style="padding: 10px; background: blue; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 10px;">Add User</a>
    <a href="logout.php" style="float: right; padding: 10px; background: red; color: white; text-decoration: none; border-radius: 5px;">Logout</a> 
    
    <h2>Job Listings</h2> 
    <table border="1"> 
        <tr> 
            <th>Title</th> 
            <th>Description</th> 
            <th>Qualification</th> 
            <th>Branch</th> 
            <th>Last Date</th> 
            <th>Action</th> 
        </tr> 
        <?php while ($jobRow = $jobResult->fetch_assoc()) { ?> 
            <tr> 
                <td><?php echo $jobRow['title']; ?></td> 
                <td><?php echo $jobRow['description']; ?></td> 
                <td><?php echo $jobRow['qualification']; ?></td> 
                <td><?php echo $jobRow['branch']; ?></td> 
                <td><?php echo $jobRow['last_date']; ?></td> 
                <td>
                    <a href="edit_job.php?id=<?php echo $jobRow['id']; ?>"><button>Edit</button></a>
                    <button onclick="deleteJob(<?php echo $jobRow['id']; ?>)">Delete</button>
                </td> 
            </tr> 
        <?php } ?> 
    </table> 
    
    <h2>Users List</h2> 
    <table border="1"> 
        <tr> 
            <th>Name</th> 
            <th>Email</th> 
            <th>Role</th> 
            <th>Branch</th> 
            <th>Action</th> 
        </tr> 
        <?php while ($userRow = $userResult->fetch_assoc()) { ?> 
            <tr> 
                <td><?php echo $userRow['name']; ?></td> 
                <td><?php echo $userRow['email']; ?></td> 
                <td><?php echo $userRow['role']; ?></td> 
                <td><?php echo $userRow['branch']; ?></td> 
                <td>
                    <a href="edit_user.php?id=<?php echo $userRow['id']; ?>"><button>Edit</button></a>
                    <button onclick="deleteUser(<?php echo $userRow['id']; ?>)">Delete</button>
                </td> 
            </tr> 
        <?php } ?> 
    </table> 
</body> 
</html>
