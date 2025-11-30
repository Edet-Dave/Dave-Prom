<?php
session_start();

if (!isset($_SESSION['user_wins'])) {
    $_SESSION['user_wins'] = 0;
    $_SESSION['computer_wins'] = 0;
    $_SESSION['game_count'] = 0;
}

$choices = ['rock', 'paper', 'scissors'];
$user_choice = '';
$computer_choice = '';
$result = '';
$winner_animation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_choice = $_POST['choice'];
    $computer_choice = $choices[array_rand($choices)];

    if ($user_choice === $computer_choice) {
        $result = "It's a tie!";
    } elseif (($user_choice === 'rock' && $computer_choice === 'scissors') || 
              ($user_choice === 'scissors' && $computer_choice === 'paper') || 
              ($user_choice === 'paper' && $computer_choice === 'rock')) {
        $_SESSION['user_wins']++;
        $result = "You win!";
    } else {
        $_SESSION['computer_wins']++;
        $result = "Computer wins!";
    }

    $_SESSION['game_count']++;

    // Trigger animation after 25 games
    if ($_SESSION['game_count'] >= 25) {
        $winner_animation = 'winner-animation';
        $_SESSION['game_count'] = 0; // reset count
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Paper Scissors</title>
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <style>
        body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-color: #f4f4f4;
}

.container {
    text-align: center;
    background-color: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 300px;
}

.scoreboard {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.choice-btn {
    padding: 10px;
    margin: 10px;
    border: none;
    background-color: #007BFF;
    color: white;
    cursor: pointer;
    font-size: 16px;
    border-radius: 5px;
}

.choice-btn:hover {
    background-color: #0056b3;
}

.result {
    margin-top: 20px;
}

.winner-animation {
    animation: flash 1s ease-out 1;
}

@keyframes flash {
    0% { background-color: yellow; color: black; }
    50% { background-color: green; color: white; }
    100% { background-color: yellow; color: black; }
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Rock Paper Scissors</h1>
        <div class="scoreboard">
            <div>User Wins: <?php echo $_SESSION['user_wins']; ?></div>
            <div>Computer Wins: <?php echo $_SESSION['computer_wins']; ?></div>
        </div>

        <div class="choices">
            <form method="POST">
                <button name="choice" value="rock" class="choice-btn">Rock</button>
                <button name="choice" value="paper" class="choice-btn">Paper</button>
                <button name="choice" value="scissors" class="choice-btn">Scissors</button>
            </form>
        </div>

        <div class="result <?php echo $winner_animation; ?>">
            <p>Your Choice: <?php echo ucfirst($user_choice); ?></p>
            <p>Computer's Choice: <?php echo ucfirst($computer_choice); ?></p>
            <h2><?php echo $result; ?></h2>
        </div>
    </div>

    <script>
// Optional: If you want to handle any additional client-side logic or animation triggers
// This code ensures that the winner animation is applied for 25 successful games
// if needed in future.
//this is a rock paper scissors game with user interface that counts and display the wins and losses of the computer and the user separately, that set an animation of the winner after 25 successful games. it uses php and html and use css to create animation and style

    </script>
</body>
</html>






