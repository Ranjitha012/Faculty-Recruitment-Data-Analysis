<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
    $applicant_name = $_POST['applicant_name'];
    $applicant_email = $_POST['applicant_email'];
    $qualification = implode(", ", $_POST['qualification']);
    $experience = $_POST['experience'];
    $mobile_number = $_POST['mobile_number'];
    
    // Resume Upload
    $resume_name = $_FILES['resume']['name'];
    $resume_tmp = $_FILES['resume']['tmp_name'];
    $resume_path = "uploads/resumes/" . basename($resume_name);
    move_uploaded_file($resume_tmp, $resume_path);

    if ($job_id) {
        $stmt = $conn->prepare("INSERT INTO applications (job_id, applicant_name, applicant_email, qualification, experience, mobile_number, resume) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $job_id, $applicant_name, $applicant_email, $qualification, $experience, $mobile_number, $resume_path);
        
        if ($stmt->execute()) {
            echo "Application submitted successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error: Job ID is missing.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Job Application</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #121212;
            color: #ffffff;
        }
        h1 {
            text-align: center;
            color: #00ffc3;
            margin-top: 30px;
        }
        form {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: #1e1e1e;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 255, 195, 0.2);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #ffffff;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #444;
            border-radius: 8px;
            background-color: #2a2a2a;
            color: #ffffff;
        }
        input[type="file"] {
            padding: 8px;
        }
        select[multiple] {
            height: 120px;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #00ffc3;
            color: #000000;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #00cfa3;
        }
        @media (max-width: 600px) {
            form {
                padding: 20px;
            }
            h1 {
                font-size: 24px;
            }
        }
        .logout-button {
            float: right;
            background-color: #03dac6;
            color: #000;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin: 10px;
        }
        .logout-button:hover {
            background-color: #018786;
            color: #fff;
        }
    </style>
</head>
<body>
    <h1>Apply for Job</h1>
    <a href="logout.php">
        <button class="logout-button">Logout</button>
    </a>

    <form method="POST" action="" enctype="multipart/form-data">
        <!-- Hidden Job ID -->
        <input type="hidden" name="job_id" value="<?php echo isset($_GET['job_id']) ? htmlspecialchars($_GET['job_id']) : ''; ?>">

        <label>Full Name:</label>
        <input type="text" name="applicant_name" required>

        <label>Email:</label>
        <input type="email" name="applicant_email" required>

        <label>Qualification:</label>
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
        </select>

        <label>Experience:</label>
        <select name="experience" required>
            <option value="Fresher">Fresher</option>
            <option value="0-1 Year">0-1 Year</option>
            <option value="1-2 Years">1-2 Years</option>
            <option value="5+ Years">5+ Years</option>
        </select>

        <label>Mobile Number:</label>
        <input type="text" name="mobile_number" required>

        <label>Upload Resume:</label>
        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>

        <button type="submit">Submit Application</button>
    </form>
</body>
</html>
