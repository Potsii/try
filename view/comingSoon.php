<?php require dirname(__FILE__) . '/components/header.php'; ?>
<?php require_once '../controller/class/classes.php';
$card = new PopulateCard();
$upcoming = $card->getUpcomingMovies();
?>

<style>
    .cs-grid { padding: 24px; }
    .cs-card { border: none; background: #0f0f0f; color: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,.2); }
    .cs-card img { width: 100%; height: 220px; object-fit: cover; }
    .cs-card .cs-body { padding: 12px 14px; }
    .cs-title { font-weight: 700; font-size: 15px; margin: 0 0 6px; }
    .cs-muted { color: #cfcfcf; font-size: 12px; margin: 0; }
    .cs-wrap { row-gap: 16px; }
    @media (min-width: 1200px) { .cs-card img { height: 180px; } }
    .bg-clean { background: #10141a; }
</style>

<main class="container-fluid p-0">
    <div class="bg-clean">
        <div class="container cs-grid">
            <div class="row mb-2">
                <div class="col-12">
                    <h4 class="text-white">Coming Soon</h4>
                    <small class="text-white-50">Movies that will be available soon.</small>
                </div>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 cs-wrap">
                    <?php if (!empty($upcoming)): ?>
                        <?php foreach ($upcoming as $movie): ?>
                            <div class="col">
                                <div class="cs-card h-100">
                                    <img src="../view/img/movieImg/<?php echo htmlspecialchars($movie['movieImg']); ?>" alt="<?php echo htmlspecialchars($movie['movieName']); ?>">
                                    <div class="cs-body">
                                        <div class="cs-title"><?php echo htmlspecialchars($movie['movieName']); ?></div>
                                        <?php if (!empty($movie['releaseDate'])): ?>
                                            <p class="cs-muted">Releases <?php echo date('M j, Y', strtotime($movie['releaseDate'])); ?></p>
                                        <?php elseif (!empty($movie['nextShowDate'])): ?>
                                            <p class="cs-muted">First show <?php echo date('M j, Y', strtotime($movie['nextShowDate'])); ?></p>
                                        <?php endif; ?>
                                        <p class="cs-muted mb-0"><?php echo htmlspecialchars($movie['cinemaName']); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-white-50 py-4">No upcoming movies found. Please add a future release date or showtime.</div>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</main>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
