<!DOCTYPE html>


<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="bootstrap5/css/bootstrap.min.css">
	
</head>
<body>

	<title>A Website</title>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<style>
		body{
			margin: 0;
			padding: 0;
		}
		.nav{
			background-color: lightgreen;
			height: 40px;
			padding: 20px;
		}
		span{
			color: white;
		}
		.text-wrapper{
 			
 			background-color: lightblue;
 			color: black;
 			border-radius: 10px;
 			padding: 20px;
		}
		.sidebar{
			background-color: rgb(147, 147, 184);
			color: white;
			padding: 20px;
		}

		

	</style>
</head>
<body>
	<nav class="nav">
		<span>About Us</span>
	</nav>
	<div class="container">
		<div class="row" style="padding-top: 40px">
			<div class="col-md-8 col-lg-8">
				<div class="text-wrapper">
					<img src="img/skills.png" class="img-fluid">
				An unforgettable adventure with Renaissance Africa. Renaissance Africa which is a very wonderful establishment today was created by Some young Enthusiasts in the year 2020. It is a well known organization with about 200 students. It isn't just about learning; It's about mastering new skills and tackling new challenges. Our vibrant community of young enthusiasts are always aiming for the  top prize. We have engaging tutors who make learning an epic hour even for kids as young as 7. At Renaissance Africa, Our vision is to pioneeer a transformative digital landscape where innovation converges with impact.</p>  <p> We envisage a future where where cutting-edge technologies are not just tools, but catalysts for positive change. We offer a wide range of services & products such as Web development, web designs, corporate software solutions, and software learning resources. what make our services different is that we pay attention to customer satisfaction. Renaissance Africa, as our name implies, we are rebirthing africa,we are your reliable software & IT training company. We bring technical work to a very simple mode that can be easily understood by anyone anywhere. It is indeed a unique and special establishment for special people so parents endeavor to try it out. Come to Renaissance Africa, the home of unusual tech training, education and experience: learn courses like physics, Chemistry, Maths, php, javascript, css,html e.t.c. We educate, engage, explore and we give you a holistic experience. It is a promise that you will not regret it.</div>
			</div>




	

 <!-- <a href="" data-toggle="modal" data-target="#Renaissance">Modal</a>

<div class="modal fade" id="Renaissance" tabindex="-1" >
  <div class="modal-dialog modal-dialog-center modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-danger" id="exampleModalLabel">Attention!!!</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
    

       <img src="img/Welcome Scan.jpg" class="img-fluid">
       <p>Welcome back. Renaissance Africa has not been the same without you</p>


      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Send message</button>
      </div>
    </div>
  </div>
</div> -->







<!-- <div class="modal" tabindex="-1" id="loader">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">modal title</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close">
					dismiss
				</button>
				<div class="modal-body">
					<p>modal body text goes here</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
						Close
					</button>
					<button type="button" class="btn btn-primary">
						Save changes
					</button>
				</div>
					
				</div>
				
			</div>
			
		</div>
		
	</div>
	
</div> -->
	   <div class="contact">

    <div class="contact-wrapper">
       <h2 style="text-align: center;">Contact form</h2>
    <p style="text-align: center;"> Contact us now and we get back to you</p>
      
      <form>
      <p><input type="text" name="name" placeholder="Full name" ></p>
     <p> <input type="tel" placeholder="tel eg:08010102387"></p>
     <p> <textarea cols="115" name="comment" rows="14"></textarea></p>
      <p><button id="btn">Submit</button></p>

     </form>
     </div>

     
   </div>
   
    
<!-- <div class="contact">

    <div class="contact-wrapper">
       <h2 style="text-align: center;">Contact form</h2>
    <p style="text-align: center;"> Contact us now and we get back to you</p>
      
      <form>
      <p><input type="text" placeholder="Full name" ></p>
     <p> <input type="tel" placeholder="tel eg:08010102387"></p>
     <p> <textarea cols="115" rows="14"></textarea></p>
      <p><button id="btn">Submit</button></p>
-->
  

    <div class="footer">


        <p>Meet us:</p>
        <p>@08169304238</p>
        <p>Tiktok@Renaissanceafrica</p>
        <p>Twitter(X)@Renaissanceafrica</p>
        <p>Whatsapp@+2349041264534</p>
        <p>Instagram@theRenaissanceafrica.com.ng</p>
        <p>Internet@www.theRenaissanceafrica.com.ng</p>
        <p>Facebook@Renaissance Africa</p>
        <p>IBB way, Suite 20, Ladan plaza(Upstairs), Lokoja, Kogi State,Nigeria </p>
        <p style="font-weight: 400; font-size: 50px">Designed by Renaissance Africa</p> 

    </div>
    
<?php
$commentsFile = "contact.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"]) && isset($_POST["comment"])) {
    $name = htmlspecialchars($_POST["name"]);
    $comment = htmlspecialchars($_POST["comment"]);
    $time = date("Y-m-d H:i:s");
    $entry = "<div class='comment'><b>$name</b> <small>($time)</small><p>$comment</p></div>\n";

    file_put_contents($commentsFile, $entry, FILE_APPEND);
}

        if (file_exists($commentsFile)) {
            echo file_get_contents($commentsFile);
        } else {
            echo "<p>No contact feedback yet. Be the first!</p>";
        }
      ?>


		<script src="jquery/jquery.min.js"></script>
		<script src="bootstrap/js/bootstrap.bundle.js"></script>
		<script src="bootstrap/js/bootstrap.min.js"></script>

		<script type="text/javascript">
			// alert('Renaissance');
			$('#Renaissance').modal('show')


</script>

	
</body>
</html>