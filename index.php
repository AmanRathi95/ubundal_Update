<?php
include 'config.php';

$bannerQuery = mysqli_query($con, "SELECT * FROM banners ORDER BY id DESC LIMIT 1");
$banner = mysqli_fetch_assoc($bannerQuery);


$mostQuery = mysqli_query($con, "SELECT * FROM most_searched_cars ORDER BY id DESC LIMIT 6");
$most = mysqli_fetch_all($mostQuery, MYSQLI_ASSOC);

$latestQuery = mysqli_query($con, "SELECT * FROM latest_cars ORDER BY id DESC LIMIT 6");
$latest = mysqli_fetch_all($latestQuery, MYSQLI_ASSOC);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UnbundlCars - Find your car</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="border-bottom">
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="#">UnbundlCars</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">New Cars</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Used Cars</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Sell Car</a></li>
                </ul>
                <a href="task1.php" class="btn btn-outline-danger btn-sm">Check car type</a>
            </div>
        </div>
    </nav>
</header>

<section class="hero">
    <div class="container hero-inner">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 text-white">
                <h1 class="h2 mb-3">
                    <?php htmlspecialchars($banner['title'] ?? 'Find the right car for you') ?>
                </h1>
                <p class="mb-4">
                    <?php htmlspecialchars($banner['subtitle'] ?? 'Explore new and used cars, compare prices and get the best offers from dealers across India.') ?>
                </p>
                <form class="row g-2">
                    <div class="col-12 col-md-4">
                        <input class="form-control" placeholder="Search by car / model">
                    </div>
                    <div class="col-6 col-md-3">
                        <select class="form-select">
                            <option>New Car</option>
                            <option>Used Car</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <select class="form-select">
                            <option>All Cities</option>
                            <option>Delhi NCR</option>
                            <option>Mumbai</option>
                            <option>Bengaluru</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button class="btn btn-danger w-100">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <?php if (!empty($banner['image'])): ?>
                    <img src="<?php htmlspecialchars($banner['image']) ?>"
                         class="img-fluid rounded-3 shadow" alt="Banner car">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section class="py-4">
    <div class="container">

        <h2 class="h5 mb-3">Most searched cars</h2>

        <div class="row g-3">

            <?php if (!empty($most)) : ?>
                <?php foreach ($most as $car) : ?>

                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card car-card h-100 shadow-sm border-0">

                            <?php if (!empty($car['image'])) : ?>
                                <img src="<?php echo htmlspecialchars($car['image']); ?>"
                                     class="card-img-top"
                                     alt="<?php echo htmlspecialchars($car['car_name']); ?>">
                            <?php endif; ?>

                            <div class="card-body p-2">
                                <h3 class="h6 mb-1">
                                    <?php echo htmlspecialchars($car['car_name']); ?>
                                </h3>

                                <p class="text-danger small mb-0">
                                    <?php
                                        if (!empty($car['price'])) {
                                            echo htmlspecialchars($car['price']);
                                        } else {
                                            echo "Price on request";
                                        }
                                    ?>
                                </p>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else : ?>

                <p class="text-muted">Add cars from admin to see them here.</p>

            <?php endif; ?>

        </div>
    </div>
</section>


<section class="py-4 bg-light">
    <div class="container">
        <h2 class="h5 mb-3">Latest cars</h2>
        <div class="row g-3">
            <?php foreach ($latest as $car): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card car-card h-100 border-0 shadow-sm">
                        <?php if ($car['image']): ?>
                            <img src="<?= htmlspecialchars($car['image']) ?>"
                                 class="card-img-top" alt="<?= htmlspecialchars($car['car_name']) ?>">
                        <?php endif; ?>
                        <div class="card-body p-2">
                            <h3 class="h6 mb-1"><?= htmlspecialchars($car['car_name']) ?></h3>
                            <p class="text-danger small mb-0">
                                <?= htmlspecialchars($car['price'] ?: 'Launching soon') ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$latest): ?>
                <p class="text-muted">Add latest cars from admin panel.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="border-top py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between small text-muted">
        <div>© <?= date('Y') ?> UnbundlCars. Inspired by leading Indian car portals.</div>
        <div>
            <a href="#" class="text-muted text-decoration-none me-3">About</a>
            <a href="#" class="text-muted text-decoration-none me-3">Contact</a>
            <a href="#" class="text-muted text-decoration-none">Terms</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>