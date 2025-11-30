<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: logining.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
	 <title>Renaissance Africa</title>
	<link rel="stylesheet" type="text/css" href="bootstrap4\css\bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="model.css">
	<link rel="icon" type="Image/icon" href="Welcome Scan.Jpg">

</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
		<a class="navbar-brand" href="#">	 <img class="icon" src="img/Welcome Scan.jpg" width="40" height="40"><i style="position: relative; bottom:10px; margin: 5px;"></i>Renaissance Africa</a>
		<button class="navbar-toggler" data-toggle="collapse" type="button" data-target="#thenavbar">
			<span class="navbar-toggler-icon"></span>
			
		</button>



		<div class="collapse navbar-collapse" id="thenavbar">
			<ul class="navbar-nav ml-auto">

				
                <li class="nav-item"><a class="nav-link" href="#Notes">Learn</a></li>
                <li class="nav-item"><a class="nav-link" href="tech.php">Tech Projects</a></li>
               				<li class="nav-item"><a class="nav-link" href="renaissance africa_Phoenix.pdf">Learn a Theory (PSEL) </a></li>
				
				<div class="dropdown">


			<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
				More From Us
				<span class="caret"></span>
			</button>

			<ul class="dropdown-menu">
                <li class="dropdown-item"><a href="Dictionary.html">Dictionary </a></li>
                <li class="dropdown-item"><a href="Calculator.php">Calculator </a></li>
			<li class="dropdown-item"><a href="career.php">Career Counseling  </a></li>
			<li class="dropdown-item"><a href="Quotes.html">Quotes  </a></li>
			<li class="dropdown-item"><a href="Seeder.php">Plant Checker  </a></li>
			<li class="dropdown-item"><a href="attendance.php"><i>Teacher's Attendance Sheet</i></a></li>
            <li class="dropdown-item"><a href="Trade.php">Learn a Trade</a></li>
				<li class="dropdown-item"><a href="upload.php">Forum</a></li>
				 <li class="dropdown-item"><a href="converter.html">Converter</a></li>
				<li class="dropdown-item"><a href="Websites.html">Educative Websites</a></li>
				<li class="dropdown-item"><a href="Game App.html">Quiz</a></li>
				<li class="dropdown-item"><a href="Game.php">Game </a></li>
				<li class="dropdown-item"><a href="clock.php">Alarm Checker</a></li>
				<li class="dropdown-item"><a href="clock1.php">StopWatch/Take a Break</a></li>
				<li class="dropdown-item"><a href="story.php">Read a story</a></li>
				<li class="dropdown-item"><a href="combat.php">Your Info</a></li>
				<li class="dropdown-item"><a href="Innovation.php">Innovational Books</a></li>
				<li class="dropdown-item"><a href="prod.php">Todolist(personal timetable)</a></li>
				 <li class="dropdown-item"><a href="contact.php">Contact/About Us</a></li>
			  <li class="dropdown-item"><a  href="index.html">Other</a></li>
			  
				
			
                
			
                
				
			</ul>
			
		</div>
		 <li class="nav-item"><a class="nav-link" href=""> <i class="fa fa-refresh"></i></a></li>
		<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>	  
	
			 </ul>

           </div>
		</nav>


		<!-- label for="browser">enter your favorite browser</label><br>
<input name="browser" list="browsers" id="browser">
<datalist id="browsers">
	<option value="firefox">firefox</option>
	<option value="chrome">chrome</option>
	<option value="google">google</option>
	<option value="internet explorer">internet explorer</option>
	<option value="safari">safari</option>
	<option value="microsoft edge">microsoft edge</option>
	<option value="Opera mini">opera mini</option>
	<option value="pheonix">pheonix</option>
</datalist>
 -->



        <!--figure>
		<img src="My Quiz Game.png" alt="">
			<p>my picture</p>
	</figure>-->
	<!--<ul contentedible="true">
		<li>Hello</li>
		<li>Hi</li>
	</ul>-->
	<!-- <center><video controls preload="auto" width="500px" height="300px">
		<source src="video.mp4" type="">
			</video></body></center> -->
			<!-- <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1> -->
			<!-- <marquee behavior="" direction="down" scrollamount="78"><img src="img\Tulips.jpg" alt="No marquee available"></marquee> -->



		<marquee behavior="" direction="" scrollamount="1" style="background-color: lightblue;">
			<div id="status" class="status offline">Checking...</div>

		</marquee>

		<!--
		.blink{
		animation: blinker 1.5s linear infinite; 
		color:red;
		font-family: sans serif;
	}

	@keyframes blinker{
	50%{
	opacity
}

} -->
<div id="demo" class="carousel slide" data-ride="slide">

		<ul class="carousel-indicators">
			<li data-target="#demo" data-slide="0"></li>
			<li data-target="#demo" data-slide="1"></li>
			<li data-target="#demo" data-slide="2"></li>
			<li data-target="#demo" data-slide="3"></li>
			<li data-target="#demo" data-slide="4"></li>
			<li data-target="#demo" data-slide="5"></li>
			<li data-target="#demo" data-slide="6"></li>
		
		</ul>
		<div class="carousel-inner">

	
	<div class="carousel-item active"><div class="crs"><h3 class="text-light text-center">Start Now With The No.1 Study Website</h3></div></div>
	<div class="carousel-item"><div class="car"><h3 class="text-light text-center">So What Are You Waiting For?</h3></div></div>
	<div class="carousel-item"><div class="cars"><h3 class="text-light text-center">Learn-Unlearn-Relearn</h3></div></div>
	<div class="carousel-item"><div class="care"><h3 class="text-light text-center">Your Education Hub For Resources, Tutoring, And More!</h3></div></div>
		<div class="carousel-item"><div class="cris"><h3 class="text-light text-center">Renaissance Africa Has Not Been The Same Without You</h3></div></div>
		<div class="carousel-item"><div class="cri"><h3 class="text-light text-center">Challenge Your Self And Improve Your Skills</h3></div></div>
		<div class="carousel-item"><div class="chem"><h3 class="text-light text-center">Your Satisfaction Is Our Priority ♥ !</h3></div></div>

		<a class="carousel-control-prev" href="#demo" data-slide="prev">

			<span class="carousel-control-prev-icon"></span>
		</a>

		<a class="carousel-control-next" href="#demo" data-slide="next">

			<span class="carousel-control-next-icon"></span>

		</a>

		</div>


    
     </div>
    </div>

    
     </div>

	<br><br>
	 <!-- <button id="btn1">Notes </button>
	 	 <button id="btn2">Questions </button>

		 	 <button id="btn3">Video</button> -->
			 <div class="real">

    <div class="title" id="Notes">
        <h1 id="services">Notes</h1>
    </div>

    <div class="container">

        <div class="main-container">
           <div class="item">
                  <a href="Notes\Lamlad's Mathematics_compressed.pdf">Mathematics</a>
           </div>
           <div class="item">
            <a href="Notes\Essential-English.pdf"> English</a>
           </div>
		    <div class="item">
				<a href="Notes/CIVIC education G-6 final 2019.pdf">Civic</a>
			</div>
           <div class="item">
            <a href="Notes\Lamlad Physics.pdf" id="physics">  Physics </a>
           </div>
            <div class="item">
			<a href="Notes\Lamlad Chemistry.pdf">Chemistry</a>
			</div>
            <div class="item">
			<a href="Notes/Lamlard biology 📓.pdf">Biology</a>
			</div>

         <div class="item">
			<a href="Notes\fundamentals-of-accounting.pdf">Accounting</a>
			</div>
	    <div class="item">
			<a href="Notes\Types-of-government.pdf">Government</a>
			</div>
		 <div class="item">
			<a href="Notes\Literature S4, SB.pdf">Lit-In-English</a>
			</div>
        </div>

        <br><br><br>

		<div class="title" id="Questions">
        <h1 id="services">Past Questions</h1>
    </div>

    <div class="container">

        <div class="main-container">
           <div class="item">
                 <a href="maths.php"> Mathematics </a>
           </div>
           <div class="item">
          <a href="Notes\test-inglese.pdf">  English</a>
           </div>
		    <div class="item">
			<a href="Notes\1001 Nigeria Current Affairs Questions 2026 (Updated) - FlashLearners">Civic(Current Affairs)</a>
			</div>
           <div class="item">
               <a href="physics.html">Physics</a>
           </div>
            <div class="item">
			<a href="Chemistry.php">Chemistry</a>
			</div>
            <div class="item">
			<a href="biology.html">Biology</a>
			</div>

         <div class="item">
			<a href="Notes\Accountig-Interview-questions.pdf">Accounting</a>
			</div>
	    <div class="item">
			<a href="Notes\2020 Government.pdf">Government</a>
			</div>
		 <div class="item">
			<a href="Notes\2020 Literature-In-English.pdf">Lit-In-English</a>
			</div>
        </div>

        <br><br><br>

		<div class="title" id="Video">
        <h1 id="services">Videos/Audios (ONLINE)</h1>
    </div>

    <div class="container">

        <div class="main-container">
           <div class="item">
               <a href="www.youtube.com/@learningbaze">  Maths</a> 
           </div>
           <div class="item">
           <a href="www.youtube.com/@MyschoolNigeria"> English</a> 
           </div>
           <div class="item">
             <a href="www.youtube.com/@EguonoEkwem">  Physics</a>
           </div>
            <div class="item">
			<a href="www.youtube.com/@klacifyacademy">Chemistry</a>
			</div>
         <div class="item">
			<a href="www.youtube.com/@FOGAccountancyTutorials">Accounting</a>
			</div>
	    <div class="item">
			<a href="www.youtube.com/@yourstudypath">Government</a>
			</div>

        </div>

        <br><br><br>

    </div>

           </div>

  
     </form>
     </div>

</div>
   </div>
    

  	<?php


?>


		<footer class="bg-dark">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-5">

		<h2 class="text-warning">All rights reserved ©2025</h2>

	</div>
</div>
</div>
	</footer>


		<script type="text/javascript" src="jquery/jquery.min.js"></script>
		<script src="bootstrap4/bootstrap.bundle.js"></script>
		<script src="bootstrap4/js/bootstrap.min.js"></script>

		<script>

	$(document).ready(function(){

		$('.carousel').carousel({

			ride:true,
			interval:2000

		});

	})

	function updateStatus(isOnline) {
        const badge = document.getElementById("status");
        if (isOnline) {
            badge.textContent = "<?php echo $_SESSION["username"]; ?> is Online";
            badge.classList.remove("offline");
            badge.classList.add("online");
        } else {
            badge.textContent = "<?php echo $_SESSION["username"]; ?> is Offline";
            badge.classList.remove("online");
            badge.classList.add("offline");
        }
    }

    // Initial check
    updateStatus(navigator.onLine);

    // Listen for fluctuations in connectivity
    window.addEventListener("online", () => updateStatus(true));
    window.addEventListener("offline", () => updateStatus(false));

	diagnoseErrors()

</script>
<!-- 
// var getResult = prompt("Please Enter Your Username For Additional Security");
// if (getResult=id) {
	
// }

// alert("Welcome".getResult) -->


<!-- 
// 	  document.getElementById('btn').onclick=function(){
//     document.getElementById('text').innerHTML="Hello";
//     document.getElementById('text').style.fontSize="200px";
//     document.getElementById('img').setAttribute('src','images/favicon.png');
// }

// document.getElementById('Notes').onclick=function(){
//     document.getElementById('Note').setAttribute('src','images/bulbon.png');
//     document.getElementById('inp').setAttribute('type','number');
//     document.getElementById('inp').setAttribute('title','David');
//     document.getElementById('inp').setAttribute('placeholder','123');
// }

//     storeAttr =  document.getElementById('img').setAttribute('border');
//     if(storeAttr=='20px')

// document.getElementById('btn2').onclick=function(){
//     document.getElementById('img1').setAttribute('src','images/bulboff.jpg');
// }
 -->

	
</body>
</html>


    