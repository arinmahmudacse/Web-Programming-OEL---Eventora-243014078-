<?php

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$event_id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

$name = trim($_POST['student_name'] ?? '');
$email = trim($_POST['student_email'] ?? '');
$phone = trim($_POST['student_phone'] ?? '');

if (!$event_id || $name === '' || $email === '' || $phone === '') {
    die("Please complete all registration fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

// Check whether the event exists and has not ended
$sql = "SELECT id FROM events
        WHERE id = ? AND event_date >= NOW()";

$stmt = $conn->prepare($sql);
$stmt->execute([$event_id]);

if (!$stmt->fetch()) {
    die("This event is unavailable or registration has closed.");
}

try {

    $sql = "INSERT INTO registrations
            (event_id, student_name, student_email, student_phone)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$event_id, $name, $email, $phone]);

} catch (PDOException $e) {

    if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
        die("You have already registered for this event using this email address.");
    }

    die("Registration failed. Please try again.");

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | Eventora</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #F5F3FF;
            color: #312E81;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .message-box {
            width: 100%;
            max-width: 480px;
            background-color: white;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(49, 46, 129, 0.1);
            text-align: center;
        }

        .message-box h2 {
            font-size: 26px;
            margin-bottom: 15px;
        }

        .message-box p {
            color: #4B5563;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background-color: #A78BFA;
            color: #312E81;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #DDD6FE;
        }
    </style>
</head>
<body>

    <div class="message-box">
        <h2>Registration Successful!</h2>
        <p>You have successfully registered for the event.</p>
        <a href="index.php" class="btn">Back to Home</a>
    </div>

</body>
</html>