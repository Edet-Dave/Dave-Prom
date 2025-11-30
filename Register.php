<?php include('db_connect.php'); 
if (isset($_POST['submit'])) {
	 $stmt = $pdo->prepare("INSERT INTO users (username, password, email, dob, age,  gender, phone, class) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"); 
	$stmt->execute([
    $username = $_POST['username'],
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT),
    $email = $_POST['email'],
    $dob = $_POST['dob'],
    $age = $_POST['age'],
    $gender = $_POST['gender'],
    $mobile = $_POST['Phone'],
    $class = $_POST['Class'],


    // if ($conn->query($sql) === TRUE) {
    //     echo "<script>alert('Registration Successful! Redirecting to login...'); window.location='login.php';</script>";
    // } else {
    //     echo "Error: " . $conn->error;
    // }
]);
 echo "User registered successfully!";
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
						<form>
							<p>
								<input type="text" name="username" placeholder="Username" class="form-control" style="border-radius: 15px;" required>
							</p>

							<p>
								<input type="password" name="password" placeholder="Password" class="form-control" style="border-radius: 15px;" required>
							</p>
							<p>
								<input type="email" name="email" placeholder="Email" class="form-control" style="border-radius: 15px;" required>
							</p>
							<input type="Date" name="dob" class="form-control" style="border-radius: 15px;"><br>
                            <p><label>Age:</label><input type="Number" id="Age" name="Age" class="form-control" style="border-radius: 15px;"><br></p>
                            <label name="gender">Choose Your gender:</label>
	                    	<p><label>Male:<input type="Checkbox" id="Checkbox"></label></p>
	                    	<p><label>Female:<input type="Checkbox" id="Checkbox"></label></p>
	                    	<p><label>Custom:<input type="Checkbox" id="Checkbox"></label></p>

							<p>
								<input type="number" name="Phone" placeholder="Mobile Phone " class="form-control" style="border-radius: 15px;" >
							</p>
							<input type="text" name="Class" autocomplete placeholder="Select class e.g SS3" class="form-control" style="border-radius: 15px;" ><br>

                            <input type="number" name="Streak mode" autocomplete placeholder="Select Streak e.g 7 days" class="form-control"><br>

							  <p class="d-grid">
                         	<button class="btn btn-warning btn-lg btn-block" name="submit" style="color: green; font-family: fantasy;" id="bnt">Register</button>
                             
                         </p>
						 <a href="login.php">Already have an account? Login here</a>
						</form>
						
					</div>
					
				</div>
				
			</div>
			
		</div>
		
	</div>
<!-- 	
	<script>
		function submit() {
			alert("You have successfully submited")
		}
    </script> -->
</body>
</html>