<?php
include 'db.php'; // Ensure this file exists in the same folder

// Fetching jobs from the database
$jobStmt = $conn->prepare("SELECT * FROM jobs");
$jobStmt->execute();
$jobResult = $jobStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply for a Job</title>
    <style>
        /* Body */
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
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Headings */
h1 {
    text-align: center;
    color: #00ffc3;
    margin-bottom: 30px;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #1e1e1e;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,255,200,0.1);
}

th, td {
    border: 1px solid #444;
    padding: 14px;
    text-align: center;
}

th {
    background-color: #00ffc3;
    color: #000;
    font-weight: bold;
}

tr:hover {
    background-color: #2a2a2a;
}

/* Apply Button */
button {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    background-color: #28a745;
    color: #fff;
    cursor: pointer;
    transition: 0.2s ease;
}

button:hover {
    transform: scale(1.05);
    background-color: #218838;
}

button[disabled] {
    background-color: #6c757d;
    cursor: not-allowed;
}

/* Responsive for mobile */
@media screen and (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    td {
        padding-left: 50%;
        position: relative;
    }

    td::before {
        position: absolute;
        top: 12px;
        left: 10px;
        font-weight: bold;
        color: #00ffc3;
        text-align: left;
    }

    tr {
        margin-bottom: 15px;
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
<body>
    <h1>Available Jobs</h1>
    <table border="1">
        <tr>
            <th>Job Title</th>
            <th>Description</th>
            <th>Qualification</th>
            <th>Branch</th>
            <th>Last Date</th>
            <th>Apply</th>
        </tr>
        <?php while ($jobRow = $jobResult->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($jobRow['title']); ?></td>
            <td><?php echo htmlspecialchars($jobRow['description']); ?></td>
            <td><?php echo htmlspecialchars($jobRow['qualification']); ?></td>
            <td><?php echo htmlspecialchars($jobRow['branch']); ?></td>
            <td><?php echo htmlspecialchars($jobRow['last_date']); ?></td>
            <td>
                <?php if (strtotime($jobRow['last_date']) >= strtotime(date('Y-m-d'))) { ?>
                    <a href="submit_application.php?job_id=<?php echo $jobRow['id']; ?>">
                        <button>Apply</button>
                    </a>
                <?php } else { ?>
                    <button disabled>Expired</button>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
