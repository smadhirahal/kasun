<?php
session_start();

// SECURITY CHECK: If the user is NOT logged in, redirect them to login page immediately
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

// Your updated Zoom Meeting Details from your link
$meetingId = "82845127166";
$meetingPassword = "rTGcTAHUgGdML5YvSYfWXUElCbW6dT.1"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Zoom Meeting</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #121212; color: #fff; margin: 0; padding: 20px; text-align: center; }
        .nav { text-align: right; margin-bottom: 20px; }
        .logout-btn { color: #ff3333; text-decoration: none; font-weight: bold; }
        .container { width: 90%; height: 80vh; margin: 0 auto; background: #1e1e1e; border-radius: 8px; overflow: hidden; }
        iframe { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>

    <div class="nav">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span> | 
        <a href="index.php" class="logout-btn">Logout</a>
    </div>

    <h1>Live Protected Class / Meeting</h1>

    <div class="container">
        <!-- This opens the Zoom meeting inside your web page securely -->
        <iframe src="https://zoom.us/wc/join/<?php echo $meetingId; ?>?pwd=<?php echo $meetingPassword; ?>" allow="microphone; camera"></iframe>
    </div>

</body>
</html>