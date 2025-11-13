<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome to Job Portal</title>
    <style>
        /* Fullscreen video background */
.index-video-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    object-fit: cover;
    z-index: -1;
}

/* Overlay Content */
.index-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: #ffffff;
    background: rgba(0, 0, 0, 0.6);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 30px rgba(0, 255, 200, 0.2);
    animation: fadeInUp 1.2s ease;
}

/* Heading */
.index-content h1 {
    font-size: 2.5rem;
    margin-bottom: 30px;
    color: #00ffc3;
}

/* Buttons */
.button {
    display: inline-block;
    padding: 12px 25px;
    margin: 10px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    color: #000;
    background-color: #00ffc3;
    text-decoration: none;
    transition: all 0.3s ease;
}

.button:hover {
    background-color: #00d6a1;
    transform: scale(1.05);
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translate(-50%, -40%);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

/* Responsive */
@media (max-width: 600px) {
    .index-content {
        width: 90%;
        padding: 30px 20px;
    }

    .index-content h1 {
        font-size: 1.6rem;
    }

    .button {
        padding: 10px 20px;
        font-size: 14px;
    }
}

        </style>
</head>
<body>

<video autoplay muted loop class="index-video-bg">
    <source src="video/back.mp4" type="video/mp4">
</video>

<div class="index-content">
    <h1>Welcome to Tumkur University College Job Portal</h1>
    <a href="login.php" class="button">Login</a>
    <a href="register.php" class="button">Register to Apply</a>
</div>

</body>
</html>

