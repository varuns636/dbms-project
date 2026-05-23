<?php
require 'db.php';

$show_id = isset($_GET['show_id']) ? (int)$_GET['show_id'] : 0;

// Get showtime + movie details
$stmt = $pdo->prepare("
    SELECT s.*, m.title, m.genre, m.duration
    FROM showtimes s
    JOIN movies m ON s.movie_id = m.movie_id
    WHERE s.show_id = ?
");
$stmt->execute([$show_id]);
$show = $stmt->fetch();

if (!$show || $show['available_seats'] == 0) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = false;
$booking_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $num_seats = (int)($_POST['num_seats'] ?? 0);

    // Validation
    if (!$name || !$email || !$num_seats) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($num_seats < 1 || $num_seats > 10) {
        $error = 'You can book between 1 and 10 seats.';
    } elseif ($num_seats > $show['available_seats']) {
        $error = "Only {$show['available_seats']} seats are available.";
    } else {
        $total_price = $num_seats * $show['price'];

        // Insert booking + update available seats in a transaction
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO bookings (show_id, customer_name, customer_email, customer_phone, num_seats, total_price)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$show_id, $name, $email, $phone, $num_seats, $total_price]);
            $booking_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("
                UPDATE showtimes SET available_seats = available_seats - ? WHERE show_id = ?
            ");
            $stmt->execute([$num_seats, $show_id]);

            $pdo->commit();
            $success = true;

            // Refresh show data
            $stmt = $pdo->prepare("SELECT * FROM showtimes WHERE show_id = ?");
            $stmt->execute([$show_id]);
            $show = array_merge($show, $stmt->fetch());

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Booking failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking | CineBook</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a class="logo" href="index.php">CineBook</a>
    <div>
        <a href="index.php">Movies</a>
        <a href="my_bookings.php">My Bookings</a>
    </div>
</nav>

<div class="container">

    <?php if ($success): ?>
        <div class="alert alert-success">
            Booking confirmed! Your Booking ID is <strong>#<?= $booking_id ?></strong>.
        </div>
        <div class="summary-box">
            <h2><?= htmlspecialchars($show['title']) ?></h2>
            <p>Date: <?= date('D, d M Y', strtotime($show['show_date'])) ?></p>
            <p>Time: <?= date('h:i A', strtotime($show['show_time'])) ?></p>
            <p>Hall: <?= htmlspecialchars($show['hall']) ?></p>
            <p>Seats Booked: <?= htmlspecialchars($_POST['num_seats']) ?></p>
            <p class="total">Total Paid: &#8377;<?= number_format($_POST['num_seats'] * $show['price'], 2) ?></p>
        </div>
        <a href="my_bookings.php" class="btn btn-secondary">View My Bookings</a>
        &nbsp;
        <a href="index.php" class="btn btn-primary">Book Another</a>

    <?php else: ?>
        <h1>Confirm Booking</h1>

        <div class="summary-box">
            <h2><?= htmlspecialchars($show['title']) ?></h2>
            <p>Date: <?= date('D, d M Y', strtotime($show['show_date'])) ?></p>
            <p>Time: <?= date('h:i A', strtotime($show['show_time'])) ?></p>
            <p>Hall: <?= htmlspecialchars($show['hall']) ?></p>
            <p>Price per seat: &#8377;<?= number_format($show['price'], 2) ?></p>
            <p>Available seats: <?= $show['available_seats'] ?></p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label>Number of Seats *</label>
                    <select name="num_seats" required>
                        <?php for ($i = 1; $i <= min(10, $show['available_seats']); $i++): ?>
                            <option value="<?= $i ?>" <?= (($_POST['num_seats'] ?? 1) == $i) ? 'selected' : '' ?>>
                                <?= $i ?> seat<?= $i > 1 ? 's' : '' ?> — &#8377;<?= number_format($i * $show['price'], 2) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Confirm & Pay</button>
            </form>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
