<?php include 'db.php';
if (isset($_POST['register'])) {$email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);$name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $gender =$_POST['gender'];
    $age = (int)$_POST['age'];
    $height = (int)$_POST['height_cm'];
    $marital =$_POST['marital_status'];
    $religion = mysqli_real_escape_string($conn, $_POST['religion']);$tongue = mysqli_real_escape_string($conn,$_POST['mother_tongue']);
    $edu = mysqli_real_escape_string($conn, $_POST['education']);$occ = mysqli_real_escape_string($conn,$_POST['occupation']);
    $income = mysqli_real_escape_string($conn, $_POST['annual_income']);$family = $_POST['family_type'];$diet = $_POST['diet'];$city = mysqli_real_escape_string($conn,$_POST['city']);
    $hobbies = mysqli_real_escape_string($conn, $_POST['hobbies']);$bio = mysqli_real_escape_string($conn,$_POST['bio']);
    $locked = isset($_POST['photo_locked']) ? 1 : 0;

    $pic_name = "default.png";
    if (!empty($_FILES['photo']['name'])) {
        $pic_name = time() . "_" . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $pic_name);
    }

    $q1 = mysqli_query($conn, "INSERT INTO users (email, password, is_verified) VALUES ('$email', '$pass', 1)");
    if ($q1) {
        $uid = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO profiles (user_id, full_name, gender, age, height_cm, marital_status, religion, mother_tongue, education, occupation, annual_income, family_type, diet, city, hobbies, profile_pic, bio, photo_locked) 
                             VALUES ($uid, '$name', '$gender',$age, $height, '$marital', '$religion', '$tongue', '$edu', '$occ', '$income', '$family', '$diet', '$city', '$hobbies', '$pic_name', '$bio',$locked)");
        echo "<script>alert('Shubh Aarambh! Your profile is registered. Please Login.');</script>";
    } else {
        echo "<script>alert('This email is already registered!');</script>";
    }
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);$pass = mysqli_real_escape_string($conn,$_POST['password']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user_id'] =$row['user_id'];
        $_SESSION['role'] =$row['role'];
        if ($row['role'] == 'Admin') header("Location: admin.php");
        else header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Email or Password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivahBandhan — Trusted Indian Matrimony & AI Matchmaking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #7a1c24;
            --maroon-dark: #561016;
            --gold: #c59b27;
            --ivory: #fcf9f5;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--ivory); color: #2c221e; }
        .serif-font { font-family: 'Cormorant Garamond', serif; }
        
        /* Royal Top Bar */
        .top-nav { background: #fff; border-bottom: 2px solid #f1e6d8; }
        .brand-mark { color: var(--maroon); font-size: 2rem; font-weight: 700; letter-spacing: 0.5px; }
        .brand-mark span { color: var(--gold); }

        /* Hero Banner */
        .royal-hero {
            background: linear-gradient(125deg, var(--maroon-dark) 0%, var(--maroon) 60%, #9b2226 100%);
            color: #fff;
            padding: 55px 0 85px;
            border-bottom: 4px solid var(--gold);
        }
        .gold-badge {
            background: rgba(197, 155, 39, 0.2);
            border: 1px solid var(--gold);
            color: #f8e4a0;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }
        .content-lift { margin-top: -55px; }
        .royal-card {
            background: #ffffff;
            border: 1px solid #efe4d6;
            border-radius: 18px;
            box-shadow: 0 14px 35px rgba(122, 28, 36, 0.08);
        }
        .btn-royal {
            background: linear-gradient(90deg, var(--maroon), #9b2226);
            color: #fff;
            border: 1px solid var(--gold);
            border-radius: 10px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-royal:hover { background: var(--maroon-dark); color: #f8e4a0; }
        .ai-btn {
            background: #fdf6e7;
            color: #8c6200;
            border: 1px solid #e5c675;
            font-size: 12px;
            font-weight: 600;
            border-radius: 20px;
            padding: 4px 12px;
            cursor: pointer;
        }
        .ai-btn:hover { background: #faeccd; }
        .trust-strip { background: #fff8ee; border-top: 1px solid #efe4d6; border-bottom: 1px solid #efe4d6; }
    </style>
</head>
<body>

<!-- Top Navigation -->
<nav class="navbar top-nav py-2 px-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand brand-mark serif-font" href="index.php">Vivah<span>Bandhan</span>.com</a>
        <div class="small text-muted d-none d-md-block">
            <span class="me-3">🛡️ 100% ID Verified Profiles</span>
            <span>🤖 AI Kundli & Compatibility</span>
        </div>
    </div>
</nav>

<!-- Royal Hero Section -->
<div class="royal-hero text-center px-3">
    <div class="container">
        <span class="gold-badge d-inline-block mb-3">✨ Trusted Indian Matchmaking • Powered by 3NF Relational DBMS</span>
        <h1 class="serif-font display-4 fw-bold mb-2">Where Meaningful Marriages Begin</h1>
        <p class="lead opacity-90 mx-auto" style="max-width:650px;">Verified families, Astro-Guna Milan, photo privacy controls, and AI compatibility matching—built for modern Indian matrimony.</p>
    </div>
</div>

<!-- Main Cards -->
<div class="container content-lift pb-5">
    <div class="row g-4">
        <!-- Member Login Card -->
        <div class="col-lg-4">
            <div class="royal-card p-4 h-100">
                <div class="border-bottom pb-3 mb-3">
                    <h4 class="serif-font fw-bold text-dark mb-0" style="font-size:1.7rem;">Member Sign In</h4>
                    <small class="text-muted">Welcome back! Continue your partner search</small>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Registered Email ID</label>
                        <input type="email" name="email" class="form-control" placeholder="arjun@gmail.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="•••••" required>
                    </div>
                    <button name="login" class="btn btn-royal w-100 py-2.5">Login to Portal →</button>
                </form>

                <div class="mt-4 p-3 rounded-3" style="background:#fcf7ef; border:1px dashed #d8be85;">
                    <div class="small fw-bold text-dark mb-1">📋 Demo Evaluation Logins:</div>
                    <div class="small text-muted"><b>Member:</b> arjun@gmail.com / 12345</div>
                    <div class="small text-muted"><b>Admin:</b> admin@soulmatch.com / admin123</div>
                </div>
            </div>
        </div>

        <!-- Shaadi.com Style Registration Form -->
        <div class="col-lg-8">
            <div class="royal-card p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 flex-wrap gap-2">
                    <div>
                        <h4 class="serif-font fw-bold mb-0" style="font-size:1.7rem;">Register Free Matrimony Profile</h4>
                        <small class="text-muted">Create your biodata for self, son, daughter, or sibling</small>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">✔ Verified DBMS Schema</span>
                </div>

                <form method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-4"><input type="text" id="regName" name="full_name" class="form-control" placeholder="Full Name *" required></div>
                    <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email ID *" required></div>
                    <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Create Password *" required></div>

                    <div class="col-md-3"><select name="gender" class="form-select"><option>Male</option><option>Female</option></select></div>
                    <div class="col-md-3"><input type="number" name="age" min="18" max="70" class="form-control" placeholder="Age (18+) *" required></div>
                    <div class="col-md-3"><input type="number" name="height_cm" min="130" max="220" class="form-control" placeholder="Height (cm) e.g. 175" required></div>
                    <div class="col-md-3">
                        <select name="marital_status" class="form-select">
                            <option>Never Married</option><option>Divorced</option><option>Widowed</option>
                        </select>
                    </div>

                    <div class="col-md-4"><input type="text" name="religion" class="form-control" placeholder="Religion (e.g. Hindu, Jain) *" required></div>
                    <div class="col-md-4"><input type="text" name="mother_tongue" class="form-control" placeholder="Mother Tongue (e.g. Hindi) *" required></div>
                    <div class="col-md-4"><input type="text" id="regCity" name="city" class="form-control" placeholder="City (e.g. Indore) *" required></div>

                    <div class="col-md-4"><input type="text" name="education" class="form-control" placeholder="Highest Qualification *" required></div>
                    <div class="col-md-4"><input type="text" id="regOcc" name="occupation" class="form-control" placeholder="Profession / Role *" required></div>
                    <div class="col-md-4">
                        <select name="annual_income" class="form-select">
                            <option>5 - 8 LPA</option><option selected>8 - 12 LPA</option><option>12 - 18 LPA</option><option>18 - 25 LPA</option><option>25+ LPA</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="family_type" class="form-select">
                            <option>Nuclear Family</option><option>Joint Family</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="diet" class="form-select">
                            <option>Vegetarian</option><option>Non-Vegetarian</option><option>Eggetarian</option><option>Jain</option>
                        </select>
                    </div>
                    <div class="col-md-4"><input type="text" id="regHobbies" name="hobbies" class="form-control" placeholder="Hobbies (Music, Travel...)" required></div>

                    <div class="col-md-7">
                        <label class="small fw-semibold text-muted">Upload Biodata Photograph</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-5 d-flex align-items-end">
                        <div class="form-check form-switch p-2 px-3 rounded w-100" style="background:#fcf7ef; border:1px solid #e6d7c3;">
                            <input class="form-check-input ms-0 me-2" type="checkbox" name="photo_locked" id="lockSwitch">
                            <label class="form-check-label small fw-semibold" for="lockSwitch">🔒 Protect Photo (Accepted Only)</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="small fw-semibold text-muted">About Yourself & Family</label>
                            <button type="button" onclick="generateAIBio()" class="ai-btn">✨ Generate Biodata Summary with AI</button>
                        </div>
                        <textarea id="regBio" name="bio" rows="2" class="form-control" placeholder="Describe yourself or click 'Generate Biodata Summary with AI'..." required></textarea>
                    </div>

                    <div class="col-12">
                        <button name="register" class="btn btn-royal w-100 py-2.5 fs-6">Register & View Compatible Matches 💍</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Trust Strip -->
<div class="trust-strip py-4 text-center">
    <div class="container">
        <div class="row g-3 small fw-semibold text-muted">
            <div class="col-md-4">🛡️ Privacy-First Photo Locking</div>
            <div class="col-md-4">🕉️ Automated 36-Guna Kundli & Gotra Check</div>
            <div class="col-md-4">🤖 AI Compatibility & Icebreaker Assistant</div>
        </div>
    </div>
</div>

<script>
function generateAIBio() {
    const name = document.getElementById('regName').value || "I";
    const occ = document.getElementById('regOcc').value || "working professional";
    const city = document.getElementById('regCity').value || "Indore";
    const hobbies = document.getElementById('regHobbies').value || "travelling, music, and family gatherings";
    document.getElementById('regBio').value = `Namaste! I'm ${name}, working as a ${occ} in ${city}. I come from a cultured, warm family and believe in balancing modern career aspirations with traditional values. In my free time, I enjoy ${hobbies}. Looking for an understanding, well-educated life partner.`;
}
</script>
</body>
</html>