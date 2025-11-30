<?php

 $name = $_POST['name'];
 
 $email = $_POST['email'];
 
 echo "Welcome! ". $name . "☺"; 
 echo "<br><br>"; 
 echo "Your Email is " . $email;
 echo "<br><br>";
 

$password = $_POST['password'];
$hashed =password_hash($password, PASSWORD_DEFAULT);
echo "Your hashed password is " . $hashed;
echo "<br><br>";


date_default_timezone_set('Africa/Lagos');

$today = date('l, d/m/Y');

echo "Today is ". $today;

echo '<br><br>';
$time = date('h:i:s:A');

echo $time;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title></title>
<style>
    .container {
    background: white;
    /* padding: 20px 30px; */
    border-radius: 10px;
   display: block;
    margin: 0 auto;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        input{
            border-radius: 6px;
            /* display: flex; */
        }

        button{
            border-radius: 6px;
            background-color: lightblue;
            color: black;
        }
    </style>
</head>
<body>
    <div class="container">
    <form action="combat.php" method="post">
        <input type="text" name="name" placeholder="Enter your name">
        <input type="password" name="password" placeholder="Enter your password">
        <input type="email" name="email" placeholder="Enter your email" >
        <button>Submit👌</button>
    </form>
</div>
</body>
</html>