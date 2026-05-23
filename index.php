<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CineBook - Movie Ticket Booking</title>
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
    <h1>Now Showing</h1>

    <?php
    $stmt = $pdo->query("SELECT * FROM movies ORDER BY title");
    $movies = $stmt->fetchAll();
    ?>

    <?php if (empty($movies)): ?>
        <p class="no-results">No movies available right now.</p>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <div class="movie-card-body">
                        <h3><?= htmlspecialchars($movie['title']) ?></h3>
                        <span class="badge"><?= htmlspecialchars($movie['genre']) ?></span>
                        <p class="duration">Duration: <?= $movie['duration'] ?> min</p>
                        <p><?= htmlspecialchars(substr($movie['description'], 0, 80)) ?>...</p>
                        <a href="booking.php?movie_id=<?= $movie['movie_id'] ?>" class="btn btn-primary btn-full">
                            Book Tickets
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
