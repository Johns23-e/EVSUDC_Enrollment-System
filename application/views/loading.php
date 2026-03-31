<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initializing Portal | EVSU Dulag</title>
    <style>
        :root {
            --evsu-red: #cc0000;
            --evsu-orange: #ff8800;
            --evsu-black: #1a1a1a;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            background-color: var(--evsu-black);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: var(--white);
        }

        .loading-container {
            text-align: center;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        /* 1. PULSING LOGO ANIMATION */
        .loader-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--evsu-red), var(--evsu-orange));
            border-radius: 20px;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 900;
            box-shadow: 0 0 30px rgba(204, 0, 0, 0.4);
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 30px rgba(204, 0, 0, 0.4); }
            50% { transform: scale(1.1); box-shadow: 0 0 60px rgba(255, 136, 0, 0.6); }
            100% { transform: scale(1); box-shadow: 0 0 30px rgba(204, 0, 0, 0.4); }
        }

        /* 2. PROGRESS BAR */
        .progress-wrapper {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .progress-bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, var(--evsu-red), var(--evsu-orange));
            border-radius: 10px;
            transition: width 0.4s ease;
        }

        /* 3. INFO TICKER */
        .status-text {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--evsu-orange);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .info-ticker {
            height: 50px;
            font-size: 1.1rem;
            font-weight: 400;
            color: rgba(255,255,255,0.8);
            line-height: 1.4;
        }

        /* FADE EFFECT FOR TEXT */
        .fade-in {
            animation: fadeIn 0.5s ease-in forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="loading-container">
        <div class="loader-logo">E</div>

        <p class="status-text" id="status">System Initializing</p>

        <div class="progress-wrapper">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="info-ticker" id="infoBox">
            Preparing your academic dashboard...
        </div>
    </div>

    <script>
        const infoTips = [
            "Did you know? EVSU is the oldest higher education institution in Region VIII.",
            "Reminder: Please have your digital 2x2 ID picture ready for upload.",
            "Pro-Tip: Use your institutional email for faster verification.",
            "Connecting to Dulag Campus secure database...",
            "Encrypting your session for privacy...",
            "Checking enrollment schedules for SY 2026-2027..."
        ];

        const progressBar = document.getElementById('progressBar');
        const infoBox = document.getElementById('infoBox');
        const statusText = document.getElementById('status');
        
        let progress = 0;
        let tipIndex = 0;

        // Simulate Loading Progress
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 100) progress = 100;
            
            progressBar.style.width = progress + "%";

            if (progress >= 100) {
                clearInterval(interval);
                statusText.innerText = "Access Granted";
                setTimeout(() => {
                    window.location.href = "<?php echo base_url('login'); ?>";
                }, 1000);
            }
        }, 600);

        // Cycle through Info Tips
        setInterval(() => {
            if (progress < 100) {
                tipIndex = (tipIndex + 1) % infoTips.length;
                infoBox.classList.remove('fade-in');
                
                // Trigger reflow for animation
                void infoBox.offsetWidth; 
                
                infoBox.innerText = infoTips[tipIndex];
                infoBox.classList.add('fade-in');
            }
        }, 3000);
    </script>
</body>
</html>