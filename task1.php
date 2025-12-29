<?php
include 'config.php';
$success = $error = '';

if ($_POST) {
    $name    = htmlspecialchars($_POST['name'] ?? '');
    $phone   = htmlspecialchars($_POST['phone'] ?? '');
    $email   = htmlspecialchars($_POST['email'] ?? '');
    $address = htmlspecialchars($_POST['address'] ?? '');
    $types   = $_POST['car_type'] ?? [];

    if ($name && $phone && $email && $address && !empty($types)) {
        $carTypes = implode(',', $types);
        
        $query = "INSERT INTO car_enquiries (name, phone, email, address, car_types) 
                  VALUES ('$name', '$phone', '$email', '$address', '$carTypes')";
        
        if (mysqli_query($con, $query)) {
            $success = 'Thank you! Your details saved.';
        } else {
            $error = 'Error saving data.';
        }
    } else {
        $error = 'Fill all fields and select car type.';
    }
}

    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Your Car Type</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-4">
    <header class="mb-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-4 text-danger">UnbundlCars</span>
            <span class="badge bg-secondary">Assessment</span>
        </div>
        <nav class="d-none d-md-flex gap-3">
            <a href="#" class="text-decoration-none text-muted">New Cars</a>
            <a href="#" class="text-decoration-none text-muted">Used Cars</a>
            <a href="#" class="text-decoration-none text-muted">Sell Car</a>
        </nav>
    </header>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="cardekho-hero">
                <div class="hero-content">
                    <span class="brand-tag">Find the right car</span>
                    <h1 class="h3 mb-2">Which body type suits you?</h1>
                    <p class="mb-3">Choose from Hatchback, Sedan and SUV and get personalised suggestions.</p>
                    <ul class="mb-0">
                        <li>Verified dealers and on-road prices.</li>
                        <li>Instant call back from our experts.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Share your details</h2>

                    <?php if ($success): ?>
                    <?php endif; ?>
                    <?php if ($error): ?>
                       
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Id</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Preferred car type</label>

                            <label class="car-type-box">
                                <input type="checkbox" name="car_type[]" value="Hatchback">
                                <div>
                                    <div class="fw-semibold">Hatchback</div>
                                    <small class="text-muted">Compact, city-friendly and efficient.</small>
                                </div>
                            </label>

                            <label class="car-type-box">
                                <input type="checkbox" name="car_type[]" value="Sedan">
                                <div>
                                    <div class="fw-semibold">Sedan</div>
                                    <small class="text-muted">Comfortable ride with extra boot space.</small>
                                </div>
                            </label>

                            <label class="car-type-box">
                                <input type="checkbox" name="car_type[]" value="SUV">
                                <div>
                                    <div class="fw-semibold">SUV</div>
                                    <small class="text-muted">High seating and strong road presence.</small>
                                </div>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            Submit preference
                        </button>
                    </form>
                </div>
            </div>
            <p class="text-muted small mt-2">
                By proceeding, you agree to be contacted by our partner dealers similar to large car portals in India.
            </p>
        </div>
    </div>
</div>
</body>
</html>