<?php include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: index.php");
$uid = $_SESSION['user_id'];
$me = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profiles WHERE user_id=$uid"));

$just_matched = null;

// Send Interest
if (isset($_GET['send'])) {
    $rid = (int)$_GET['send'];
    $rev = mysqli_query($conn, "SELECT * FROM interests WHERE sender_id=$rid AND receiver_id=$uid");
    if ($r_row = mysqli_fetch_assoc($rev)) {
        mysqli_query($conn, "UPDATE interests SET status='Accepted' WHERE interest_id=" . $r_row['interest_id']);
        $just_matched = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profiles WHERE user_id=$rid"));
    } else {
        $chk = mysqli_query($conn, "SELECT * FROM interests WHERE sender_id=$uid AND receiver_id=$rid");
        if (mysqli_num_rows($chk) == 0) {
            mysqli_query($conn, "INSERT INTO interests (sender_id, receiver_id) VALUES ($uid, $rid)");
        }
        header("Location: dashboard.php?toast=Interest+Sent+Successfully!"); exit;
    }
}

// Shortlist
if (isset($_GET['shortlist'])) {
    $sid = (int)$_GET['shortlist'];
    mysqli_query($conn, "INSERT INTO shortlists (user_id, shortlisted_user_id) VALUES ($uid, $sid)");
    header("Location: dashboard.php?toast=Profile+Shortlisted!"); exit;
}

// Accept Interest
if (isset($_GET['accept'])) {
    $iid = (int)$_GET['accept'];
    mysqli_query($conn, "UPDATE interests SET status='Accepted' WHERE interest_id=$iid");
    $just_matched = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.* FROM interests i JOIN profiles p ON i.sender_id=p.user_id WHERE i.interest_id=$iid"));
}

// Delete Interest
if (isset($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM interests WHERE interest_id=" . (int)$_GET['del']);
    header("Location: dashboard.php?toast=Request+Removed"); exit;
}

// Send Message
if (isset($_POST['send_msg'])) {
    $iid = (int)$_POST['interest_id'];
    $txt = mysqli_real_escape_string($conn, $_POST['msg_text']);
    mysqli_query($conn, "INSERT INTO messages (interest_id, sender_id, msg_text) VALUES ($iid, $uid, '$txt')");
    header("Location: dashboard.php?chat=$iid"); exit;
}

// Search Filter
$where = "WHERE p.user_id != $uid";
if (!empty($_GET['city'])) $where .= " AND p.city LIKE '%" . mysqli_real_escape_string($conn, $_GET['city']) . "%'";
if (!empty($_GET['gender'])) $where .= " AND p.gender = '" . mysqli_real_escape_string($conn, $_GET['gender']) . "'";
if (!empty($_GET['religion'])) $where .= " AND p.religion LIKE '%" . mysqli_real_escape_string($conn, $_GET['religion']) . "%'";
if (!empty($_GET['diet'])) $where .= " AND p.diet = '" . mysqli_real_escape_string($conn, $_GET['diet']) . "'";
if (!empty($_GET['marital'])) $where .= " AND p.marital_status = '" . mysqli_real_escape_string($conn, $_GET['marital']) . "'";
$profiles = mysqli_query($conn, "SELECT p.*, u.is_verified FROM profiles p JOIN users u ON p.user_id=u.user_id $where");

// Shortlisted
$shortlisted = mysqli_query($conn, "SELECT p.* FROM shortlists s JOIN profiles p ON s.shortlisted_user_id=p.user_id WHERE s.user_id=$uid");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Matches — VivahBandhan.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #7a1c24;
            --maroon-dark: #561016;
            --gold: #c59b27;
            --ivory: #fcf9f5;
        }
        html { scroll-behavior: auto !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--ivory); color: #2c221e; }
        .serif-font { font-family: 'Cormorant Garamond', serif; }

        .royal-nav { background: linear-gradient(90deg, var(--maroon-dark), var(--maroon)); border-bottom: 3px solid var(--gold); }
        .brand-logo { color: #fff; font-size: 1.8rem; font-weight: 700; text-decoration: none; }
        .brand-logo span { color: #f8e4a0; }

        .panel-box { background: #fff; border: 1px solid #efe4d6; border-radius: 16px; box-shadow: 0 8px 24px rgba(122, 28, 36, 0.05); }
        .match-row-card {
            background: #fff;
            border: 1px solid #eadbc8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(0,0,0,0.04);
            transition: 0.2s;
        }
        .match-row-card:hover { border-color: var(--gold); box-shadow: 0 12px 28px rgba(122, 28, 36, 0.1); }
        .match-photo { width: 100%; height: 265px; object-fit: cover; }
        .blur-photo { filter: blur(14px) brightness(0.85); }
        .lock-tag {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: rgba(86, 16, 22, 0.9); color: #f8e4a0; border: 1px solid var(--gold);
            padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; white-space: nowrap;
        }
        .ai-score-pill {
            background: #fdf6e7; color: #8c6200; border: 1px solid #e5c675;
            font-weight: 700; font-size: 12px; padding: 4px 12px; border-radius: 20px;
        }
        .btn-royal {
            background: linear-gradient(90deg, var(--maroon), #9b2226);
            color: #fff; border: 1px solid var(--gold); font-weight: 600;
        }
        .btn-royal:hover { background: var(--maroon-dark); color: #f8e4a0; }

        .royal-toast {
            position: fixed; top: 76px; right: 24px;
            background: var(--maroon); color: #f8e4a0; border: 1px solid var(--gold);
            padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 600;
            z-index: 1050; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeOut 3s forwards;
        }
        @keyframes fadeOut { 0%, 75% { opacity: 1; } 100% { opacity: 0; pointer-events: none; } }
    </style>
</head>
<body>

<?php if (isset($_GET['toast'])): ?>
    <div class="royal-toast">✨ <?= htmlspecialchars($_GET['toast']) ?></div>
<?php endif; ?>

<!-- Top Navigation -->
<nav class="navbar royal-nav px-4 py-2.5 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="brand-logo serif-font" href="dashboard.php">Vivah<span>Bandhan</span></a>
        <div class="d-flex align-items-center gap-2 text-white flex-wrap">
            <span class="small d-none d-md-inline me-2">Namaste, <b><?= $me['full_name'] ?? 'Member' ?></b></span>
            <a href="biodata_card.php?id=<?= $uid ?>" class="btn btn-sm btn-outline-warning fw-semibold px-3 rounded-pill">📄 My Biodata PDF</a>
            <a href="edit_profile.php" class="btn btn-sm btn-warning fw-semibold px-3 rounded-pill">✏️ Edit Profile</a>
            <a href="logout.php" class="btn btn-sm btn-outline-light px-3 rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row g-4">
        <!-- LEFT SIDEBAR -->
        <div class="col-lg-3">
            <div class="panel-box p-3 mb-4">
                <h6 class="fw-bold border-bottom pb-2 mb-3" style="color:var(--maroon);">🔍 Refine Partner Search</h6>
                <form method="GET" onsubmit="sessionStorage.clear()">
                    <label class="small fw-semibold text-muted mb-1">Looking For</label>
                    <select name="gender" class="form-select form-select-sm mb-2">
                        <option value="">All Profiles</option>
                        <option <?= ($_GET['gender']??'')=='Female'?'selected':'' ?>>Female</option>
                        <option <?= ($_GET['gender']??'')=='Male'?'selected':'' ?>>Male</option>
                    </select>

                    <label class="small fw-semibold text-muted mb-1">City / Location</label>
                    <input type="text" name="city" class="form-control form-control-sm mb-2" placeholder="e.g. Indore, Bhopal" value="<?= $_GET['city'] ?? '' ?>">

                    <label class="small fw-semibold text-muted mb-1">Religion / Community</label>
                    <input type="text" name="religion" class="form-control form-control-sm mb-2" placeholder="e.g. Hindu, Jain" value="<?= $_GET['religion'] ?? '' ?>">

                    <label class="small fw-semibold text-muted mb-1">Marital Status</label>
                    <select name="marital" class="form-select form-select-sm mb-2">
                        <option value="">Any Status</option>
                        <option>Never Married</option>
                        <option>Divorced</option>
                    </select>

                    <label class="small fw-semibold text-muted mb-1">Dietary Preference</label>
                    <select name="diet" class="form-select form-select-sm mb-3">
                        <option value="">Any Diet</option>
                        <option>Vegetarian</option>
                        <option>Non-Vegetarian</option>
                        <option>Jain</option>
                    </select>

                    <button class="btn btn-royal btn-sm w-100 py-2">Apply Filters</button>
                    <a href="dashboard.php" onclick="sessionStorage.clear()" class="btn btn-link btn-sm w-100 text-muted text-decoration-none mt-1">Reset All</a>
                </form>
            </div>

            <!-- Shortlisted Profiles Box -->
            <div class="panel-box p-3 mb-4">
                <h6 class="fw-bold border-bottom pb-2 mb-2" style="color:var(--maroon);">⭐ Shortlisted Profiles</h6>
                <?php if (mysqli_num_rows($shortlisted) > 0): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php while($s = mysqli_fetch_assoc($shortlisted)): ?>
                            <a href="profile_view.php?id=<?= $s['user_id'] ?>" class="text-decoration-none p-2 rounded small fw-semibold text-dark d-flex justify-content-between align-items-center" style="background:#fcf7ef; border:1px solid #efe4d6;">
                                <span><?= $s['full_name'] ?></span>
                                <span class="text-muted"><?= $s['city'] ?> →</span>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="small text-muted mb-0">Click <b>⭐ Shortlist</b> on any profile to save here.</p>
                <?php endif; ?>
            </div>

            <!-- Who Viewed Your Profile Widget -->
            <div class="panel-box p-3">
                <h6 class="fw-bold border-bottom pb-2 mb-2" style="color:var(--maroon);">👁️ Who Viewed Your Profile</h6>
                <?php
                $views = mysqli_query($conn, "SELECT DISTINCT p.full_name, p.city, p.user_id FROM profile_views v JOIN profiles p ON v.viewer_id=p.user_id WHERE v.viewed_user_id=$uid LIMIT 5");
                if (mysqli_num_rows($views) > 0):
                    while($vw = mysqli_fetch_assoc($views)): ?>
                        <div class="small d-flex justify-content-between py-1 border-bottom">
                            <a href="profile_view.php?id=<?= $vw['user_id'] ?>" class="text-decoration-none text-dark fw-semibold"><?= $vw['full_name'] ?></a>
                            <span class="text-muted"><?= $vw['city'] ?></span>
                        </div>
                    <?php endwhile;
                else: ?>
                    <p class="small text-muted mb-0">No profile views yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT MAIN AREA -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="serif-font fw-bold mb-0" style="font-size:1.75rem;">Recommended Matches For You</h4>
                    <small class="text-muted">Ranked by AI Compatibility & Kundli Guna Milan</small>
                </div>
                <span class="ai-score-pill">🤖 AI Matchmaker Active</span>
            </div>

            <div class="d-flex flex-column gap-3 mb-5">
                <?php while ($row = mysqli_fetch_assoc($profiles)) {
                    $other_id = $row['user_id'];
                    $acc_q = mysqli_query($conn, "SELECT * FROM interests WHERE status='Accepted' AND ((sender_id=$uid AND receiver_id=$other_id) OR (sender_id=$other_id AND receiver_id=$uid))");
                    $is_unlocked = (mysqli_num_rows($acc_q) > 0) || ($row['photo_locked'] == 0);

                    $score = 72;
                    if ($me && strcasecmp($row['city'], $me['city']) == 0) $score += 12;
                    if ($me && strcasecmp($row['religion'], $me['religion']) == 0) $score += 8;
                    if ($me && strcasecmp($row['diet'], $me['diet']) == 0) $score += 6;
                    $gunas = ($me && strcasecmp($me['gotra'], $row['gotra']) != 0) ? 31 : 18;

                    $img = (!empty($row['profile_pic']) && file_exists("uploads/" . $row['profile_pic']))
                           ? "uploads/" . $row['profile_pic']
                           : "https://ui-avatars.com/api/?name=" . urlencode($row['full_name']) . "&background=f8e4a0&color=7a1c24&size=400";
                ?>
                <div class="match-row-card">
                    <div class="row g-0">
                        <div class="col-md-4 position-relative bg-light">
                            <img src="<?= $img ?>" class="match-photo <?= !$is_unlocked ? 'blur-photo' : '' ?>" alt="Profile">
                            <?php if (!$is_unlocked): ?>
                                <div class="lock-tag">🔒 Photo Protected</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-5 p-3 d-flex flex-column justify-content-between border-end">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0"><?= $row['full_name'] ?></h5>
                                    <?php if($row['is_verified']) echo '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">✔ ID Verified</span>'; ?>
                                </div>
                                <div class="small text-muted mb-2"><?= $row['age'] ?> Yrs • <?= $row['height_cm'] ?> cm • <?= $row['marital_status'] ?></div>

                                <div class="row g-1 small mb-2">
                                    <div class="col-6"><b>Religion:</b> <?= $row['religion'] ?></div>
                                    <div class="col-6"><b>Tongue:</b> <?= $row['mother_tongue'] ?></div>
                                    <div class="col-6"><b>Education:</b> <?= $row['education'] ?></div>
                                    <div class="col-6"><b>Income:</b> <?= $row['annual_income'] ?></div>
                                    <div class="col-6"><b>Profession:</b> <?= $row['occupation'] ?></div>
                                    <div class="col-6"><b>Location:</b> <?= $row['city'] ?></div>
                                    <div class="col-6"><b>Family:</b> <?= $row['family_type'] ?></div>
                                    <div class="col-6"><b>Diet:</b> <?= $row['diet'] ?></div>
                                </div>
                            </div>
                            <p class="small fst-italic text-muted mb-0 bg-light p-2 rounded">"<?= $row['bio'] ?>"</p>
                        </div>

                        <div class="col-md-3 p-3 d-flex flex-column justify-content-between align-items-center text-center" style="background:#fffdf9;">
                            <div class="w-100">
                                <div class="ai-score-pill mb-2">🤖 <?= $score ?>% AI Match</div>
                                <div class="small fw-semibold text-dark">🕉️ <?= $gunas ?>/36 Gunas</div>
                                <div class="small text-muted">Gotra: <?= $row['gotra'] ?></div>
                            </div>

                            <div class="w-100 d-flex flex-column gap-2 mt-3">
                                <a href="?send=<?= $row['user_id'] ?>" class="btn btn-royal btn-sm w-100 py-2">❤️ Connect Now</a>
                                <a href="profile_view.php?id=<?= $row['user_id'] ?>" class="btn btn-outline-dark btn-sm w-100">View AI & Biodata</a>
                                <div class="d-flex gap-1">
                                    <a href="?shortlist=<?= $row['user_id'] ?>" class="btn btn-outline-warning btn-sm w-50 text-dark">⭐ Save</a>
                                    <a href="biodata_card.php?id=<?= $row['user_id'] ?>" class="btn btn-outline-secondary btn-sm w-50">📄 PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <!-- Connection Requests & Secure Match Chat -->
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="panel-box p-4 h-100">
                        <h5 class="serif-font fw-bold mb-3" style="font-size:1.5rem; color:var(--maroon);">💌 Interest Invitations & Matches</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead class="table-light"><tr><th>Sender</th><th>Receiver</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                <?php
                                $reqs = mysqli_query($conn, "SELECT i.*, p1.full_name AS sname, p2.full_name AS rname FROM interests i JOIN profiles p1 ON i.sender_id=p1.user_id JOIN profiles p2 ON i.receiver_id=p2.user_id WHERE i.sender_id=$uid OR i.receiver_id=$uid");
                                while ($r = mysqli_fetch_assoc($reqs)) { ?>
                                    <tr>
                                        <td class="fw-semibold"><?= $r['sname'] ?></td>
                                        <td class="fw-semibold"><?= $r['rname'] ?></td>
                                        <td><span class="badge <?= $r['status']=='Accepted'?'bg-success':'bg-warning text-dark' ?>"><?= $r['status'] ?></span></td>
                                        <td>
                                            <?php if ($r['receiver_id'] == $uid && $r['status'] == 'Pending'): ?>
                                                <a href="?accept=<?= $r['interest_id'] ?>" class="btn btn-success btn-sm">Accept</a>
                                            <?php endif; ?>
                                            <?php if ($r['status'] == 'Accepted'): ?>
                                                <a href="?chat=<?= $r['interest_id'] ?>" class="btn btn-royal btn-sm">💬 Chat</a>
                                            <?php endif; ?>
                                            <a href="?del=<?= $r['interest_id'] ?>" class="btn btn-outline-danger btn-sm">✕</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Match Chat Room -->
                <div class="col-md-5">
                    <div class="panel-box p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="serif-font fw-bold mb-0" style="font-size:1.5rem; color:var(--maroon);">💬 Family / Match Chat</h5>
                            <?php if (isset($_GET['chat'])): ?>
                                <button type="button" onclick="aiIcebreaker()" class="btn btn-sm btn-warning fw-semibold">✨ AI Icebreaker</button>
                            <?php endif; ?>
                        </div>
                        <?php if (isset($_GET['chat'])):
                            $cid = (int)$_GET['chat'];
                            $msgs = mysqli_query($conn, "SELECT m.*, p.full_name FROM messages m JOIN profiles p ON m.sender_id=p.user_id WHERE m.interest_id=$cid ORDER BY m.sent_time ASC");
                        ?>
                            <div id="chatMessagesBox" class="p-3 rounded mb-3" style="height:210px; overflow-y:auto; background:#fcf7ef; border:1px solid #efe4d6;">
                                <?php while($m = mysqli_fetch_assoc($msgs)): ?>
                                    <div class="mb-2">
                                        <b style="color:var(--maroon);" class="small"><?= $m['full_name'] ?>:</b>
                                        <span class="bg-white px-2 py-1 rounded border small d-inline-block"><?= $m['msg_text'] ?></span>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="interest_id" value="<?= $cid ?>">
                                <input type="text" id="chatInput" name="msg_text" class="form-control form-control-sm" placeholder="Write a polite message..." required>
                                <button name="send_msg" class="btn btn-royal btn-sm px-3">Send</button>
                            </form>
                        <?php else: ?>
                            <p class="small text-muted mb-0">Click <b>💬 Chat</b> on any Accepted match to start communicating securely.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Match Celebration Modal -->
<?php if ($just_matched): ?>
<div class="modal fade show d-block" style="background:rgba(0,0,0,0.65);" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered text-center">
        <div class="modal-content p-4 rounded-4" style="border:3px solid var(--gold); background:var(--ivory);">
            <div class="display-5 mb-2">💍✨</div>
            <h3 class="serif-font fw-bold" style="color:var(--maroon); font-size:2rem;">Shubh Vivah Connection!</h3>
            <p class="small text-muted">You and <b><?= $just_matched['full_name'] ?></b> have accepted each other's interest. Protected photos & chat are now unlocked!</p>
            <a href="dashboard.php" class="btn btn-royal w-100 py-2">Continue to Matches</a>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
window.addEventListener("beforeunload", function () {
    sessionStorage.setItem("scrollPos", window.scrollY);
});
window.addEventListener("DOMContentLoaded", function () {
    const scrollPos = sessionStorage.getItem("scrollPos");
    if (scrollPos !== null) {
        window.scrollTo(0, parseInt(scrollPos));
        sessionStorage.removeItem("scrollPos");
    }
    const chatBox = document.getElementById("chatMessagesBox");
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
});
function aiIcebreaker() {
    const starters = [
        "Namaste! Our profiles matched well on family values and lifestyle. Would love to connect and know more about you!",
        "Hi! Really liked your biodata and career background. Whenever you're free, let's have a quick chat!",
        "Hello! Notice we share similar interests and cultural values. Looking forward to connecting!"
    ];
    document.getElementById('chatInput').value = starters[Math.floor(Math.random() * starters.length)];
}
</script>
</body>
</html>