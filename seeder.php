<?php
session_start();

function getSeason($month) {
    $month = strtolower($month);  
    $seasons = [
        'dry' => ['january', 'february', 'november', 'december'],
        'wet' => ['march', 'april', 'may', 'june', 'july', 'august', 'september', 'october'],
    ];
    foreach ($seasons as $season => $months) {
        if (in_array($month, $months)) {
            return ucfirst($season) . " Season";
        }
    }
    return "Unknown Season";
}

function getCropRecommendations($season) {
    $recommendations = [
        'Dry Season' => ['Tomatoes', 'Onions', 'Carrots', 'Lettuce'],
        'Wet Season' => ['Maize', 'Rice', 'Soybeans', 'Groundnuts'],
    ];
    return $recommendations[$season] ?? [];
}

function getPestsAndDiseases($crop) {
    $data = [
        'maize' => ['Pests' => ['Fall armyworm'], 'Diseases' => ['Maize streak virus']],
        'rice' => ['Pests' => ['Rice weevil'], 'Diseases' => ['Rice blast']],
        'soybeans' => ['Pests' => ['Aphids'], 'Diseases' => ['Rust']],
        'groundnuts' => ['Pests' => ['Pod borers'], 'Diseases' => ['Leaf spot']],
        'tomatoes' => ['Pests' => ['Whiteflies'], 'Diseases' => ['Blight']],
        'onions' => ['Pests' => ['Thrips'], 'Diseases' => ['Downy mildew']],
        'carrots' => ['Pests' => ['Root fly'], 'Diseases' => ['Alternaria leaf blight']],
        'lettuce' => ['Pests' => ['Aphids'], 'Diseases' => ['Bottom rot']],
    ];

    $crop = strtolower(trim($crop));
    return $data[$crop] ?? null;
}

$showResult = false;

if (isset($_POST['submit'])) {
    $month = $_POST['month'];
    $crop = trim($_POST['crop']);

    $season = getSeason($month);
    $recommendations = getCropRecommendations($season);
    $pestInfo = $crop ? getPestsAndDiseases($crop) : null;

    $_SESSION['result'] = [
        'month' => ucfirst($month),
        'season' => $season,
        'recommendations' => $recommendations,
        'crop' => ucfirst($crop),
        'pestInfo' => $pestInfo
    ];
    $showResult = true;
}

if (isset($_POST['finish'])) {
    session_destroy();
    // header("location: index.php");
    // exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seed Planting Planner</title>
    <link rel="stylesheet" href="seed.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            padding: 30px;
            animation: fadeIn 2s ease;
        }

        @keyframes fadeIn {
            0% {opacity: 0;}
            100% {opacity: 1;}
        }

        .container {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2e8b57;
        }

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #2e8b57;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 10px;
            border-radius: 5px;
            cursor: pointer;
            
        
        }

        .result {
            margin-top: 20px;
        }

        .result ul {
            padding-left: 20px;
        }

        .finish {
            margin-top: 30px;
            text-align: center;
        }

     {
    color: lightblue;
    }
    </style>
</head>
<body>

<div class="container">
    <h1>🌱 Seed Planting Planner</h1>

    <?php if (!$showResult && !isset($_SESSION['result'])): ?>
        <form method="post">
            <label for="month">Enter Current Month:</label>
            <input type="text" name="month" placeholder="e.g., May" required>

            <label for="crop">Crop You Plan to Plant (Optional):</label>
            <input type="text" name="crop" placeholder="e.g., Maize">

            <button type="submit" name="submit">Check Plan</button>
        </form>
    <?php else: 
        $res = $_SESSION['result'];
    ?>
        <div class="result">
            <h2>📆 Month: <?= htmlspecialchars($res['month']) ?></h2>
            <p>🌦️ Season: <strong><?= $res['season'] ?></strong></p>

            <h3>👍 Recommended Crops for <?= $res['season'] ?>:</h3>
            <ul>
                <?php foreach ($res['recommendations'] as $rec): ?>
                    <li><?= htmlspecialchars($rec) ?></li>
                <?php endforeach; ?>
            </ul>
           


            <?php if (!empty($res['crop']) && $res['pestInfo']): ?>
                <h3>🪲 Pests & Diseases for <?= htmlspecialchars($res['crop']) ?>:</h3>
                <p><strong>Pests:</strong> <?= implode(', ', $res['pestInfo']['Pests']) ?></p>
                <p><strong>Diseases:</strong> <?= implode(', ', $res['pestInfo']['Diseases']) ?></p>
            <?php elseif (!empty($res['crop'])): ?>
                <p>No pest and disease info found for "<strong><?= htmlspecialchars($res['crop']) ?></strong>".</p>
            <?php endif; ?>
        </div>

        <form method="post" class="finish">
            <button type="submit" name="finish">Finish</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>

<!-- php -S localhost:8000
http://localhost:8000
https://psiphon.en.uptodown.com/windows/download -->
    <!-- <div class="container">
        <h1>👨‍🌾🌿Your AI Plant checker🌱☘</h1>
        <label for="Month">Enter the current month:</label>
        <input type="text" placeholder="E.g. June" required> <br><br>

    
        <label for="Month">Intended crop(optional):</label>
        <input type="text" placeholder="E.g. Beans" > <br><br>


        <button>Check Your Plan</button><br>
</form>

<div class="outcome">
    <h2>📆Month: </h2>
    <p>🌻Season:</p>
    <h3>
        👍Rejcommended Crops For You
    </h3>
    <ul>

       

</div>
         -->

<script>
 

        function waitAndshow() {
            var systemdate = new Date();

            document.getElementById("clock").innerHTML = systemdate.toLocaleTimeString();
        }
        function stopClock(){
            clearInterval(IntervalID);
        }
        var intervalID = setInterval(waitAndshow, 1000)
    </script>
    <div>
    <p>Current system time: <span id="clock"></span></p>
    <!-- <button onclick="stopClock();" id="Timer">Stop Clock</button> -->
    </div>
</body>
</html>