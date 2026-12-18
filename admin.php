<?php include 'db.php';
if (!isset($_SESSION['user_id']) or $_SESSION['role'] != 'Admin') header("Location: index.php");

if (isset($_GET['toggle_verify'])) {
    $vid = (int)$_GET['toggle_verify'];
    mysqli_query($conn, "UPDATE users SET is_verified = NOT is_verified WHERE user_id=$vid");
    header("Location: admin.php"); exit;
}

$total_users = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM profiles"))[0];
$total_matches = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM v_active_matches"))[0];
$total_views = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM profile_views"))[0];
$city_stats = mysqli_query($conn, "SELECT city, COUNT(*) AS cnt FROM profiles GROUP BY city");
$all_users = mysqli_query($conn, "SELECT u.user_id, u.email, u.is_verified, p.full_name, p.city, p.occupation FROM users u JOIN profiles p ON u.user_id=p.user_id");
$active_view = mysqli_query($conn, "SELECT * FROM v_active_matches");
$audit_logs = mysqli_query($conn, "SELECT a.*, p.full_name FROM profile_audit_logs a LEFT JOIN profiles p ON a.user_id=p.user_id ORDER BY a.changed_at DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin & Live DBMS Inspector — VivahBandhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fcf9f5; }
        .royal-nav { background: linear-gradient(90deg, #561016, #7a1c24); border-bottom: 3px solid #c59b27; }
        .panel { background: #fff; border: 1px solid #efe4d6; border-radius: 16px; box-shadow: 0 6px 20px rgba(122,28,36,0.05); }
    </style>
</head>
<body>

<nav class="navbar royal-nav px-4 py-3 text-white">
    <span class="fw-bold fs-4">🛡️ VivahBandhan — Admin & Live DBMS Inspector</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
</nav>

<div class="container my-4">
    <!-- SQL Aggregate Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="panel p-3"><small class="text-muted">Total Profiles (COUNT)</small><h2 class="fw-bold text-danger mb-0"><?= $total_users ?></h2></div></div>
        <div class="col-md-3"><div class="panel p-3"><small class="text-muted">Active Matches (SQL VIEW)</small><h2 class="fw-bold text-success mb-0"><?= $total_matches ?></h2></div></div>
        <div class="col-md-3"><div class="panel p-3"><small class="text-muted">Profile Visits (ANALYTICS)</small><h2 class="fw-bold text-primary mb-0"><?= $total_views ?></h2></div></div>
        <div class="col-md-3">
            <div class="panel p-3">
                <small class="text-muted d-block mb-1">City Breakdown (GROUP BY)</small>
                <?php while($c = mysqli_fetch_assoc($city_stats)) echo "<span class='badge bg-warning text-dark me-1 mb-1'>{$c['city']}: {$c['cnt']}</span>"; ?>
            </div>
        </div>
    </div>

    <!-- Member Verification Control -->
    <div class="panel p-4 mb-4">
        <h5 class="fw-bold mb-3" style="color:#7a1c24;">✔ Member ID Verification Control (UPDATE Query)</h5>
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Email</th><th>City</th><th>Profession</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php while($u = mysqli_fetch_assoc($all_users)): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td class="fw-semibold"><?= $u['full_name'] ?></td>
                    <td><?= $u['email'] ?></td>
                    <td><?= $u['city'] ?></td>
                    <td><?= $u['occupation'] ?></td>
                    <td><?= $u['is_verified'] ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-secondary">Unverified</span>' ?></td>
                    <td><a href="?toggle_verify=<?= $u['user_id'] ?>" class="btn btn-sm btn-outline-primary">Toggle Verify</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Live SQL Trigger Logs & SQL View Output -->
    <div class="row g-4">
        <div class="col-md-7">
            <div class="panel p-4 h-100">
                <h5 class="fw-bold mb-1" style="color:#7a1c24;">⚡ Live Trigger Audit Logs (`trg_profile_update_log`)</h5>
                <small class="text-muted d-block mb-3">Automatically populated by MySQL AFTER UPDATE Trigger whenever a user edits their profile</small>
                <table class="table table-sm table-striped small mb-0">
                    <thead><tr><th>Log ID</th><th>User</th><th>Trigger Action Note</th><th>Timestamp</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($audit_logs) > 0):
                        while($lg = mysqli_fetch_assoc($audit_logs)): ?>
                        <tr>
                            <td>#<?= $lg['log_id'] ?></td>
                            <td class="fw-semibold"><?= $lg['full_name'] ?? 'User #'.$lg['user_id'] ?></td>
                            <td><?= $lg['action_note'] ?></td>
                            <td class="text-muted"><?= $lg['changed_at'] ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" class="text-muted text-center">Edit any profile to see live trigger log entries here!</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-5">
            <div class="panel p-4 h-100">
                <h5 class="fw-bold mb-1" style="color:#7a1c24;">👁️ SQL View Output (`v_active_matches`)</h5>
                <small class="text-muted d-block mb-3">Virtual table joining `interests` & `profiles` for Accepted connections</small>
                <table class="table table-sm table-bordered small mb-0">
                    <thead class="table-light"><tr><th>Match ID</th><th>Sender</th><th>Receiver</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php while($vm = mysqli_fetch_assoc($active_view)): ?>
                        <tr>
                            <td>#<?= $vm['interest_id'] ?></td>
                            <td><?= $vm['sender_name'] ?></td>
                            <td><?= $vm['receiver_name'] ?></td>
                            <td><?= $vm['sent_date'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>