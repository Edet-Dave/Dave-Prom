<?php
//guessing game
$numberToGuess = rand(1, 20);
$tries = 0;
$guess = null;
do{
    echo "Guess a number between 1 and 20 and earn yourself a whooping sum of 200 million";
$guess = (int) trim(fgets(STDIN));
if ($guess < $numberToGuess){
    echo "Too low! Try again.\n";
}elseif ($guess > $numberToGuess){
echo "Too high! Try again.\n";
}
}while ($guess != $numberToGuess);
echo " Congratulations! you found the number in $tries tries.\n You have also won an instant sum of 200 million"



// $guess = rand(1, 100);
// echo $guess;
// $counter = 0;
// if(isset($_POST['guess'])){
//     $guess = $_POST['guess'];
//     while(true){
//         if($guess !== $guess){
//             echo "wrong guess"
//         }
//     }
// }


// <!DOCTYPE html>
// <html lang="en">
// <head>
//     <meta charset="UTF-8">
//     <meta http-equiv="X-UA-Compatible" content="IE=edge">
//     <meta name="viewport" content="width=device-width, initial-scale=1.0">
//     <title>Document</title>
// </head>
// <body>
//     <form action="game1.php" method="post">
//         <input type="text" name="guess">
//         <button type="submit">Submit</button>
//     </form>
// </body>
// </html>








// session_start();
// $secret = null;


// if(!isset($_SESSION['secretNumber'])){
//     $_SESSION['secretNumber'] = rand(1,100);


   

// }
// $secret =  $_SESSION['secretNumber'];






// if(isset($_POST['myguess'])){

    

//     $guess = $_POST['myguess'];

//     if($secret == $guess){
//         echo "(^ _ ^) Hurray you guessed right !!!" ;
//     }else{
//         echo "<br>(; _ ;) Sad try again !!!<br>Your guess: $guess" ;
//     }

// }



// <!DOCTYPE html>
// <html lang="en">
// <head>
//     <meta charset="UTF-8">
//     <meta http-equiv="X-UA-Compatible" content="IE=edge">
//     <meta name="viewport" content="width=device-width, initial-scale=1.0">
//     <title>Document</title>
// </head>
// <body>
//     <form action="randomGuess.php" method="post">
//         <input type="text" name="myguess">
//         <button type="submit">Submit Guess</button>
//     </form>
// </body>
// </html>
?>