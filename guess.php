<?php

session_start();


if(!isset($_SESSION['tries'])){
    $_SESSION['tries'] = 0;
    
    


//     $tries = $_SESSION['$tries']
 }
//  $tries = $_SESSION['tries'];
if(!isset($_SESSION['secret'])){
    $_SESSION['secret'] = rand(1,100);

}
$secret = $_SESSION['secret'] ?? null;

if(isset($_POST['restart'])){
    $_SESSION['secret'] = rand(1,100);
    $_SESSION['tries'] = 0;


}



if(isset($_POST['submit'])){
// echo $_POST['guess'];

// if(isset($_POST['submit']))
$guess = $_POST['guess'];
$_SESSION['tries']++;
$tries = $_SESSION['tries'];

$attempts = 5;
if($tries > $attempts){
echo "<h3><i>You have Failed. You exceeded 5 attempts<br>
Please click The Restart Button to Refresh</i></h3>";

}

if($guess < $secret){
    echo "<script> alert('low (^o^) $guess; number of tries: $tries')</script>";
}else if($guess > $secret){
    echo "<script> alert('high (^..^) $guess; number of tries: $tries')</script>";
}else{
    echo "<script> alert('(^_^) Hurray,correct [$guess is the number]. ')</script>"; 
}

    $tries ++;

}
// echo $secret;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guessing game</title>
    <style>
        body{
            margin: 0 auto;
            background-color: lightblue;
        }

        form{
            height: 20vh;
            width: 30vh;
            padding: 100px;
            margin: 0 auto;
            justify-content: center;
            font: Arial, Helvetica;
            /* font-style: cursive; */
            font-weight: 20px;
            font-family: cursive;
            background-color: lightgreen;
            border-radius: 2px;
        }
        input{
            border-radius: 5px;
        }

        button{
            background-color: yellow;
            border-radius: 5px;
        }
        </style>
</head>
<body>
    <div class="guess-form">
    <form action="guess.php" method="POST">
        <h2>High or Low Game</h2>
    <marquee behavior="" direction="left" scrollamount="10"><img src="My quiz Game.png" alt="">Play And Win With 5 Attempts</marquee>



		</marquee>
        <input type="text" name="guess" placeholder="Guess a number from 1-100" >
    
        <div class="button">
        <button type="submit"
         name="submit" value="true">Submit</button>

         <button type="submit"
         name="restart" value="true">Restart</button>
         </div>
        
    </form>
    </div>
</body>
</html>