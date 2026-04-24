<!DOCTYPE html>
<html>
<head>
    <title>Auth</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* BUBBLE BACKGROUND */
        .bg-bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .bg-bubbles span {
            position: absolute;
            display: block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            animation: move 20s linear infinite;
            bottom: -150px;
            border-radius: 50%;
        }

        .bg-bubbles span:nth-child(1) { left: 10%; width: 80px; height: 80px; animation-delay: 0s; }
        .bg-bubbles span:nth-child(2) { left: 20%; animation-delay: 2s; }
        .bg-bubbles span:nth-child(3) { left: 25%; width: 60px; height: 60px; animation-delay: 4s; }
        .bg-bubbles span:nth-child(4) { left: 40%; animation-delay: 0s; }
        .bg-bubbles span:nth-child(5) { left: 70%; animation-delay: 3s; }
        .bg-bubbles span:nth-child(6) { left: 80%; width: 90px; height: 90px; animation-delay: 5s; }

        @keyframes move {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; }
        }

        /* CARD MODERN */
        .auth-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 20px;

            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);

            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            color: white;
        }

        .auth-card h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .form-control {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .form-control:focus {
            box-shadow: none;
            background: rgba(255,255,255,0.3);
            color: white;
        }

        .btn-primary {
            background: #00c6ff;
            border: none;
        }

        .btn-primary:hover {
            background: #0072ff;
        }

        a {
            color: #fff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<!-- BACKGROUND ANIMATION -->
<div class="bg-bubbles">
    <span></span><span></span><span></span><span></span><span></span><span></span>
</div>

<!-- CONTENT -->
<div class="auth-card">
    @yield('content')
</div>

</body>
</html>