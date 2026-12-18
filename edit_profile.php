<?php include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: index.php");
$uid = $_SESSION['user_id'];

if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $occ = mysqli_real_escape_string($conn, $_POST['occupation']);
    $income = mysqli_real_escape_string($conn, $_POST['annual_income']);
    $manglik = $_POST['manglik'];
    $gotra = mysqli_real_escape_string($conn, $_POST['gotra']);
    $rashi = mysqli_real_escape_string($conn, $_POST['rashi']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $locked = isset($_POST['photo_locked']) ? 1 : 0;

    $pic_sql = "";
    if (!empty($_FILES['photo']['name'])) {
        $pic_name = time() . "_" . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $pic_name);
        $pic_sql = ", profile_pic='$pic_name'";
    }

    mysqli_query($conn, "UPDATE profiles SET full_name='$name', city='$city', occupation='$occ', annual_income='$income', manglik='$manglik', gotra='$gotra', rashi='$rashi', bio='$bio', photo_locked=$locked $pic_sql WHERE user_id=$uid");

    // Partner Preferences Save / Update
    $min_age = (int)$_POST['min_age'];
    $max_age = (int)$_POST['max_age'];
    $p_rel = mysqli_real_escape_string($conn, $_POST['pref_religion']);
    $p_city = mysqli_real_escape_string($conn, $_POST['pref_city']);

    mysqli_query($conn, "REPLACE INTO preferences (user_id, min_age, max_age, pref_religion, pref_city) VALUES ($uid, $min_age, $max_age, '$p_rel', '$p_city')");
    echo "<script>alert('Profile & Preferences Updated! (Trigger Logged)'); window.location='dashboard.php';</script>";
}

$me = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profiles WHERE user_id=$uid"));
$pref = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM preferences WHERE user_id=$uid"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Biodata & Preferences — SoulMatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
    <a href="dashboard.php" class="btn btn-outline-dark btn-sm rounded-pill mb-3">← Back to Dashboard</a>
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold text-danger mb-3">✏️ Edit My Biodata, Kundli & Partner Preferences</h4>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-4"><label class="small fw-bold">Full Name</label><input type="text" name="full_name" value="<?= $me['full_name'] ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="small fw-bold">City</label><input type="text" name="city" value="<?= $me['city'] ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="small fw-bold">Profession</label><input type="text" name="occupation" value="<?= $me['occupation'] ?>" class="form-control" required></div>

            <div class="col-md-3"><label class="small fw-bold">Annual Income</label><input type="text" name="annual_income" value="<?= $me['annual_income'] ?>" class="form-control"></div>
            <div class="col-md-3">
                <label class="small fw-bold">Manglik Status</label>
                <select name="manglik" class="form-select">
                    <option <?= $me['manglik']=='No'?'selected':'' ?>>No</option>
                    <option <?= $me['manglik']=='Yes'?'selected':'' ?>>Yes</option>
                    <option <?= $me['manglik']=='Partial'?'selected':'' ?>>Partial</option>
                </select>
            </div>
            <div class="col-md-3"><label class="small fw-bold">Gotra</label><input type="text" name="gotra" value="<?= $me['gotra'] ?>" class="form-control"></div>
            <div class="col-md-3"><label class="small fw-bold">Rashi (Zodiac)</label><input type="text" name="rashi" value="<?= $me['rashi'] ?>" class="form-control"></div>

            <div class="col-md-6"><label class="small fw-bold">Update Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check form-switch bg-white p-2 px-3 rounded border w-100">
                    <input class="form-check-input ms-0 me-2" type="checkbox" name="photo_locked" <?= $me['photo_locked']?'checked':'' ?>>
                    <label class="form-check-label small fw-bold">🔒 Protect My Photo (Accepted Matches Only)</label>
                </div>
            </div>
            <div class="col-12"><label class="small fw-bold">Bio</label><textarea name="bio" class="form-control" rows="2"><?= $me['bio'] ?></textarea></div>

            <hr class="my-2">
            <h6 class="fw-bold text-primary mb-0">🎯 My Partner Preferences (Stored in `preferences` Table)</h6>
            <div class="col-md-3"><label class="small">Min Age</label><input type="number" name="min_age" value="<?= $pref['min_age'] ?? 21 ?>" class="form-control"></div>
            <div class="col-md-3"><label class="small">Max Age</label><input type="number" name="max_age" value="<?= $pref['max_age'] ?? 32 ?>" class="form-control"></div>
            <div class="col-md-3"><label class="small">Preferred Religion</label><input type="text" name="pref_religion" value="<?= $pref['pref_religion'] ?? 'Hindu' ?>" class="form-control"></div>
            <div class="col-md-3"><label class="small">Preferred City</label><input type="text" name="pref_city" value="<?= $pref['pref_city'] ?? 'Indore' ?>" class="form-control"></div>

            <div class="col-12"><button name="update_profile" class="btn btn-danger w-100 py-2 fw-bold">Save Changes (Execute UPDATE + Trigger)</button></div>
        </form>
    </div>
</div>
</body>
</html>