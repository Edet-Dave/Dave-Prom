<?php

if(isset($_POST['name'])){

    $name = $_POST['name'];
   
    echo "Hello $name" ;

   

}


// $num = [80, 63 , 70, 51, 30 ,10, 6, 2, 9];

// $count = 0;

// foreach($num as $number){
//     if($number > 50){
//         echo " found a number greater than 50: $number.stop check <br>";
        // $count ++;
        // echo "$number";
        // continue;
        

 
//   }
//   if($number < 10){
//     echo " found a number less than 10: $number.stop check <br>";
    // echo "$number";
//     break;
//   }
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Greeting</title>

  
</head>
<body>
    <form action="chal.php" method="post">
        <input type="text" name="name" placeholder="Enter a name" id="name">
       
    

         <input type="submit">
    </form>
</body>
</html>