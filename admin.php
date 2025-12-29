<?php
include 'config.php';

$section = $_GET['section'] ?? 'banner';
$allowed = ['banner', 'most', 'latest'];
if (!in_array($section, $allowed)) {
    $section = 'banner';
}

$tableMap = [
    'banner' => 'banners',
    'most'   => 'most_searched_cars',
    'latest' => 'latest_cars',
];
$table = $tableMap[$section];

// ADD NEW ITEM
if ($_POST) {
    $title    = mysqli_real_escape_string($con, ($_POST['title'] ?? ''));
    $subtitle = mysqli_real_escape_string($con, ($_POST['subtitle'] ?? ''));
    $price    = mysqli_real_escape_string($con, ($_POST['price'] ?? ''));
    $image    = mysqli_real_escape_string($con, ($_POST['image'] ?? ''));

    if ($section === 'banner') {
        $query = "INSERT INTO banners (title, subtitle, image) VALUES ('$title', '$subtitle', '$image')";
    } elseif ($section === 'most') {
        $query = "INSERT INTO most_searched_cars (car_name, price, image) VALUES ('$title', '$price', '$image')";
    } else {
        $query = "INSERT INTO latest_cars (car_name, price, image) VALUES ('$title', '$price', '$image')";
    }
    
    mysqli_query($con, $query);
    header('Location: admin.php?section='.$section);
    exit;
}


if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM {$table} WHERE id = $id");
    header('Location: admin.php?section='.$section);
    exit;
}

$result = mysqli_query($con, "SELECT * FROM {$table} ORDER BY id DESC");
$items = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Homepage Content</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h4 mb-3">Admin – Manage Homepage Sections</h1>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $section==='banner'?'active':'' ?>" href="?section=banner">Banner</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $section==='most'?'active':'' ?>" href="?section=most">Most Searched</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $section==='latest'?'active':'' ?>" href="?section=latest">Latest Cars</a>
        </li>
    </ul>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h6 mb-3">Add new item</h2>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $section==='banner' ? 'Title' : 'Car name' ?>
                        </label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <?php if ($section === 'banner'): ?>
                        <div class="col-md-4">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control">
                        </div>
                    <?php else: ?>
                        <div class="col-md-4">
                            <label class="form-label">Price label</label>
                            <input type="text" name="price" class="form-control" placeholder="₹ 8.50 Lakh">
                        </div>
                    <?php endif; ?>
                    <div class="col-md-4">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control" placeholder="https://...">
                    </div>
                </div>
                <button class="btn btn-primary mt-3">Save</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h6 mb-3">Existing items</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title / Car</th>
                        <?php if ($section !== 'banner'): ?>
                            <th>Price</th>
                        <?php else: ?>
                            <th>Subtitle</th>
                        <?php endif; ?>
                        <th>Image</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title'] ?? $row['car_name']) ?></td>
                            <?php if ($section !== 'banner'): ?>
                                <td><?= htmlspecialchars($row['price']) ?></td>
                            <?php else: ?>
                                <td><?= htmlspecialchars($row['subtitle']) ?></td>
                            <?php endif; ?>
                            <td style="max-width:200px; word-break:break-all;">
                                <?= htmlspecialchars($row['image']) ?>
                            </td>
                            <td>
                                <a href="?section=<?= $section ?>&delete=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete item?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$items): ?>
                        <tr><td colspan="5" class="text-muted">No items yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>