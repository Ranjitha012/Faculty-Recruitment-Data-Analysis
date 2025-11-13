<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit();
}

$staff_branch = $_SESSION['branch'];
$stmt = $conn->prepare("SELECT applications.*, jobs.title FROM applications JOIN jobs ON applications.job_id = jobs.id WHERE jobs.branch = ?");
$stmt->bind_param("s", $staff_branch);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="loader" id="loader"></div>
    <div class="container">
        <!-- your page content here -->
    </div>
    <script> 
           function openPopup(id) {
            document.getElementById('popup').style.display = 'block';
            fetch('view_application.php?id=' + id)
                .then(response => response.text())
                .then(data => document.getElementById('popup-content').innerHTML = data);
        }
        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
        document.onreadystatechange = function () {
            const loader = document.getElementById("loader");
            if (document.readyState !== "complete") {
                loader.style.display = "block";
            } else {
                loader.style.display = "none";
            }
        };
    </script>


<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>
    <script>

    </script>
    <style>
/* Base Styling */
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
    max-width: 1200px;
    margin: 60px auto;
    padding: 20px;
    background-color: #1e1e1e;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0, 255, 195, 0.15);
}

/* Heading */
h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #00ffc3;
}

/* Logout Link */
a[href="logout.php"] {
    color: #ff4c4c;
    font-weight: bold;
    text-decoration: none;
    padding: 10px;
    float: right;
}

a[href="logout.php"]:hover {
    text-decoration: underline;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #2a2a2a;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: center;
}

th {
    background-color: #00ffc3;
    color: #000;
}

td {
    color: #fff;
    border-bottom: 1px solid #444;
}

a {
    color: #00bfff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Buttons */
button {
    padding: 10px 20px;
    background-color: #28a745;
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

button:hover {
    background-color: #218838;
    transform: scale(1.05);
}

/* Popup Modal */
#popup {
    display: none;
    position: fixed;
    z-index: 1000;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
}

#popup-content {
    background: #222;
    color: #fff;
    width: 60%;
    max-height: 80%;
    overflow-y: auto;
    margin: 5% auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 20px #00ffc3;
    position: relative;
    animation: fadeIn 0.5s ease;
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    color: #ff4c4c;
    font-size: 24px;
    cursor: pointer;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>
    <h1>Job Applications for <?php echo $staff_branch; ?> Branch</h1>
    <a href="logout.php" style="float: right;">Logout</a>
    <table border="1">
        <tr>
            <th>Job Title</th>
            <th>Applicant Name</th>
            <th>Email</th>
            <th>Qualification</th>
            <th>Experience</th>
            <th>Resume</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['applicant_name']; ?></td>
                <td><?php echo $row['applicant_email']; ?></td>
                <td><?php echo $row['qualification']; ?></td>
                <td><?php echo $row['experience']; ?></td>
                <td><a href="<?php echo $row['resume']; ?>" target="_blank">View Resume</a></td>
                <td>
                    <button onclick="openPopup(<?php echo $row['id']; ?>)">View</button>
                </td>
            </tr>
        <?php } ?>
    </table>
    <div id="popup">
        <div id="popup-content">
            <span class="close-btn" onclick="closePopup()">&times;</span>
        </div>
    </div>
</body>
</html>
