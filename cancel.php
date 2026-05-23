<?php
require 'db.php';

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$email      = trim($_GET['email'] ?? '');

// Verify booking belongs to this email and is confirmed
$stmt = $pdo->prepare("
    SELECT b.*, s.show_date, s.show_time, m.title
    FROM bookings b
    JOIN showtimes s ON b.show_id = s.show_id
    JOIN movies m ON s.movie_id = m.movie_id
    WHERE b.booking_id = ? AND b.customer_email = ? AND b.status = 'confirmed'
");
$stmt->execute([$booking_id, $email]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: my_bookings.php");
    exit;
}

// Do the cancellation
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?");
    $stmt->execute([$booking_id]);

    $stmt = $pdo->prepare("UPDATE showtimes SET available_seats = available_seats + ? WHERE show_id = ?");
    $stmt->execute([$booking['num_seats'], $booking['show_id']]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}

header("Location: my_bookings.php?email=" . urlencode($email));
exit;
?>
