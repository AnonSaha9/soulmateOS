<?php
// Start session for tracking
session_start();

// Set target date (Change this to your anniversary date)
$target_date = '2026-05-14 00:00:00'; // YYYY-MM-DD HH:MM:SS
$target_timestamp = strtotime($target_date);

// Check if it's already the anniversary (server time)
$server_time = time();
$timezone_offset = isset($_GET['tz']) ? intval($_GET['tz']) * 60 : 0; // minutes to seconds
$client_timestamp = $server_time + $timezone_offset;

// Store in session to prevent cheating
$_SESSION['server_time'] = $server_time;
$_SESSION['client_offset'] = $timezone_offset;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Secret is Coming | BBG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8a2be2;
            --primary-light: #9d4edd;
            --secondary: #ff6b9d;
            --accent: #ffd166;
            --dark: #0f0a1e;
            --dark-light: #1a142d;
            --gray: #2d2442;
            --light: #f5f0ff;
            --shadow: rgba(138, 43, 226, 0.2);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Countdown Section */
        .countdown-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .countdown-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 20%, var(--primary) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, var(--secondary) 0%, transparent 50%);
            opacity: 0.2;
            z-index: -1;
        }
        
        .countdown-content {
            max-width: 800px;
            padding: 60px 40px;
            background: rgba(26, 20, 45, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
            border: 1px solid var(--gray);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .countdown-content::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 107, 157, 0.1), transparent);
            transform: rotate(45deg);
            z-index: -1;
            animation: shine 8s infinite linear;
        }
        
        @keyframes shine {
            0% { transform: rotate(45deg) translateX(-100%); }
            100% { transform: rotate(45deg) translateX(100%); }
        }
        
        .countdown-title {
            font-size: 48px;
            margin-bottom: 30px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        .countdown-title span {
            font-family: 'Dancing Script', cursive;
            color: var(--accent);
            -webkit-text-fill-color: var(--accent);
        }
        
        .countdown-subtitle {
            font-size: 20px;
            margin-bottom: 40px;
            color: #d0c5e8;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Countdown Timer */
        .countdown-timer {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .timer-unit {
            background-color: var(--gray);
            border-radius: 15px;
            padding: 25px 20px;
            min-width: 120px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--primary-light);
        }
        
        .timer-value {
            font-size: 48px;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 10px;
            text-shadow: 0 0 10px rgba(255, 209, 102, 0.3);
        }
        
        .timer-label {
            font-size: 16px;
            color: #b8a9d9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Calendar Date */
        .anniversary-date {
            background-color: var(--dark-light);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 40px;
            border: 1px solid var(--secondary);
            position: relative;
            overflow: hidden;
        }
        
        .date-title {
            font-size: 18px;
            color: var(--accent);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .date-display {
            font-size: 36px;
            font-weight: 700;
            color: var(--light);
            font-family: 'Dancing Script', cursive;
        }
        
        .date-icon {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 40px;
            color: rgba(255, 107, 157, 0.2);
        }
        
        /* Secret Message */
        .secret-container {
            background-color: rgba(255, 209, 102, 0.1);
            border-radius: 15px;
            padding: 30px;
            border: 2px dashed var(--accent);
            margin-bottom: 30px;
            position: relative;
        }
        
        .secret-title {
            font-size: 22px;
            color: var(--accent);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .secret-message {
            font-size: 18px;
            color: #f5f0ff;
            line-height: 1.8;
        }
        
        .secret-icon {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--dark);
            padding: 0 20px;
            font-size: 24px;
            color: var(--secondary);
        }
        
        /* CTA Button */
        .demo-btn {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 18px 45px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px var(--shadow);
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .demo-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px var(--shadow);
        }
        
        .demo-btn:active {
            transform: translateY(0);
        }
        
        .demo-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }
        
        .demo-btn:hover::after {
            left: 100%;
        }
        
        /* Hidden Message */
        .hidden-message {
            margin-top: 40px;
            padding: 20px;
            background-color: rgba(138, 43, 226, 0.1);
            border-radius: 15px;
            border-left: 4px solid var(--primary);
            opacity: 0.8;
        }
        
        .hidden-message p {
            color: #b8a9d9;
            font-style: italic;
        }
        
        /* Timezone Info */
        .timezone-info {
            background-color: var(--gray);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
            color: #b8a9d9;
            border-left: 3px solid var(--primary);
        }
        
        /* Anti-cheat Warning */
        .cheat-warning {
            display: none;
            background-color: rgba(255, 87, 87, 0.2);
            border: 2px solid #ff5757;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            color: #ffcccc;
            animation: pulse 1.5s infinite;
        }
        
        /* Footer */
        .countdown-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--gray);
            color: #8a7aa9;
            font-size: 14px;
        }
        
        .heart {
            color: var(--secondary);
            animation: heartbeat 1.5s infinite;
            display: inline-block;
        }
        
        @keyframes heartbeat {
            0% { transform: scale(1); }
            5% { transform: scale(1.2); }
            10% { transform: scale(1.1); }
            15% { transform: scale(1.3); }
            50% { transform: scale(1); }
            100% { transform: scale(1); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .countdown-title {
                font-size: 36px;
            }
            
            .countdown-subtitle {
                font-size: 18px;
            }
            
            .timer-unit {
                min-width: 100px;
                padding: 20px 15px;
            }
            
            .timer-value {
                font-size: 36px;
            }
            
            .date-display {
                font-size: 28px;
            }
            
            .secret-message {
                font-size: 16px;
            }
        }
        
        @media (max-width: 480px) {
            .countdown-content {
                padding: 40px 20px;
            }
            
            .countdown-title {
                font-size: 28px;
            }
            
            .timer-unit {
                min-width: 80px;
                padding: 15px 10px;
            }
            
            .timer-value {
                font-size: 28px;
            }
            
            .timer-label {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="countdown-section">
        <div class="countdown-bg"></div>
        <div class="container">
            <div class="countdown-content">
                <h1 class="countdown-title">Something Special is Coming</h1>
                
                <p class="countdown-subtitle">
                    A surprise is waiting for you, but it's only available on a very special day!
                </p>
                
                <!-- Countdown Timer -->
                <div class="countdown-timer" id="countdown-timer">
                    <div class="timer-unit">
                        <div class="timer-value" id="days">00</div>
                        <div class="timer-label">Days</div>
                    </div>
                    
                    <div class="timer-unit">
                        <div class="timer-value" id="hours">00</div>
                        <div class="timer-label">Hours</div>
                    </div>
                    
                    <div class="timer-unit">
                        <div class="timer-value" id="minutes">00</div>
                        <div class="timer-label">Minutes</div>
                    </div>
                    
                    <div class="timer-unit">
                        <div class="timer-value" id="seconds">00</div>
                        <div class="timer-label">Seconds</div>
                    </div>
                </div>
                
                <!-- Anniversary Date -->
                <div class="anniversary-date">
                    <div class="date-title">The Big Reveal Date</div>
                    <div class="date-display" id="target-date"><?php echo date('F j, Y', $target_timestamp); ?></div>
                    <div class="date-icon">
                        <i class="fas fa-calendar-star"></i>
                    </div>
                </div>
                
                <!-- Anti-cheat Warning (Hidden by default) -->
                <div class="cheat-warning" id="cheat-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Time manipulation detected! The surprise is worth waiting for properly! 😊
                </div>
                
                <!-- Secret Message -->
                <div class="secret-container">
                    <div class="secret-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="secret-title">Secret Message</div>
                    <div class="secret-message" id="secret-message">
                        This content is locked until the countdown reaches zero. On that day, something amazing will be revealed!
                    </div>
                    
                    <!-- Timezone info -->
                    <div class="timezone-info" id="timezone-info">
                        <i class="fas fa-globe"></i> 
                        Countdown shown in your local timezone
                    </div>
                </div>
                
                <!-- CTA Button -->
                <button class="demo-btn" id="demo-btn">
                    <i class="fas fa-eye mr-2"></i> Preview What's Coming
                </button>
                
                <!-- Hidden Message -->
                <div class="hidden-message">
                    <p>
                        <i class="fas fa-info-circle mr-2"></i>
                        This is just a preview page. The real content will be revealed on the special day!
                    </p>
                </div>
                
                <!-- Footer -->
                <div class="countdown-footer">
                    Made with <span class="heart">❤</span> for BBG | Server time: <span id="server-time"><?php echo date('H:i:s'); ?></span> UTC
                </div>
            </div>
        </div>
    </div>

    <script>
        // PHP variables passed to JavaScript
        const TARGET_TIMESTAMP = <?php echo $target_timestamp * 1000; ?>; // Convert to milliseconds
        const SERVER_TIMESTAMP = <?php echo $server_time * 1000; ?>;
        const CLIENT_OFFSET = <?php echo $timezone_offset * 1000; ?>; // Convert to milliseconds
        
        // Anti-cheat variables
        let lastClientTime = Date.now();
        let lastServerCheck = SERVER_TIMESTAMP;
        let cheatAttempts = 0;
        
        // Detect client timezone offset
        const clientTimezoneOffset = new Date().getTimezoneOffset();
        const timezoneString = Intl.DateTimeFormat().resolvedOptions().timeZone;
        
        // Update timezone info
        document.getElementById('timezone-info').innerHTML = 
            `<i class="fas fa-globe"></i> Your timezone: ${timezoneString}`;
        
        // Function to get accurate time (mixes client and server time)
        function getSecureTime() {
            const clientNow = Date.now();
            const clientElapsed = clientNow - lastClientTime;
            
            // Calculate current server time based on last check + elapsed client time
            const estimatedServerTime = lastServerCheck + clientElapsed;
            
            // Anti-cheat: Detect if client time jumped backwards
            if (clientNow < lastClientTime - 10000) { // 10 seconds back
                cheatAttempts++;
                showCheatWarning();
            }
            
            lastClientTime = clientNow;
            return estimatedServerTime;
        }
        
        // Function to show cheat warning
        function showCheatWarning() {
            const warning = document.getElementById('cheat-warning');
            warning.style.display = 'block';
            
            // Add funny messages
            const messages = [
                "Nice try! But the surprise is worth waiting for! 😏",
                "Patience, my FACKBPT tWIN! Good things come to those who wait!",
                "Trying to cheat time? I see you! 😊",
                "The clock can't be tricked that easily! 😉"
            ];
            
            const randomMessage = messages[Math.floor(Math.random() * messages.length)];
            warning.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${randomMessage}`;
            
            // Hide after 5 seconds
            setTimeout(() => {
                warning.style.display = 'none';
            }, 5000);
        }
        
        // Function to update countdown with secure time
        function updateSecureCountdown() {
            const secureNow = getSecureTime();
            const distance = TARGET_TIMESTAMP - secureNow;
            
            // If countdown is over (based on server time)
            if (distance < 0) {
                // Check with server if it's really time
                checkServerTime();
                return;
            }
            
            // Calculate days, hours, minutes, seconds
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            // Display the results
            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
            
            // Update secret message based on time remaining
            updateSecretMessage(days);
            
            // Periodically check server time (every 5 minutes)
            if (Math.random() < 0.001) { // ~0.1% chance per call
                checkServerTime(true); // Silent check
            }
        }
        
        // Function to check server time
        function checkServerTime(silent = false) {
            fetch('timecheck.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        lastServerCheck = data.timestamp * 1000;
                        
                        // Update server time display
                        document.getElementById('server-time').textContent = 
                            new Date(data.timestamp * 1000).toUTCString().split(' ')[4];
                        
                        // If it's really time, redirect
                        if (data.timestamp >= <?php echo $target_timestamp; ?>) {
                            window.location.href = 'https://mahanverse.is-great.net/projects/5lp4l7p6/index.php';
                        }
                    }
                })
                .catch(error => {
                    if (!silent) {
                        console.log('Server time check failed, using client time');
                    }
                });
        }
        
        // Update secret message based on days remaining
        function updateSecretMessage(days) {
            const secretMessage = document.getElementById('secret-message');
            
            if (days > 30) {
                secretMessage.innerHTML = "Patience, my FACKBPT tWIN! Good things come to those who wait. The surprise is worth it!";
            } else if (days > 7) {
                secretMessage.innerHTML = "Getting closer! The anticipation is part of the fun. Something amazing is coming your way!";
            } else if (days >= 1) {
                secretMessage.innerHTML = "Almost there! Just a little while longer. Get ready for something special!";
            } else if (days === 0) {
                secretMessage.innerHTML = "<span style='color: var(--secondary); animation: pulse 2s infinite;'>TOMORROW IS THE DAY! 🎉</span> Get ready for the big reveal!";
            }
        }
        
        // Demo button functionality
        document.getElementById('demo-btn').addEventListener('click', function() {
            // Create a preview modal
            const previewModal = document.createElement('div');
            previewModal.style.position = 'fixed';
            previewModal.style.top = '0';
            previewModal.style.left = '0';
            previewModal.style.width = '100%';
            previewModal.style.height = '100%';
            previewModal.style.backgroundColor = 'rgba(0, 0, 0, 0.9)';
            previewModal.style.zIndex = '2000';
            previewModal.style.display = 'flex';
            previewModal.style.justifyContent = 'center';
            previewModal.style.alignItems = 'center';
            previewModal.style.backdropFilter = 'blur(10px)';
            
            previewModal.innerHTML = `
                <div style="background: var(--dark-light); padding: 40px; border-radius: 20px; max-width: 600px; width: 90%; border: 2px solid var(--primary); position: relative;">
                    <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: var(--dark-light); padding: 0 20px; color: var(--accent); font-size: 24px;">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h2 style="color: var(--accent); margin-bottom: 20px; text-align: center;">Preview of What's Coming</h2>
                    <p style="color: #d0c5e8; margin-bottom: 25px; line-height: 1.8; text-align: center;">
                        On the special day, you'll discover something truly amazing created just for you!
                    </p>
                    <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; margin-bottom: 30px;">
                        <div style="background: var(--gray); padding: 15px; border-radius: 10px; text-align: center; min-width: 120px;">
                            <div style="font-size: 24px; color: var(--accent); margin-bottom: 5px;"><i class="fas fa-heart"></i></div>
                            <div style="font-size: 14px; color: #b8a9d9;">Memories</div>
                        </div>
                        <div style="background: var(--gray); padding: 15px; border-radius: 10px; text-align: center; min-width: 120px;">
                            <div style="font-size: 24px; color: var(--accent); margin-bottom: 5px;"><i class="fas fa-laugh-squint"></i></div>
                            <div style="font-size: 14px; color: #b8a9d9;">Shits</div>
                        </div>
                        <div style="background: var(--gray); padding: 15px; border-radius: 10px; text-align: center; min-width: 120px;">
                            <div style="font-size: 24px; color: var(--accent); margin-bottom: 5px;"><i class="fas fa-star"></i></div>
                            <div style="font-size: 14px; color: #b8a9d9;">Surprises</div>
                        </div>
                    </div>
                    <p style="color: var(--secondary); font-style: italic; text-align: center; margin-bottom: 30px;">
                        "The best things in life are worth waiting for!"
                    </p>
                    <button id="close-preview" style="background: linear-gradient(90deg, var(--primary), var(--secondary)); color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; cursor: pointer; display: block; margin: 0 auto;">
                        Close Preview
                    </button>
                </div>
            `;
            
            document.body.appendChild(previewModal);
            
            // Close modal functionality
            document.getElementById('close-preview').addEventListener('click', function() {
                document.body.removeChild(previewModal);
            });
            
            // Close modal when clicking outside
            previewModal.addEventListener('click', function(e) {
                if (e.target === previewModal) {
                    document.body.removeChild(previewModal);
                }
            });
        });
        
        // Add interactive effects to timer units
        const timerUnits = document.querySelectorAll('.timer-unit');
        timerUnits.forEach(unit => {
            unit.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.5)';
            });
            
            unit.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.3)';
            });
        });
        
        // Initial server time check
        checkServerTime(true);
        
        // Update countdown immediately and then every second
        updateSecureCountdown();
        setInterval(updateSecureCountdown, 1000);
        
        // Check server time every 5 minutes
        setInterval(() => checkServerTime(true), 5 * 60 * 1000);
    </script>
</body>
</html>