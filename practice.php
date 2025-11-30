<?php
$message = "";
if ($_SERVER["REQUEST_MODE"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $idea = htmlspecialchars($_POST["idea"]);
    $message = "Thank you, $name! Your Innovation Idea has been Received." ;
};
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Innovation Hub | Brainpals 2025</title>
    <link rel="icon" href="brainpal.jpg">
    <link rel="stylesheet" href="bootstrap4/css/bootstrap.min.css">
    <style>
        body{
            background: lavenderblush;
            font-family: 'Segoe UI', sans-serif;
        }
        header{
            background: linear-gradient(135deg, Royalblue, Skyblue);
            color: white;
            padding: 90px 0;
            text-align: center;
        }
        .feature-card{
            transition: 0.3s;
        }
        .feature-card:hover{
            transform: translateY(-5px)
        }
        footer{
            background: #111;
            color: #eee;
            padding: 20px 0;
            margin-top: 50px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1 class="fw-bold">Innovation Hub </h1>
        <p class="lead">Created for Brainpals Code Academy Kids and Teens Tech Webfest</p>
    </header>
        <div class="container my-5">
<h2 class="text-center mb-4 fw-bold">Our Innovative Technologies</h2>
<div class="row g-4">

    <div class="col md-4">
    <div class="card feature-card p-3 shadow-sm">
        <h4>AI learning Buddy</h4>
        <p>An Intelligent Assistant that helps students learn anything faster</p>
    </div>
    </div>

        <div class="col md-4">
    <div class="card feature-card p-3 shadow-sm">
        <h4>Eco-Tech Drone</h4>
        <p>A drone that detects pollution and sends real-time data to your phone</p>
    </div>
    </div>
        <div class="col md-4">
    <div class="card feature-card p-3 shadow-sm">
        <h4>Smart Health Band</h4>
        <p>A wearable band that predicts sickness before symptoms show</p>
    </div>
    </div>
</div>
<hr class="my-5">
<h2 class="text-center mb-3 fw-bold">Submit your Innovation idea</h2>
        <?php if ($message): ?>
            <div class="alert alert-success bg-white rounded mb-3 "></div>
    <form action="practice.php" method="post">
        
    </form></div>
    <!-- create an existing repository
 echo "# Dave-Prom" >> README.md
git init
git add README.md
git commit -m "first commit"
git branch -M main
git remote add origin https://github.com/Edet-Dave/Dave-Prom.git
git push -u origin main

push an existing repository
git remote add origin https://github.com/Edet-Dave/Dave-Prom.git
git branch -M main
git push -u origin main -->
</body>
</html>