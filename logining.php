<?php 
session_start(); 
$usersFile = "gwenda_users.txt";
 $error = ""; 
 if ($_SERVER["REQUEST_METHOD"] == "POST") { $username = htmlspecialchars($_POST["username"]); 
 $password = $_POST["password"]; 
 $email = htmlspecialchars($_POST["email"]); 
 $phone = htmlspecialchars($_POST["phone"]);
  $lines = file($usersFile, FILE_IGNORE_NEW_LINES); 
  foreach ($lines as $line) { list($u, $p, $e, $dob, $age, $g, $ph, $c, $s, $m) = explode("|", $line); 
  if ($u == $username && $e == $email && $ph == $phone && password_verify($password, $p)) { $_SESSION["username"] = $username; header("Location: model.php");
   exit; } } $error = "Invalid login details!"; 
   } 
 ?> 
   <!DOCTYPE html> 
   <html lang="en"> 
    <head> 
        <meta charset="UTF-8">
         <title>Renaissance Africa - Login</title>
          <style> 
          body { font-family: "Poppins", sans-serif; 
            background: linear-gradient(120deg, #079992, #0a3d62); 
          display: flex;
           justify-content: center; 
           align-items: center; 
           height: 100vh; }
            form { background: white; 
                padding: 25px; 
                border-radius: 12px;
             box-shadow: 0 3px 10px rgba(0,0,0,0.2); 
             width: 320px;
              } 
              h2 { text-align: center; color: #0a3d62; 
              } 
              input {
                 width: 100%; 
                 padding: 10px; 
                 margin-bottom: 10px;
                  border-radius: 8px; 
                  border: 1px solid #ccc; 
                  } 
                  button { 
                    width: 100%; 
                    background: #079992;
                     color: white;
                      border: none;
                       padding: 10px; 
                       border-radius: 8px;
                        cursor: pointer;
                     } 
                      button:hover { 
                        background: #038c73; 
                    }
                       .error { color: red;
                         text-align: center; 
                         margin-bottom: 10px; } 
                       a { text-decoration: none;
                         color: #0a3d62;
                          display: block;
                           text-align: center;
                            margin-top: 10px;
                         }
                        </style> 
                        </head> 
                        <body> 
                            <form method="POST">
                                 <h2>🔒 Renaissance Africa Login</h2>
                                  <?php if($error) echo "<div class='error'>$error</div>"; ?>
                                   <input type="text" name="username" placeholder="Username" required> 
                                   <input type="password" name="password" placeholder="Password" required> 
                                   <input type="email" name="email" placeholder="Email" required>
                                    <input type="tel" name="phone" placeholder="Phone Number" required>
                                     <button type="submit">Login</button> 
                                     <a href="registering.php">Create an account</a> 
                                    </form> 
                                </body>
                                 </html> 
