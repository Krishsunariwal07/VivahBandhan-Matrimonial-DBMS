<?php include 'db.php';
if (!isset($_SESSION['user_id']) or !isset($_GET['id'])) header("Location: dashboard.php");
$uid = $_SESSION['user_id'];
$pid = (int)$_GET['id'];

// Record Profile View in Database (Visitor Analytics)
if ($uid != $pid) {
    mysqli_query($conn, "INSERT INTO profile_views (viewer_id, viewed_user_id) VALUES ($uid, $pid)");
}

$me = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profiles WHERE user_id=$uid"));
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.*, u.email, u.is_verified FROM profiles p JOIN users u ON p.user_id=u.user_id WHERE p.user_id=$pid"));

// Check Photo Unlock
$acc_q = mysqli_query($conn, "SELECT * FROM interests WHERE status='Accepted' AND ((sender_id=$uid AND receiver_id=$pid) OR (sender_id=$pid AND receiver_id=$uid))");
$is_unlocked = (mysqli_num_rows($acc_q) > 0) or ($p['photo_locked'] == 0);

// AI Compatibility Sub-Scores
$lifestyle = (strcasecmp($me['diet'], $p['diet']) == 0) ? 94 : 76;
$location = (strcasecmp($me['city'], $p['city']) == 0) ? 96 : 80;
$family = (strcasecmp($me['family_type'], $p['family_type']) == 0) ? 92 : 82;
$overall = round(($lifestyle + $location + $family) / 3);
$gunas = (strcasecmp($me['gotra'], $p['gotra']) != 0) ? 31 : 18;

$img = (!empty($p['profile_pic']) and file_exists("uploads/" . $p['profile_pic']))
       ? "uploads/" . $p['profile_pic']
       : "https://ui-avatars.com/api/?name=" . urlencode($p['full_name']) . "&background=f8e4a0&color=7a1c24&size=400";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $p['full_name'] ?> — Full Biodata & AI Match Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --maroon: #7a1c24; --maroon-dark: #561016; --gold: #c59b27; --ivory: #fcf9f5; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--ivory); color: #2c221e; }
        .serif { font-family: 'Cormorant Garamond', serif; }
        .royal-banner { background: linear-gradient(90deg, var(--maroon-dark), var(--maroon)); border-bottom: 3px solid var(--gold); color: #fff; padding: 16px 0; }
        .panel-box { background: #fff; border: 1px solid #efe4d6; border-radius: 18px; box-shadow: 0 8px 24px rgba(122,28,36,0.06); }
        .blur-photo { filter: blur(14px) brightness(0.85); }
        .btn-royal { background: linear-gradient(90deg, var(--maroon), #9b2226); color: #fff; border: 1px solid var(--gold); font-weight: 600; }
        .btn-royal:hover { background: var(--maroon-dark); color: #f8e4a0; }
    </style>
</head>
<body>

<div class="royal-banner mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="btn btn-sm btn-outline-light rounded-pill px-3">← Back to Matches</a>
        <span class="serif fw-bold fs-4">Vivah<span style="color:#f8e4a0;">Bandhan</span> Biodata</span>
        <a href="biodata_card.php?id=<?= $p['user_id'] ?>" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold">🖨️ Print Biodata</a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="panel-box p-3 text-center">
                <img src="<?= $img ?>" class="rounded-4 mb-3 w-100 <?= !$is_unlocked ? 'blur-photo' : '' ?>" style="height:290px; object-fit:cover; border:2px solid #efe4d6;">
                <h3 class="serif fw-bold mb-0"><?= $p['full_name'] ?>, <?= $p['age'] ?> <?php if($p['is_verified']) echo '<span class="text-primary fs-5">✔</span>'; ?></h3>
                <p class="text-muted small mb-3"><?= $p['occupation'] ?> • <?= $p['city'] ?></p>

                <div class="p-3 rounded-4 mb-2" style="background:var(--maroon); color:#f8e4a0; border:1px solid var(--gold);">
                    <div class="small text-uppercase opacity-75">Overall AI Compatibility</div>
                    <div class="display-6 fw-bold"><?= $overall ?>%</div>
                </div>
                <div class="p-2 rounded-3 mb-3 small fw-bold" style="background:#fdf6e7; border:1px solid #e5c675; color:#7a1c24;">
                    🕉️ Astro-Guna Milan: <?= $gunas ?> / 36 Gunas
                </div>

                <a href="dashboard.php?send=<?= $p['user_id'] ?>" class="btn btn-royal w-100 py-2 mb-2">❤️ Send Connection Request</a>
                <a href="biodata_card.php?id=<?= $p['user_id'] ?>" class="btn btn-outline-warning w-100 py-2 fw-bold text-dark">📄 Print / Save Biodata Card</a>
            </div>
        </div>

        <div class="col-md-8">
            <div class="panel-box p-4 mb-4">
                <h4 class="serif fw-bold mb-3" style="color:var(--maroon);">🤖 AI Compatibility & Kundli Analysis</h4>
                <div class="mb-1 small fw-semibold">🥗 Lifestyle & Diet Alignment (<?= $lifestyle ?>%)</div>
                <div class="progress mb-3" style="height:10px;"><div class="progress-bar bg-success" style="width:<?= $lifestyle ?>%"></div></div>

                <div class="mb-1 small fw-semibold">📍 City & Relocation Feasibility (<?= $location ?>%)</div>
                <div class="progress mb-3" style="height:10px;"><div class="progress-bar bg-info" style="width:<?= $location ?>%"></div></div>

                <div class="mb-1 small fw-semibold">🏡 Family Values & Background (<?= $family ?>%)</div>
                <div class="progress mb-3" style="height:10px;"><div class="progress-bar bg-warning" style="width:<?= $family ?>%"></div></div>

                <div class="p-3 rounded-3 small" style="background:#fcf7ef; border:1px dashed #d8be85;">
                    <b>AI Match Summary:</b> Both <?= $me['full_name'] ?> and <?= $p['full_name'] ?> have distinct Gotras (<?= $me['gotra'] ?> & <?= $p['gotra'] ?>) yielding <b><?= $gunas ?>/36 Gunas</b>, along with aligned dietary habits (<?= $p['diet'] ?>) and strong career profiles.
                </div>
            </div>

            <div class="panel-box p-4">
                <h4 class="serif fw-bold mb-3" style="color:var(--maroon);">📋 Complete Family & Personal Biodata</h4>
                <div class="row g-3 small">
                    <div class="col-md-6"><b>Marital Status:</b> <?= $p['marital_status'] ?></div>
                    <div class="col-md-6"><b>Height:</b> <?= $p['height_cm'] ?> cm</div>
                    <div class="col-md-6"><b>Religion:</b> <?= $p['religion'] ?></div>
                    <div class="col-md-6"><b>Mother Tongue:</b> <?= $p['mother_tongue'] ?></div>
                    <div class="col-md-6"><b>🔮 Manglik Status:</b> <?= $p['manglik'] ?></div>
                    <div class="col-md-6"><b>🕉️ Gotra & Rashi:</b> <?= $p['gotra'] ?> | <?= $p['rashi'] ?></div>
                    <div class="col-md-6"><b>Education:</b> <?= $p['education'] ?></div>
                    <div class="col-md-6"><b>Annual Income:</b> <?= $p['annual_income'] ?></div>
                    <div class="col-md-6"><b>Family Type:</b> <?= $p['family_type'] ?></div>
                    <div class="col-md-6"><b>Hobbies:</b> <?= $p['hobbies'] ?></div>
                    <div class="col-12"><b>About:</b> <?= $p['bio'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>