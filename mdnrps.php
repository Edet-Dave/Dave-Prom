<?php
session_start();
// saves the progress and counts of the game so that the scores can be stored 

if (!isset($_SESSION['userScore'])) {
    // determines if the variable user score has not been declared in the session
    $_SESSION['userScore'] = 0;
    $_SESSION['computerScore'] = 0;
    //restart the computer and user session if not declared, or refreshed
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update the scores if you want PHP to handle some game logic
    if ($_POST['winner'] == 'user') {
        $_SESSION['userScore']++;
        //add a score count for the user for every game won by the user
    } elseif ($_POST['winner'] == 'computer') {
        $_SESSION['computerScore']++;
        //adds a score count for the computer for every game won by the computer
    }
} 

// echo "<p>User Score: " . $_SESSION['userScore'] . "</p>";
// echo "<p>Computer Score: " . $_SESSION['computerScore'] . "</p>";
// show the result of the game played
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Paper Scissors Game</title>
    <style>
        /*style for the entire body cover*/
        body {

    font-family: Arial, sans-serif;
    text-align: center;
    /* background-color: #f5f5f5; */
    /* background-color: #fff; */
    /* background-color: rgb(245,245,220); */
    background-color: rgb(255,215,0);
}
/* div styling*/
.container {
    width: 80%;
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: aqua;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}


h1 {
    color: #333;
}

.scoreboard {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
    font-size: 18px;
}

.choices {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
}

.choice {
    background: none;
    border: none;
    cursor: pointer;
}

.choice img {
    width: 80px;
    height: 80px;
    transition: transform 0.3s;
}

h4{
    color: green;
}

.choice img:hover {
    transform: scale(1.2);
}

.result {
    font-size: 20px;
    margin-bottom: 20px;
}
/* animation for the project*/
#winnerAnimation {
    margin-top: 20px;
    font-size: 24px;
    animation: celebrate 2s ease-out;
}

.hidden {
    display: none;
}

@keyframes celebrate {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.2);
        opacity: 1;
    }
    100% {
        transform: scale(1);
        opacity: 0;
    }
}

    </style>
</head>
<body>

   <br><br> <div class="container">
        <h1>Rock Paper Scissors</h1>
        
        <div class="scoreboard">
            <div>User: <span id="userScore">0</span></div>
            <div>Computer: <span id="computerScore">0</span></div>
        </div>
        
        <div class="choices">
    
            <button class="choice" id="rockBtn"><img src="img/IMG-20250331-WA0021.jpg" alt="Rock"><br><h4>Rock</h4></button>
            <button class="choice" id="paperBtn"><img src="img/IMG-20250331-WA0026.jpg" alt="Paper"><br><h4>Paper</h4></button>
            <button class="choice" id="scissorsBtn"><img src="img/IMG-20250331-WA0023.jpg" alt="Scissors"><br><h4>Scissors</h4></button>
        </div>
        
        <div class="result">
            <p id="resultMessage">Make your move!</p>
        </div>
        
        <div id="winnerAnimation" class="hidden">
            <h2 id="winnerMessage">Winner!</h2>
        </div>

    </div>
    
       <a href=""><button class="choice" id="rstBtn"><br><br><img src="img/Stylized 3D Rendered Male Character.jpeg" alt="Refresh">
      <br><h4> Refresh </h4><br></button></a> 

   
   
   <script>
        let userScore = 0;
let computerScore = 0;
let gameCount = 0;

const rstBtn = document.getElementById("rstBtn");
const rockBtn = document.getElementById("rockBtn");
const paperBtn = document.getElementById("paperBtn");
const scissorsBtn = document.getElementById("scissorsBtn");
const userScoreDisplay = document.getElementById("userScore");
const computerScoreDisplay = document.getElementById("computerScore");
const resultMessage = document.getElementById("resultMessage");
const winnerAnimation = document.getElementById("winnerAnimation");
const winnerMessage = document.getElementById("winnerMessage");

const choices = ["rock", "paper", "scissors"];

function getComputerChoice() {
    const randomIndex = Math.floor(Math.random() * 3);
    // floor is to round fractions up
    return choices[randomIndex];
    // use of javascript random rather than php rand
}

function decideWinner(userChoice, computerChoice) {
    if (userChoice === computerChoice) {
        return "draw";
// result assessment begin here
    }

    if (
        (userChoice === "rock" && computerChoice === "scissors") ||
        (userChoice === "paper" && computerChoice === "rock") ||
        (userChoice === "scissors" && computerChoice === "paper")
        //condiitions to satisfy the result
    ) {
        return "user";
    }

    return "computer";
    //If called from within a function, the return statement immediately ends execution of the current function, and returns its argument as the value of the function call. return will also end the execution of an eval() statement or script file.


}

function playGame(userChoice) {

    const computerChoice = getComputerChoice();
    const winner = decideWinner(userChoice, computerChoice);

    if (winner === "user") {
        userScore++;
        resultMessage.textContent = `You win! Computer chose ${computerChoice}.`;
    } else if (winner === "computer") {
        computerScore++;
        resultMessage.textContent = `You lose! Computer chose ${computerChoice}.`;
    } else {
        resultMessage.textContent = `It's a draw! Computer also chose ${computerChoice}.`;
    }

    userScoreDisplay.textContent = userScore;
    computerScoreDisplay.textContent = computerScore;

    gameCount++;
    //supports the php winner checking by adding a count also

    if (gameCount === 25) {
        showWinnerAnimation();
    }
}

function showWinnerAnimation() {
    const winner = userScore > computerScore ? "You" : "Computer";
    winnerMessage.textContent = `${winner} are the overall winner!`;
    winnerAnimation.classList.remove("hidden");
    gameCount = 0; // Reset the game count after 25 games
}
// Attach event listeners
rockBtn.addEventListener("click", () => playGame("rock"));
paperBtn.addEventListener("click", () => playGame("paper"));
scissorsBtn.addEventListener("click", () => playGame("scissors"));
    </script>
</body>
</html>



