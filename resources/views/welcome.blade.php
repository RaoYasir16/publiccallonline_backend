<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Public Call Online is coming soon! Stay tuned for our new website and application launch.">
    <meta name="keywords" content="coming soon, public call online, website launch, development">
    <meta name="author" content="Your Company">
    <title>Coming Soon | Public Call Online</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/temp-assets/logo.jpeg') }}">

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Roboto', sans-serif;
            color: white;
            background-color: #000;
            overflow: hidden;
        }

        .coming-soon {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            text-align: center;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)),
            url('https://your-image-url.jpg') no-repeat center center/cover;
            padding: 20px;
        }

        .logo img {
            max-width: 100%;
            height: auto;
            width: 200px;
            animation: fadeIn 2s ease-in-out;
        }

        h1 {
            font-size: 48px;
            margin: 20px 0;
            animation: fadeIn 3s ease-in-out;
        }

        p {
            font-size: 20px;
            margin: 20px 0 40px;
            animation: fadeIn 4s ease-in-out;
            line-height: 1.5;
        }

        .countdown {
            font-size: 26px;
            letter-spacing: 1px;
            animation: fadeIn 5s ease-in-out;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px 30px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 20px;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }

        /* Hover effects */
        h1:hover, p:hover {
            color: #f39c12;
            transition: color 0.3s ease-in-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            h1 {
                font-size: 32px;
            }

            p {
                font-size: 18px;
            }

            .countdown {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
<div class="coming-soon">
    <div class="logo">
        <img src="{{ asset('assets/temp-assets/logo.jpeg') }}" alt="Public Call Online Logo">
    </div>
    <h1>Coming Soon</h1>
    <p>We are currently under development. Our new website and application are launching soon. Stay tuned!</p>
    <div class="countdown" id="countdown">
        Launching in:
    </div>
</div>

<script>
    // Set the target date for the countdown
    var targetDate = new Date("April 15, 2025 00:00:00").getTime();

    // Update the countdown every second
    var countdownFunction = setInterval(function () {
        // Get the current date and time
        var now = new Date().getTime();

        // Calculate the difference between now and the target date
        var difference = targetDate - now;

        // Calculate time components
        var days = Math.floor(difference / (1000 * 60 * 60 * 24));
        var hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((difference % (1000 * 60)) / 1000);

        // Display the result
        document.getElementById("countdown").innerHTML = "Launching in: " + days + " Days " + hours + " Hours "
            + minutes + " Minutes " + seconds + " Seconds";

        // If the countdown is over, display some text
        if (difference < 0) {
            clearInterval(countdownFunction);
            document.getElementById("countdown").innerHTML = "We're Live!";
        }
    }, 1000);
</script>

</body>
</html>
