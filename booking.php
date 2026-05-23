<?php
require 'db.php';

$movie_id = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 0;

// Get movie details
$stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();

if (!$movie) {
    header("Location: index.php");
    exit;
}

// Get upcoming showtimes for this movie
$stmt = $pdo->prepare("
    SELECT * FROM showtimes
    WHERE movie_id = ? AND show_date >= CURDATE()
    ORDER BY show_date, show_time
");
$stmt->execute([$movie_id]);
$showtimes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book - <?= htmlspecialchars($movie['title']) ?> | CineBook</title>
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

    <div class="movie-detail">
        <h2><?= htmlspecialchars($movie['title']) ?></h2>
        <span class="badge"><?= htmlspecialchars($movie['genre']) ?></span>
        &nbsp; <span style="color:#666;font-size:13px;"><?= $movie['duration'] ?> min</span>
        <p style="margin-top:10px;"><?= htmlspecialchars($movie['description']) ?></p>
    </div>

    <h1>Select Showtime</h1>

    <?php if (empty($showtimes)): ?>
        <p class="no-results">No upcoming shows available for this movie.</p>
        <br>
        <a href="index.php" class="btn btn-secondary">Back to Movies</a>
    <?php else: ?>
        <table class="show-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Hall</th>
                    <th>Available Seats</th>
                    <th>Price</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($showtimes as $show): ?>
                    <tr>
                        <td><?= date('D, d M Y', strtotime($show['show_date'])) ?></td>
                        <td><?= date('h:i A', strtotime($show['show_time'])) ?></td>
                        <td><?= htmlspecialchars($show['hall']) ?></td>
                        <td>
                            <?php if ($show['available_seats'] == 0): ?>
                                <span style="color:#e94560;">Housefull</span>
                            <?php else: ?>
                                <?= $show['available_seats'] ?> / <?= $show['total_seats'] ?>
                            <?php endif; ?>
                        </td>
                        <td>&#8377;<?= number_format($show['price'], 2) ?></td>
                        <td>
                            <?php if ($show['available_seats'] > 0): ?>
                                <a href="confirm.php?show_id=<?= $show['show_id'] ?>" class="btn btn-primary">
                                    Select
                                </a>
                            <?php else: ?>
                                <span style="color:#555;font-size:13px;">Sold Out</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
</body>
</html>
