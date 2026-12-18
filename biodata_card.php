<?php include 'db.php';
if (!isset($_SESSION['user_id']) or !isset($_GET['id'])) header("Location: dashboard.php");
$pid = (int)$_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.*, u.email FROM profiles p JOIN users u ON p.user_id=u.user_id WHERE p.user_id=$pid"));
$img = (!empty($p['profile_pic']) and file_exists("uploads/" . $p['profile_pic']))
       ? "uploads/" . $p['profile_pic']
       : "https://ui-avatars.com/api/?name=" . urlencode($p['full_name']) . "&background=f8e4a0&color=7a1c24&size=400";

$profile_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/profile_view.php?id=" . $pid;
$qr_src = "https://api.qrserver.com/v1/create-qr-code/?size=95x95&data=" . urlencode($profile_url);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $p['full_name'] ?> — Marriage Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f3ece2; font-family: 'Plus Jakarta Sans', sans-serif; }
        .biodata-sheet {
            max-width: 720px; margin: 25px auto; background: #fffdf9;
            border: 6px double #c59b27; outline: 3px solid #7a1c24; outline-offset: -12px;
            padding: 40px; border-radius: 8px; box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }
        .serif { font-family: 'Cormorant Garamond', serif; color: #7a1c24; }
        .photo-frame { width: 150px; height: 180px; object-fit: cover; border: 3px solid #c59b27; border-radius: 10px; }
        @media print { .no-print { display: none; } body { background: #fff; } .biodata-sheet { box-shadow: none; margin: 0; } }
    </style>
</head>
<body>

<div class="text-center mt-3 no-print">
    <a href="dashboard.php" class="btn btn-outline-dark btn-sm rounded-pill px-3">← Back</a>
    <button onclick="window.print()" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold">🖨️ Print / Save Biodata PDF</button>
</div>

<div class="biodata-sheet">
    <div class="text-center border-bottom pb-3 mb-4" style="border-color:#e5c675 !important;">
        <div class="small fw-bold" style="color:#c59b27;">श्री गणेशाय नमः</div>
        <h1 class="serif fw-bold mb-0">MARRIAGE BIODATA</h1>
        <small class="text-muted">Verified Digital Biodata • VivahBandhan.com</small>
    </div>

    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="serif fw-bold mb-1"><?= $p['full_name'] ?></h2>
            <p class="text-muted mb-2"><?= $p['occupation'] ?> • <?= $p['city'] ?></p>
            <p class="small fst-italic bg-light p-2 rounded border">"<?= $p['bio'] ?>"</p>
        </div>
        <div class="col-md-4 text-center">
            <img src="<?= $img ?>" class="photo-frame" alt="Photo">
        </div>
    </div>

    <h5 class="serif fw-bold border-bottom pb-1 mb-3">Personal & Astrological Details</h5>
    <div class="row g-2 small mb-4">
        <div class="col-6"><b>Age / Height:</b> <?= $p['age'] ?> Years / <?= $p['height_cm'] ?> cm</div>
        <div class="col-6"><b>Marital Status:</b> <?= $p['marital_status'] ?></div>
        <div class="col-6"><b>Religion / Tongue:</b> <?= $p['religion'] ?> / <?= $p['mother_tongue'] ?></div>
        <div class="col-6"><b>Gotra / Rashi:</b> <?= $p['gotra'] ?> / <?= $p['rashi'] ?></div>
        <div class="col-6"><b>Manglik:</b> <?= $p['manglik'] ?></div>
        <div class="col-6"><b>Dietary Habit:</b> <?= $p['diet'] ?></div>
    </div>

    <h5 class="serif fw-bold border-bottom pb-1 mb-3">Education, Career & Family</h5>
    <div class="row g-2 small mb-4">
        <div class="col-6"><b>Qualification:</b> <?= $p['education'] ?></div>
        <div class="col-6"><b>Annual Income:</b> <?= $p['annual_income'] ?></div>
        <div class="col-6"><b>Family Type:</b> <?= $p['family_type'] ?></div>
        <div class="col-6"><b>Interests:</b> <?= $p['hobbies'] ?></div>
    </div>

    <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color:#e5c675 !important;">
        <div class="small text-muted">
            <div><b>Scan QR Code</b> to verify live profile & AI compatibility score</div>
            <div>Contact Email: <?= $p['email'] ?></div>
        </div>
        <img src="<?= $qr_src ?>" alt="Profile QR" style="border:2px solid #c59b27; border-radius:6px; padding:3px; background:#fff;">
    </div>
</div>
</body>
</html>