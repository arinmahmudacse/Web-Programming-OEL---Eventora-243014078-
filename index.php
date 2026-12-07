
<?php
include 'db_connect.php';

$sql = "SELECT * FROM events
        WHERE event_date >= NOW()
        ORDER BY event_date ASC";

$stmt = $conn->query($sql);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventora | Campus Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Eventora</div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#events">Events</a>
        </div>
    </nav>
</header>

<section class="hero">
    <h1>Discover Your Next Experience.</h1>
    <p>Explore exciting campus events and be part of something amazing.</p>
    <a href="#events" class="btn">Explore Events</a>
</section>

<section class="events-section" id="events">

    <h2>Upcoming Events</h2>

    <?php if (count($events) > 0): ?>

        <div class="event-container">

            <?php foreach ($events as $event): ?>

                <div class="event-card">

                    <?php if (!empty($event['image'])): ?>
                        <img
                            src="<?php echo htmlspecialchars($event['image']); ?>"
                            alt="<?php echo htmlspecialchars($event['title']); ?>"
                            class="event-image"
                        >
                    <?php endif; ?>

                    <div class="event-card-content">

                        <h3>
                            <?php echo htmlspecialchars($event['title']); ?>
                        </h3>

                        <p>
                            <strong>Date:</strong>
                            <?php echo date('d M Y, h:i A', strtotime($event['event_date'])); ?>
                        </p>

                        <p>
                            <strong>Venue:</strong>
                            <?php echo htmlspecialchars($event['venue']); ?>
                        </p>

                        <a
                            href="event_details.php?id=<?php echo $event['id']; ?>"
                            class="btn"
                        >
                            View Details & Register
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="no-events">No upcoming events available right now.</p>

    <?php endif; ?>

</section>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Eventora. All Rights Reserved.</p>
</footer>

</body>
</html>
