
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_dashboard.php");
    exit();
}

$event_id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

if (!$event_id) {
    header("Location: admin_dashboard.php");
    exit();
}

// Find the event image
$sql = "SELECT image FROM events WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$event_id]);

$event = $stmt->fetch(PDO::FETCH_ASSOC);

if ($event) {

    // Delete the event
    $sql = "DELETE FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$event_id]);

    // Delete the image file if it exists
    if (!empty($event['image'])) {

        $imagePath = $event['image'];

        if (
            strpos($imagePath, 'images/') === 0 &&
            is_file($imagePath)
        ) {
            unlink($imagePath);
        }
    }
}

header("Location: admin_dashboard.php");
exit();

?>
