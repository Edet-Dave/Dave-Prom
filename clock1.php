<?php
date_default_timezone_set('UTC');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smartwatch Web App</title>
    <link rel="stylesheet" href="style.css">
    <!-- <link rel="manifest" href="manifest.json"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h1>🕒 Smartwatch Web App</h1>

    <div class="clock-container">
        <div id="clock">--:--:--</div>
    </div>

    <div class="alarm-container">
        <h2>⏰ Set Alarm</h2>
        <input type="time" id="alarmTime">
        <button onclick="setAlarm()">Set Alarm</button>
        <p id="alarmStatus">No alarm set.</p>
    </div>

    <div class="stopwatch-container">
        <h2>⏱ Stopwatch</h2>
        <div id="stopwatch">00:00:00</div>
        <button onclick="startStopwatch()">Start</button>
        <button onclick="stopStopwatch()">Stop</button>
        <button onclick="resetStopwatch()">Reset</button>
    </div>

    <audio id="alarmSound" src="We wait on you.mp3"></audio>

    <video controls preload="auto" width="500px" height="300px" src="img\Gifted.Hands.The.Ben.Carson.Story.2009.avi">
		<source src="img\Gifted.Hands.The.Ben.Carson.Story.2009.avi" type="Video.avi">
			</video>

            
    <!-- <audio src="We wait on you.mp3"><source src="We wait on you.mp3"></audio> -->

    <script>


function updateClock() {
    const now = new Date();
    const clock = document.getElementById("clock");
    clock.textContent = now.toLocaleTimeString();
    requestAnimationFrame(updateClock);
}
updateClock();

let alarmTime = null;
let alarmTriggered = false;

function setAlarm() {
    const timeInput = document.getElementById("alarmTime").value;
    if (!timeInput) return;

    alarmTime = timeInput;
    document.getElementById("alarmStatus").textContent = `Alarm set for ${alarmTime}`;
}

function checkAlarm() {
    if (!alarmTime) return;

    const now = new Date();
    const currentTime = now.toTimeString().slice(0, 5);

    if (currentTime === alarmTime && !alarmTriggered) {
        alarmTriggered = true;
        triggerAlarm();
    }

    if (currentTime !== alarmTime) {
        alarmTriggered = false;
    }
}
setInterval(checkAlarm, 1000);

function triggerAlarm() {
    const alarmSound = document.getElementById("alarmSound");
    alarmSound.play();

    if ('vibrate' in navigator) {
        navigator.vibrate([500, 200, 500]);
    }

    if (Notification.permission === "granted") {
        new Notification("⏰ Alarm Time!", { body: "Your alarm is ringing!" });
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission();
    }
}

// Stopwatch
let stopwatchInterval = null;
let stopwatchTime = 0;

function formatTime(ms) {
    const sec = Math.floor(ms / 1000) % 60;
    const min = Math.floor(ms / 60000) % 60;
    const hr = Math.floor(ms / 3600000);
    return `${String(hr).padStart(2, '0')}:${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;
}

function updateStopwatchDisplay() {
    document.getElementById("stopwatch").textContent = formatTime(stopwatchTime);
}

function startStopwatch() {
    if (stopwatchInterval) return;
    const startTime = Date.now() - stopwatchTime;

    stopwatchInterval = setInterval(() => {
        stopwatchTime = Date.now() - startTime;
        updateStopwatchDisplay();
    }, 1000);
}

function stopStopwatch() {
    clearInterval(stopwatchInterval);
    stopwatchInterval = null;
}

function resetStopwatch() {
    stopStopwatch();
    stopwatchTime = 0;
    updateStopwatchDisplay();
}

// Request Notification permission on load
document.addEventListener('DOMContentLoaded', () => {
    if ('Notification' in window) {
        Notification.requestPermission();
    }
});


// https://notificationsounds.com/alarm-sounds

self.addEventListener('install', function(e) {
    e.waitUntil(
        caches.open('smartwatch-cache').then(function(cache) {
            return cache.addAll([
                '/smartwatch-app/',
                '/smartwatch-app/index.php',
                '/smartwatch-app/style.css',
                '/smartwatch-app/app.js',
                '/smartwatch-app/alarm.mp3'
            ]);
        })
    );
});

self.addEventListener('fetch', function(e) {
    e.respondWith(
        caches.match(e.request).then(function(response) {
            return response || fetch(e.request);
        })
    );
});


if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js')
        .then(() => console.log("Service Worker registered"));
}

    </script>
</body>
</html>

