<?php
// --- SIMPLE PHP FORM HANDLER ---
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $idea = htmlspecialchars($_POST["idea"]);
    $message = "Thank you, $name! Your innovative idea has been received.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovation Hub | BrainPals</title>

    <!-- Bootstrap -->
	<link rel="stylesheet" type="text/css" href="bootstrap4\css\bootstrap.min.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="favicon.png">

    <style>
        body {
            background: lavenderblush;
            font-family: 'Segoe UI', sans-serif;
        }
        header {
            background: linear-gradient(135deg, Royalblue, Skyblue);
            color: white;
            padding: 90px 0;
            text-align: center;
        }
        .feature-card {
            transition: 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        footer {
            background: #111;
            color: #eee;
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<header>
    <h1 class="fw-bold">Innovation Hub 2025</h1>
    <p class="lead">Created for Brainpals Code Academy Kids & Teens Tech WebFest</p>
</header>

<div class="container my-5">
    <!-- Features Section -->
    <h2 class="text-center mb-4 fw-bold">Our Innovative Technologies</h2>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card feature-card p-3 shadow-sm">
                 <h4>AI Learning Buddy</h4>
                <p>An intelligent assistant that helps students learn anything faster.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-3 shadow-sm">
                <h4>Eco-Tech Drone</h4>
                <p>A drone that detects pollution and sends real-time data to your phone.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-3 shadow-sm">
                <h4>Smart Health Band</h4>
                <p>A wearable that predicts sickness before symptoms show.</p>
            </div>
        </div>

    </div>

    <!-- Idea Form -->
    <hr class="my-5">

    <h2 class="text-center mb-3 fw-bold">Submit Your Innovation Idea</h2>

    <?php if ($message): ?>
        <div class="alert alert-success text-center"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" class="p-4 shadow-sm bg-white rounded">
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
        </div>
        <textarea name="idea" class="form-control mb-3" rows="4" placeholder="Describe your innovative idea..." required></textarea>
        <button class="btn btn-primary w-100">Submit Idea</button>
    </form>

</div>

<footer>
    <p>BrainPals Code Academy © 2025 | Kids & Teens Tech WebFest</p>
</footer>

<!-- Simple Interactive JS -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    let cards = document.querySelectorAll(".feature-card");
    cards.forEach(card => {
        card.addEventListener("click", () => {
            alert("Innovation Is The Future! And It Starts With A Single Idea! 🚀");
        });
    });
});
</script>

</body>
</html>
