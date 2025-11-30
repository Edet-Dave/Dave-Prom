<?php
session_start();
$choices = array('rock', 'paper', 'scissors');
$computerChoice = $choices[array_rand($choices)];
if (!isset($_SESSION['score'])){
    $_SESSION['score'] = array('user' => 0, 'computer'=> 0);}
    $userChoice = null;
    if(isset($_POST['choice'])){
        $userChoice = strtolower(trim($_POST['choice'])) ;
    }

if (!empty($userChoice) && !in_array($userChoice, $choices)){
    $result = 'Invalid Choice. Please enter Rock, Paper or scissors.';
    echo $result;
    // exit();
}
// else{
    if($userChoice == $computerChoice){
        // $result  =
        echo 'It\'s a tie! Computer chose ' . $computerChoice . '.';

    }elseif (($userChoice == 'rock' && $computerChoice == 'scissors') || 
    ($userChoice == 'paper' && $computerChoice == 'rock') ||
    ($userChoice == 'scissors' && $computerChoice == 'paper')){
        echo 'You win! Computer chose ' . $computerChoice . '.';
        $_SESSION['score']['user']++;
    }else{

        // echo 'Computer wins! Computer chose ' . $computerChoice . '.';
        $_SESSION['score']['computer']++;
    }
   
    $score = 'Score: You - ' . $_SESSION['score']['user'] . ', Computer - ' . $_SESSION['score']['computer'];
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Paper Scissors Game</title>
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="rpc.css">
    <style>
.nav-link:visited {
color:green;
}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">

<a class="navbar-brand" href="#">RPC <img src="img\Welcome Scan.jpg" alt="Rock" height="25px" width="25px"></a>
<button class="navbar-toggler" data-toggle="collapse" type="button" data-target="#thenavbar">
    <span class="navbar-toggler-icon"></span>
    
</button>



<div class="collapse navbar-collapse" id="thenavbar">
    <ul class="navbar-nav ml-auto">

        <li class="nav-item active">
            <a class="nav-link" href="#HOME" >HOME</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#BOT">BOT</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">ADHOC</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">ONLINE</a>
        </li>

    	<div class="dropdown">


			<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
				Other
				<span class="caret"></span>
			</button>

			<ul class="dropdown-menu">
				<li><a  href="#" class="dropdown-item"></a>HISTORY</li>
				<li><a class="dropdown-item" href="#"></a>ABOUT</li>
				<li><a class="dropdown-item" href="#"></a>COMPLAINTS</li>
                <li><a class="dropdown-item" href="#"></a>SUGGESTIONS</li>
			
				
			</ul>
			
		</div>
     </ul>

   </div>
</nav>


<div id="demo" class="carousel slide" data-ride="slide">

    <ul class="carousel-indicators">
        <li data-target="#demo" data-slide="0"></li>
        <li data-target="#demo" data-slide="1"></li>
        <li data-target="#demo" data-slide="2"></li>
    </ul>
    <div class="carousel-inner">

    <div class="carousel-item active"><div class="img"><h3 class="text-light text-center">Welcome back ☺☻</h3></div></div>
    <div class="carousel-item"><div class="img"><h3 class="text-light text-center">The Game has not been the same without you ♫♪</h3></div></div>
    <div class="carousel-item"><div class="img"><h3 class="text-light text-center">Your satisfaction is our priority♥♦</h3></div></div>

    <div class="carousel-item"><div class="img"><h3 class="text-light text-center">Looking forward for you to have a good time ☼♂ </h3></div></div>


    <a class="carousel-control-prev" href="#demo" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </a>

    <a class="carousel-control-next" href="#demo" data-slide="next">
        <span class="carousel-control-next-icon"></span>
    </a>
    
</div>
</div>


   <br><br> <div class="container">
        <h1>Rock Paper Scissors</h1>
        
        <div class="scoreboard">
            <div>User: <span id="userScore">0</span></div>
            <div>Computer: <span id="computerScore">0</span></div>
        </div>
        
        <div class="choices">
    
            <button class="choice" id="rockBtn"><img src="IMG-20250331-WA0021.jpg" alt="Rock"><br><h4>Rock</h4></button>
            <button class="choice" id="paperBtn"><img src="IMG-20250331-WA0026.jpg" alt="Paper"><br><h4>Paper</h4></button>
            <button class="choice" id="scissorsBtn"><img src="IMG-20250331-WA0023.jpg" alt="Scissors"><br><h4>Scissors</h4></button>
        </div>
        
        <div class="result">
            <p id="resultMessage">Make your move!</p>
        </div>
        
        <div id="winnerAnimation" class="hidden">
            <h2 id="winnerMessage">Winner!</h2>
        </div>

    </div>
    
       <a href=""><button class="choice" id="rstBtn"><br><br><img src="Stylized 3D Rendered Male Character.jpeg" alt="Refresh"><br>Reset this Game<br><br></button></a> 

   
   
   <!-- <script type="text/javascript" src="rpc.js"> -->

<script src="Jquery/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>



