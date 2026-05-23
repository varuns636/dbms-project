<?php
require 'db.php';

$email = trim($_POST['email'] ?? $_GET['email'] ?? '');
$bookings = [];

if ($email) {
    $stmt = $pdo->prepare("
        SELECT b.*, m.title AS movie_title, m.genre,
               s.show_date, s.show_time, s.hall, s.price
        FROM bookings b
        JOIN showtimes s ON b.show_id = s.show_id
        JOIN movies m ON s.movie_id = m.movie_id
        WHERE b.customer_email = ?
        ORDER BY b.booking_date DESC
    ");
    $stmt->execute([$email]);
    $bookings = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | CineBook</title>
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
    <h1>My Bookings</h1>

    <!-- Email search form -->
    <div class="form-card" style="margin-bottom:30px;">
        <form method="POST">
            <div class="form-group">
                <label>Enter your email to find your bookings</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="your@email.com" required>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <?php if ($email): ?>
        <?php if (empty($bookings)): ?>
            <p class="no-results">No bookings found for <strong><?= htmlspecialchars($email) ?></strong>.</p>
        <?php else: ?>
            <p style="color:#999;font-size:14px;margin-bottom:20px;">
                Found <?= count($bookings) ?> booking(s) for <?= htmlspecialchars($email) ?>
            </p>

            <?php foreach ($bookings as $b): ?>
                <div class="booking-card">
                    <div class="booking-info">
                        <h3><?= htmlspecialchars($b['movie_title']) ?></h3>
                        <p>Date: <?= date('D, d M Y', strtotime($b['show_date'])) ?> at <?= date('h:i A', strtotime($b['show_time'])) ?></p>
                        <p>Hall: <?= htmlspecialchars($b['hall']) ?> &nbsp;|&nbsp; Seats: <?= $b['num_seats'] ?></p>
                        <p>Booking ID: <strong>#<?= $b['booking_id'] ?></strong> &nbsp;|&nbsp; Booked on: <?= date('d M Y', strtotime($b['booking_date'])) ?></p>
                        <p>Total: <strong style="color:#e94560;">&#8377;<?= number_format($b['total_price'], 2) ?></strong></p>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
                        <span class="status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span>
                        <?php if ($b['status'] === 'confirmed'): ?>
                            <a href="cancel.php?booking_id=<?= $b['booking_id'] ?>&email=<?= urlencode($email) ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Cancel this booking?')">
                                Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>

</div>
</body>
</html>
