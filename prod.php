<?php
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

if (isset($_POST['set_username'])) {
    $username = trim($_POST['username']);
    if (!in_array($username, $_SESSION['users']) && $username !== '') {
        $_SESSION['users'][] = $username;
    }
    $_SESSION['current_user'] = $username;
    $_SESSION['show_greeting'] = true;
    if (!isset($_SESSION['tasks'][$username])) {
        $_SESSION['tasks'][$username] = [];
    }
    // header("location: index.php");
    // exit;
}

// Handle delete user
if (isset($_POST['delete_user'])) {
    $del_user = $_POST['delete_user'];
    if (($key = array_search($del_user, $_SESSION['users'])) !== false) {
        unset($_SESSION['users'][$key]);
        unset($_SESSION['tasks'][$del_user]);
        if ($_SESSION['current_user'] === $del_user) {
            unset($_SESSION['current_user']);
        }
        // header("location: index.php");
        // exit;
    }
}

// Handle task addition
if (isset($_POST['add_task']) && isset($_SESSION['current_user'])) {
    $task = trim($_POST['task']);
    if ($task !== '') {
        $_SESSION['tasks'][$_SESSION['current_user']][] = $task;
    }
    // header("location: index.php");
    // exit;
}

// Handle task deletion
if (isset($_POST['delete_task']) && isset($_SESSION['current_user'])) {
    $index = $_POST['delete_task'];
    array_splice($_SESSION['tasks'][$_SESSION['current_user']], $index, 1);
    // header("location: index.php");
    // exit;
}

$current_user = $_SESSION['current_user'] ?? null;
$tasks = $current_user ? $_SESSION['tasks'][$current_user] ?? [] : [];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Todo Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        .box {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 { margin-top: 0; }
        input[type="text"] {
            padding: 8px;
            width: 70%;
            margin-right: 10px;
        }
        button {
            padding: 8px 14px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        .task {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .delete-btn {
            background: transparent;
            border: none;
            cursor: pointer;
        }
        .greeting {
            font-size: 1.5em;
            color: green;
            animation: fadeIn 2s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        .users {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

<?php if (!$current_user): ?>
    <div class="box">
        <h2>Enter your name to start:</h2>
        <form method="post">
            <input type="text" name="subjects" name="username" required>
            <button type="submit" name="set_username">Submit</button>
        </form>
    </div>

    <div class="box">
        <h2>Other Users</h2>
        <div class="users">
            <?php foreach ($_SESSION['users'] as $user): ?>
                <form method="post" class="user-item">
                    <span><?= htmlspecialchars($user) ?></span>
                    <button name="delete_user" value="<?= htmlspecialchars($user) ?>">Delete</button>
                </form>
            <?php endforeach; ?>
        </div>
    </div>

<?php else: ?>
    <?php if ($_SESSION['show_greeting'] ?? false): ?>
        <p class="greeting">Hi, <?= htmlspecialchars($current_user) ?>! 👋</p>
        <?php $_SESSION['show_greeting'] = false; ?>
    <?php endif; ?>

    <div class="box">
        <h2>Welcome, <?= htmlspecialchars($current_user) ?></h2>
        <form method="post">
            <input type="text" name="subjects" name="task" placeholder="Enter task..." required>
            <button name="add_task">Remind</button>
        </form>
    </div>

    <div class="box">
        <h2>Your Tasks</h2>
        <?php foreach ($tasks as $index => $task): ?>
            <div class="task">
                <label>
                    <input type="checkbox">
                    <?= htmlspecialchars($task) ?>
                </label>
                <form method="post">
                    <input type="hidden" name="delete_task" value="<?= $index ?>">
                    <button class="delete-btn" title="Delete">
                        <!-- SVG delete icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 0 24 24" fill="red">
                            <path d="M3 6h18v2H3V6zm2 3h14v12c0 1.1-.9 2-2 2H7c-1.1 0-2-.9-2-2V9zm3 2v8h2v-8H8zm4 0v8h2v-8h-2zm4 0v8h2v-8h-2z"/>
                        </svg>
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="box">
        <h2>Other Users</h2>
        <div class="users">
            <?php foreach ($_SESSION['users'] as $user): ?>
                <form method="post" class="user-item">
                    <span><?= htmlspecialchars($user) ?></span>
                    <button name="delete_user" value="<?= htmlspecialchars($user) ?>">Delete</button>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<br><br>
<table border="3">
<caption>Enter a Timetable</caption>
<tr>
	<th>DAY/TIME</th><th>8:00am-8:40am</th><th>8:40am-9:20am</th><th>9:20am-10:00am</th><th>10:00am-10:30am</th><th>10:30am-11:10am</th>
	<th>11:10am-11:50am</th><th>11:50am-12:30pm</th><th>12:30pm-12:40pm</th><th>12:40pm-1:20pm</th><th>1:20pm-2:00pm</th><th>2:00pm-2:30pm</th><th>2:30pm-3:00pm</th><th>3:00pm-3:30pm</th>
</tr>
<tr>
	<td>MONDAY</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td rowspan="4">BREAK TIME</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td rowspan="4">SHORT BREAK</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td rowspan="4">LESSON BREAK</td><td colspan="2" rowspan="2">LESSON</td>
</tr>
<tr>
	<td>TUESDAY</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td>
</tr>
<tr>
	<td>WEDNESDAY</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td colspan="2">SPORTS/CLUBS AND SOCIETIES</td>
</tr>
<tr>
	<td>THURSDAY</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td>-</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td colspan="2">LESSON</td>
</tr>
<tr>
	<th>DAY/TIME</th><th>8:00am-8:30am</th><th>8:30am-9:00am</th><th>9:00am-9:30am</th><th>9:30am-10:00am</th><th>10:00am-10:30am</th><th>10:30am-11:00am</th><th>11:00am-11:30am</th><th>11:30am-12:00pm</th><th>12:00pm-1:15pm</th>
</tr>
<tr>
	<td>FRIDAY</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td>BREAK TIME</td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td><input type="text" name="subjects"></td><td>FELLOWSHIP</td>
</tr>

</table><br><br>

<form action="prod.php">
                <h2>Colour Blender </h2><br><input type="Color">
</form>


</body>
</html>





<!-- <!DOCTYPE html>
<html lang="en">
<head> -->
    <!-- <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="prod.css">
    <title>your handy webby</title>
    <script src="c:\xampp\htdocs\EDET\jquery.min.js.download c:\xampp\htdocs\EDET\font-awesome.css">
$(".dull").click(function(){
  $("p").removeClass("intro";)
}) -->
<!-- //     </script>
// </head>
// <body>
//     <form action="prod.php">
//     <div class='container'>
        
//     <h2><i>Hi</i></h2>
// <input type="text" name="subjects" placeholder="Enter todo">
// <button>
//  Submit
// </button>
// <div class="mini-container">
// <p><input type="checkbox"> Take out the trash 
// <button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
// </p></input> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Fetch water 
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p>
 <br><br> -->
<!-- </div> -->

<!-- <p><input type="checkbox"> Buy Charcoal
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Have a siesta 
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->
<!-- 
<p><input type="checkbox"> See Grandma
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Go to market
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Visit the arcade 
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Go to church
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->

<!-- <p><input type="checkbox"> Workout
<button class="dull"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FF9292"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
</input></p> -->
<!-- <br><br> -->
<!-- 
<button class="it">
  Login
</button>
</div>
</div>

    </div> -->
<!-- </form> -->
    <!-- <script type="text/javascript">
     
        alert(' Welcome to your Handy webby')


    </script> -->
<!-- </body>

</html> -->

<!-- Copyright (C) Microsoft Corporation. All rights reserved. -->
<!-- <html>

<head>
  <meta charset="UTF-16" />
  <script src="edge://resources/js/load_time_data.js" type="module"></script>
  <script src="strings.m.js" type="module"></script>
  <script src="surf-trusted.js" type="module"></script>
</head>

<body style="color: white; margin: 0px">
  <iframe
    height="100%"
    width="100%"
    src="chrome-untrusted://surf/"
    id="untrusted-iframe"
    allow="clipboard-write"
    style="border: 0px">
  </iframe>
</body>

</html> -->

