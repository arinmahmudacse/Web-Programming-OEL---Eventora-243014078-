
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

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $category = trim($_POST['category'] ?? '');

    $imagePath = null;

    if ($title === '' || $event_date === '' || $venue === '') {

        $message = "Please fill in all required fields.";

    } else {

        // Upload event image if one was selected
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                die("Image upload failed.");
            }

            if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                die("Image must be smaller than 5 MB.");
            }

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $fileType = mime_content_type($_FILES['image']['tmp_name']);

            if (!isset($allowedTypes[$fileType])) {
                die("Only JPG, PNG, and WebP images are allowed.");
            }

            $imageFolder = 'images/';

            if (!is_dir($imageFolder)) {
                mkdir($imageFolder, 0777, true);
            }

            $fileName = uniqid('event_', true) . '.' . $allowedTypes[$fileType];

            $destination = $imageFolder . $fileName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                die("Could not save the uploaded image.");
            }

            $imagePath = $destination;
        }

        $sql = "INSERT INTO events
                (title, description, event_date, venue, category, image)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $title,
            $description,
            $event_date,
            $venue,
            $category,
            $imagePath
        ]);

        header("Location: admin_dashboard.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event | Eventora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Eventora Admin</div>

        <div class="nav-links">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
</header>

<div class="form-container">

    <h1>Add New Event</h1>

    <?php if ($message !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="add_event.php" enctype="multipart/form-data">

        <label for="title">Event Name</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5"></textarea>

        <label for="event_date">Event Date and Time</label>
        <input type="datetime-local" id="event_date" name="event_date" required>

        <label for="venue">Venue</label>
        <input type="text" id="venue" name="venue" required>

        <label for="category">Category</label>
        <input type="text" id="category" name="category">

        <label for="image">Event Image</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="btn">Add Event</button>

    </form>

</div>

</body>
</html>
