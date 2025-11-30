 <?php
include('db_connect.php');
                                                                                                                  
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
   
    $password = $_POST['password'];
 	$mobile = $_POST['phone'];
    $sql = "SELECT * FROM users WHERE username='$username' AND email='$email' AND phone ='$mobile'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            echo "<script>window.location='model.php';</script>";
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "User not found!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>no1</title>
    <link rel="stylesheet" href="bootstrap5/css/bootstrap.min.css">

	<style type="text/css">
		body{
	display: flex;
	justify-content: center;
	align-items: center;

}


.wrapper{
	background-color: cornsilk;
	padding: 30px;
	border-radius: 5px;


}

.chat{
	padding-top: 100px;
}

img{
	display: block;
	margin: 0 auto;
}

h1{
	font-family: cursive;
	color: green;
    font-style: italic;
}
	</style>
</head>
<body>
	<div class="container">
		<div class="row justify-content-center pd-5">
			<div class="col-md-7" style="padding-bottom: 100px;">

				<div class="chat">
					<div class="wrapper" style="border-radius: 5px;">
						<img src="img/Welcome Scan.jpg" style="height: 100px" class="img-thumbnail">
						<h1 class="text-center mb-3">Renaissance Africa</h1>
						<h1 id="flash"></h1>
						<form method="POST">
							<p>
								<input type="text" name="username" placeholder="Username" class="form-control" style="border-radius: 15px;" required>
							</p>

							<p>
								<input type="password" name="password" placeholder="Password" class="form-control" style="border-radius: 15px;" required>
							</p>
							<p>
								<input type="email" name="email" placeholder="Email" class="form-control" style="border-radius: 15px;" required>
							</p>
							
							<p>
								<input type="number" name="phone" placeholder="Mobile Phone " class="form-control" style="border-radius: 15px;" >
							</p>
							
							  <p class="d-grid">
                         	<button class="btn btn-warning btn-lg btn-block" name="login" style="color: green; font-family: fantasy;" id="bnt">Login</button>
                             
                         </p>
						 <a href="Register.php">Don't have an account? Sign up here</a>
						</form>
						
					</div>
					
				</div>
				
			</div>
			
		</div>
		
	</div>
	
	<script>
		function submit() {
			alert("You have successfully submited")
		}
    </script>
</body>
</html>