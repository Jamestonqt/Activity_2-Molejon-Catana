<?php
session_start();
require_once('connection.php');
require_once('classes/User.php');

$user = new User($connect);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find user by username
    $stmt = $connect->prepare("SELECT * FROM user_table WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result && $result['password'] == $password) {
        // Set session variables
        $_SESSION['first_name'] = $result['first_name'];
        $_SESSION['last_name'] = $result['last_name'];
        $_SESSION['username'] = $result['username'];

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            overflow: hidden;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Modern teal → navy gradient for high contrast and accessibility */
            background: linear-gradient(135deg, #0f172a 0%, #0ea5a4 100%);
            position: relative;
        }

        /* Floating circles background */
        .floating-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.06); /* more subtle */
            animation: float 12s infinite ease-in-out;
        }

        .circle:nth-child(1) { width: 80px; height: 80px; left: 10%; animation-delay: 0s; }
        .circle:nth-child(2) { width: 120px; height: 120px; left: 70%; animation-delay: 2s; }
        .circle:nth-child(3) { width: 60px; height: 60px; left: 40%; animation-delay: 4s; }
        .circle:nth-child(4) { width: 100px; height: 100px; left: 85%; animation-delay: 6s; }
        .circle:nth-child(5) { width: 90px; height: 90px; left: 20%; animation-delay: 8s; }

        @keyframes float {
            0% { transform: translateY(100vh) scale(0.8); opacity: 0.5; }
            50% { opacity: 0.9; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

        /* Login Box */
        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
            z-index: 10;
            position: relative;
            animation: slide 1s ease-in-out;
        }

        @keyframes slide {
            from { transform: translateY(-40px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        h3 {
            font-weight: bold;
            color: #343a40;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            font-weight: bold;
            background: linear-gradient(90deg, #007bff, #6610f2);
            border: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .alert {
            font-size: 14px;
        }

        /* Additional animations and overrides */
        /* make the background animate through multiple hues */
        body {
            background-image: linear-gradient(120deg, #0f172a 0%, #0ea5a4 25%, #7dd3fc 60%, #0ea5a4 100%);
            background-size: 400% 400%;
            animation: gradientShift 18s ease infinite;
        }

        @keyframes gradientShift {
            0%{ background-position: 0% 50%; }
            25%{ background-position: 50% 50%; }
            50%{ background-position: 100% 50%; }
            75%{ background-position: 50% 50%; }
            100%{ background-position: 0% 50%; }
        }

        /* make floating circles move with slight rotation and blur for depth */
        .circle {
            animation: float 12s infinite ease-in-out, rotate 30s linear infinite;
            filter: blur(0.6px);
            opacity: 0.9;
        }

        @keyframes rotate {
            from{ transform: rotate(0deg); }
            to{ transform: rotate(360deg); }
        }

        /* login box gentle bobbing and hover pop */
        .login-box {
            animation: slide 0.9s cubic-bezier(.2,.9,.3,1), bob 6s ease-in-out infinite;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        @keyframes bob {
            0% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0); }
        }

        .login-box:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 18px 40px rgba(2,6,23,0.45);
        }

        /* input focus animation */
        .form-control {
            transition: box-shadow .18s ease, border-color .18s ease, transform .12s ease;
        }
        .form-control:focus {
            box-shadow: 0 6px 20px rgba(14,165,164,0.12);
            border-color: #0ea5a4;
            transform: translateY(-2px);
            outline: none;
        }

        /* animated gradient button */
        .btn-primary{
            background-size: 200% 200%;
            animation: btnGradient 6s ease infinite;
            transition: transform .12s ease, box-shadow .12s ease;
        }
        @keyframes btnGradient{
            0%{ background-position: 0% 50%; }
            50%{ background-position: 100% 50%; }
            100%{ background-position: 0% 50%; }
        }
        .btn-primary:active{
            transform: scale(.99);
            box-shadow: 0 6px 14px rgba(2,6,23,0.2) inset;
        }

        /* subtle pulse for alerts */
        .alert{
            animation: alertPulse 2.6s ease 1;
        }
        @keyframes alertPulse{
            0%{ transform: scale(0.98); opacity: 0.95 }
            50%{ transform: scale(1.02); opacity: 1 }
            100%{ transform: scale(1); opacity: 1 }
        }

        /* Advanced animated blobs and UI polish */
        .floating-bg::before,
        .floating-bg::after {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            left: -8%;
            top: -10%;
            background: radial-gradient(circle at 30% 30%, rgba(14,165,164,0.18), transparent 35%), radial-gradient(circle at 70% 70%, rgba(125,211,252,0.12), transparent 40%);
            filter: blur(90px);
            transform: translate3d(0,0,0);
            animation: blobFloatA 16s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        .floating-bg::after{ left: auto; right: -6%; top: 18%; width: 520px; height: 520px; animation-duration: 20s; filter: blur(70px); }

        @keyframes blobFloatA {
            0%{ transform: translate3d(-4%, -6%, 0) scale(1); }
            33%{ transform: translate3d(6%, -3%, 0) scale(1.06); }
            66%{ transform: translate3d(-6%, 5%, 0) scale(0.98); }
            100%{ transform: translate3d(-4%, -6%, 0) scale(1); }
        }

        /* Make circles respond smoothly to transforms (parallax) */
        .floating-bg .circle{ transition: transform 0.9s cubic-bezier(.2,.9,.3,1), opacity 1s; will-change: transform, opacity; }

        /* Depth layer inside the login box to emphasize 3D tilt */
        .login-box .inner-layer{ position: relative; z-index: 11; transform: translateZ(24px); }

        /* small glowing focus underline for inputs */
        .form-control{ background: rgba(255,255,255,0.98); border: 1px solid rgba(2,6,23,0.06); }
        .form-control:focus{ box-shadow: 0 10px 30px rgba(14,165,164,0.12); border-color: rgba(14,165,164,0.9); }

        /* button ripple & overflow handling */
        .btn-primary{ position: relative; overflow: hidden; }
        .ripple{ position:absolute; border-radius:50%; transform:scale(0); background: rgba(255,255,255,0.35); pointer-events:none; animation: ripple 600ms linear; }
        @keyframes ripple{ to{ transform: scale(4); opacity: 0; } }

        /* subtle diagonal shine sweep on login box */
        .login-box::after{ content: ""; position: absolute; inset: 0; pointer-events: none; border-radius: inherit; background: linear-gradient(120deg, rgba(255,255,255,0.02) 0%, rgba(255,255,255,0.05) 45%, rgba(255,255,255,0.02) 100%); transform: skewX(-18deg) translateX(-160%); mix-blend-mode: overlay; animation: sweep 6.5s linear infinite; }
        @keyframes sweep{ 0%{ transform: skewX(-18deg) translateX(-160%);} 100%{ transform: skewX(-18deg) translateX(160%);} }

        /* decrease circle opacity on small screens for readability */
        @media (max-width: 720px){ .floating-bg::before, .floating-bg::after{ display:none; } .floating-bg .circle{ opacity:0.6; } }
    </style>
</head>
<body>

    <div class="floating-bg">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="login-box">
        <h3 class="mb-3">User Login</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3 text-start">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            <div class="mb-3 text-start">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>