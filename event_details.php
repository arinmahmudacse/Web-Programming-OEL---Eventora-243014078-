
<?php
include 'db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid event ID.");
}

$event_id = (int) $_GET['id'];

$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$event_id]);

$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event not found.");
}

$eventEnded = strtotime($event['event_date']) < time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> | Eventora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Eventora</div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="index.php#events">Events</a>
        </div>
    </nav>
</header>

<section class="event-details-section">

    <div class="event-details">

        <?php if (!empty($event['image'])): ?>
            <img
                src="<?php echo htmlspecialchars($event['image']); ?>"
                alt="<?php echo htmlspecialchars($event['title']); ?>"
                class="event-details-image"
            >
        <?php endif; ?>

        <h1><?php echo htmlspecialchars($event['title']); ?></h1>

        <p>
            <strong>Date:</strong>
            <?php echo date('d M Y, h:i A', strtotime($event['event_date'])); ?>
        </p>

        <p>
            <strong>Venue:</strong>
            <?php echo htmlspecialchars($event['venue']); ?>
        </p>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($event['category'] ?? 'General'); ?>
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars($event['description'] ?? '')); ?>
        </p>

    </div>

    <div class="registration-form">

        <h2>Register for This Event</h2>

        <?php if ($eventEnded): ?>

            <p>Registration is closed because this event has ended.</p>

        <?php else: ?>

            <form action="register_event.php" method="POST">

                <input
                    type="hidden"
                    name="event_id"
                    value="<?php echo $event['id']; ?>"
                >

                <label for="student_name">Full Name</label>
                <input
                    type="text"
                    id="student_name"
                    name="student_name"
                    required
                >

                <label for="student_email">Email Address</label>
                <input
                    type="email"
                    id="student_email"
                    name="student_email"
                    required
                >

                <label for="student_phone">Phone Number</label>
                <input
                    type="tel"
                    id="student_phone"
                    name="student_phone"
                    required
                >

                <button type="submit" class="btn">
                    Register Now
                </button>

            </form>

        <?php endif; ?>

    </div>

</section>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Eventora. All Rights Reserved.</p>
</footer>

</body>
</html>
