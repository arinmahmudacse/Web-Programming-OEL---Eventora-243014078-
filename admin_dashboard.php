<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

// Count total events
$eventCount = $conn->query(
    "SELECT COUNT(*) FROM events"
)->fetchColumn();

// Count total registrations
$registrationCount = $conn->query(
    "SELECT COUNT(*) FROM registrations"
)->fetchColumn();

// Get all events
$events = $conn->query(
    "SELECT * FROM events ORDER BY event_date ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// Get all registrations
$sql = "SELECT registrations.*, events.title AS event_title
        FROM registrations
        INNER JOIN events ON registrations.event_id = events.id
        ORDER BY registrations.registered_at DESC";

$registrations = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Eventora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Eventora Admin</div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="add_event.php">Add Event</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
</header>

<section class="dashboard-section">

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>

    <div class="admin-stats">

        <div class="stat-card">
            <h3>Total Events</h3>
            <p><?php echo $eventCount; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Registrations</h3>
            <p><?php echo $registrationCount; ?></p>
        </div>

    </div>

    <div class="dashboard-section">

        <h2>Manage Events</h2>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Venue</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($events as $event): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($event['title']); ?></td>

                            <td>
                                <?php echo date('d M Y, h:i A', strtotime($event['event_date'])); ?>
                            </td>

                            <td><?php echo htmlspecialchars($event['venue']); ?></td>

                            <td>
                                <form
                                    action="delete_event.php"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this event?');"
                                >
                                    <input
                                        type="hidden"
                                        name="event_id"
                                        value="<?php echo $event['id']; ?>"
                                    >

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($events) === 0): ?>
                        <tr>
                            <td colspan="4">No events available.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <div class="dashboard-section">

        <h2>Event Registrations</h2>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Event</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($registrations as $registration): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($registration['student_name']); ?></td>

                            <td><?php echo htmlspecialchars($registration['student_email']); ?></td>

                            <td><?php echo htmlspecialchars($registration['student_phone']); ?></td>

                            <td><?php echo htmlspecialchars($registration['event_title']); ?></td>

                            <td>
                                <?php echo date('d M Y, h:i A', strtotime($registration['registered_at'])); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($registrations) === 0): ?>
                        <tr>
                            <td colspan="5">No registrations yet.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</section>

</body>
</html>
