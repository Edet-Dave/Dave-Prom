<?php $usersFile = "gwenda_users.txt";
 if ($_SERVER["REQUEST_METHOD"] == "POST") { $username = htmlspecialchars($_POST["username"]);
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
   $email = htmlspecialchars($_POST["email"]); 
   $dob = htmlspecialchars($_POST["dob"]);
    $age = htmlspecialchars($_POST["age"]);
     $gender = htmlspecialchars($_POST["gender"]); 
     $phone = htmlspecialchars($_POST["phone"]);
      $class = htmlspecialchars($_POST["class"]);
       $street = htmlspecialchars($_POST["street"]);
        $mood = htmlspecialchars($_POST["mood"]);
         $userData = "$username|$password|$email|$dob|$age|$gender|$phone|$class|$street|$mood\n"; 
         file_put_contents($usersFile, $userData, FILE_APPEND); 
         echo "<script>alert('Registration successful! You can now log in.'); window.location='logining.php';</script>"; } ?> 
         <!DOCTYPE html> 
         <html lang="en">
             <head> 
                <meta charset="UTF-8">
                 <title>Gwenda Security System - Register</title> 
                 <style> 
                 body { font-family: "Poppins", sans-serif; 
                 background: linear-gradient(120deg, #0a3d62, #079992);
                  display: flex;
                   justify-content: center; 
                   align-items: center;
                    height: 100vh;
                     margin: 0; }
                      form { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); width: 350px; } 
                      h2 { text-align: center; color: #0a3d62; } input, 
                      select { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #ccc; } 
                      button { width: 100%; background: #079992; color: white; border: none; padding: 10px; border-radius: 8px; cursor: pointer; }
                       button:hover { background: #038c73; } 
                       a { text-decoration: none; color: #0a3d62; display: block; text-align: center; margin-top: 10px; } 
                       </style> 
                       </head>
                        <body>
                             <form method="POST">
                                 <h2>🛡 Renaissance Africa Registration</h2>
                                  <input type="text" name="username" placeholder="Username" required>
                                   <input type="password" name="password" placeholder="Password" required> 
                                   <input type="email" name="email" placeholder="Email" required>
                                    <input type="date" name="dob" required> <input type="number" name="age" placeholder="Age" required> 
                                    <select name="gender" required> 
                                        <option value="">Select Gender</option>
                                         <option>Male</option> 
                                         <option>Female</option> <option>Other</option> 
                                        </select> <input type="tel" name="phone" placeholder="Phone Number" required>
                                         <input type="text" name="class" placeholder="Class" required> <input type="text" name="streak" placeholder="Streak" required>  <button type="submit">Register</button> 
                                         <a href="logining.php">Already have an account? Login</a> </form> </body> </html> 