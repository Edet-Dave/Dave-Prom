<?php
date_default_timezone_set('UTC'); // Change to your timezone
$current_time = date("H:i:s");

$alarm_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alarm_time'])) {
    $alarm_time = $_POST['alarm_time'];
    if ($alarm_time == date("H:i")) {
        $alarm_message = "⏰ Alarm Time! It's $alarm_time!";
    } else {
        $alarm_message = "Alarm set for $alarm_time. Current time is " . date("H:i");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Smartwatch</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f5f5f5;
        }
        .clock {
            font-size: 48px;
            margin: 20px 0;
        }
        .alarm-form {
            margin-top: 30px;
        }
        input[type="time"] {
            padding: 10px;
            font-size: 18px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            font-size: 18px;
            margin-top: 10px;
        }
        .message {
            margin-top: 20px;
            font-size: 20px;
            color: red;
        }
    </style>
</head>
<body>
    <h1>PHP-Only Clock App</h1>
    <div class="clock">🕒 Server Time: <?php echo $current_time; ?></div>

    <div class="alarm-form">
        <form method="post">
            <label for="alarm_time">Set Alarm (HH:MM):</label><br>
            <input type="time" id="alarm_time" name="alarm_time" required>
            <br><input type="submit" value="Set Alarm">
        </form>
        <div class="message"><?php echo $alarm_message; ?></div>
    </div>

    <p><em>Note: You must refresh the page to see time updates or check for alarms.</em></p>

    
</body>
</html>
