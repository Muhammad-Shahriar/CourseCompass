<?php
session_start();
if(isset($_GET['reset'])){
    session_destroy();
    header("Location: submit_review.php");
    exit();
}
include 'db.php';

$step = 1;

if(isset($_POST['save_student'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $result = $conn->query("SELECT student_id FROM students WHERE email='$email'");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION['student_id'] = $row['student_id'];
    } else {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $institute = mysqli_real_escape_string($conn, $_POST['institute']);
        $city = mysqli_real_escape_string($conn, $_POST['city']);
        $education = mysqli_real_escape_string($conn, $_POST['education_level']);
        $conn->query("INSERT INTO students (name,email,institute,city,education_level) VALUES ('$name','$email','$institute','$city','$education')");
        $_SESSION['student_id'] = $conn->insert_id;
    }
    $step = 2;
}

if(isset($_POST['submit_review'])){
    $student_id = $_SESSION['student_id'];
    $program_name = $_POST['program_name'];
    $platform = $_POST['platform'];
    $rating = $_POST['rating'];
    $difficulty = $_POST['difficulty'];
    $comment = $_POST['comment'];
    $recommendation = $_POST['recommendation'];

    $q = "SELECT program_id FROM programs WHERE program_name='$program_name'";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r) > 0){
        $row = mysqli_fetch_assoc($r);
        $program_id = $row['program_id'];
    } else {
        mysqli_query($conn,"INSERT INTO programs (program_name, category) VALUES ('$program_name','$platform')");
        $program_id = mysqli_insert_id($conn);
    }

    mysqli_query($conn,"INSERT INTO reviews (student_id,program_id,platform,rating,difficulty,comment,recommendation) VALUES ('$student_id','$program_id','$platform','$rating','$difficulty','$comment','$recommendation')");
    unset($_SESSION['student_id']);

    echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Review Submitted — CourseCompass</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo-container">
        <a href="index.php"><img src="images/CourseCompass.png" alt="CourseCompass Logo"></a>
    </div>
    <nav><ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="submit_review.php">Submit Review</a></li>
        <li><a href="view_reviews.php">See Reviews</a></li>
    </ul></nav>
</header>
<div class="success-page">
    <div class="success-card">
        <div class="success-icon-wrap">
            <div class="success-circle">
                <span class="success-check">✓</span>
            </div>
        </div>
        <h2>Review Submitted!</h2>
        <p>Thanks! Your review will help other students. Your honest feedback will be really impactfull in this regard.</p>
        <div class="success-actions">
            <a href="submit_review.php" class="btn-outline-pro">Submit Another</a>
            <a href="view_reviews.php" class="btn-solid-pro">View All Reviews</a>
        </div>
    </div>
</div>
</body></html>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Review — CourseCompass</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo-container">
        <a href="index.php"><img src="images/CourseCompass.png" alt="CourseCompass Logo"></a>
        <span class="site-title"></span>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="submit_review.php">Submit Review</a></li>
            <li><a href="view_reviews.php">See Reviews</a></li>
            <li><a href="index.php#about">About Us</a></li>
        </ul>
    </nav>
</header>

<!-- Page Hero -->
<div class="form-page-hero">
    <h1>Share Your Experience</h1>
    <p>Help fellow students make smarter choices</p>
</div>

<!-- Step Indicator -->
<div class="step-indicator">
    <div class="step-track">
        <div class="step-item <?php echo ($step == 1 && !isset($_SESSION['student_id'])) ? 'active' : 'done'; ?>">
            <div class="step-circle">
                <?php echo (isset($_SESSION['student_id']) || $step == 2) ? '✓' : '1'; ?>
            </div>
            <span>Your Info</span>
        </div>
        <div class="step-line <?php echo ($step == 2 || isset($_SESSION['student_id'])) ? 'done-line' : ''; ?>"></div>
        <div class="step-item <?php echo ($step == 2 || isset($_SESSION['student_id'])) ? 'active' : ''; ?>">
            <div class="step-circle">2</div>
            <span>Your Review</span>
        </div>
    </div>
</div>

<!-- Form Container -->
<div class="pro-form-wrapper">
    <div class="pro-form-card">

        <?php if($step == 1 && !isset($_SESSION['student_id'])): ?>

        <!-- STEP 1 -->
        <div class="form-card-header">
            <div class="form-card-icon">👤</div>
            <h2>Student Information</h2>
            <p>Tell us a little about yourself</p>
        </div>

        <form method="POST" class="pro-form">
            <div class="form-row-two">
                <div class="pro-field">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <span class="field-icon">✏️</span>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                </div>
                <div class="pro-field">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <span class="field-icon">📧</span>
                        <input type="email" name="email" placeholder="abc@gmail.com" required>
                    </div>
                </div>
            </div>

            <div class="form-row-two">
                <div class="pro-field">
                    <label>Institute / University</label>
                    <div class="input-wrap">
                        <span class="field-icon">🏫</span>
                        <input type="text" name="institute" placeholder="e.g. MUET, NED, UoK" required>
                    </div>
                </div>
                <div class="pro-field">
                    <label>City</label>
                    <div class="input-wrap">
                        <span class="field-icon">📍</span>
                        <input type="text" name="city" placeholder="Your city" required>
                    </div>
                </div>
            </div>

            <div class="pro-field">
                <label>Education Level</label>
                <div class="input-wrap">
                    <span class="field-icon">🎓</span>
                    <select name="education_level" required>
                        <option value="">Select your education level</option>
                        <option value="Matric">Matric (10 years)</option>
                        <option value="Intermediate">Intermediate (12 years)</option>
                        <option value="Undergraduate">Undergraduate</option>
                        <option value="Graduate">Graduate (16 years)</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="save_student" class="pro-submit-btn">
                Continue to Review &nbsp; →
            </button>
        </form>

        <?php else: ?>

        <!-- STEP 2 -->
        <div class="form-card-header">
            <div class="form-card-icon">⭐</div>
            <h2>Your Review</h2>
            <p>Share your honest experience with others</p>
        </div>

        <form method="POST" class="pro-form">

            <div class="form-row-two">
                <div class="pro-field">
                    <label>Program / Course Name</label>
                    <div class="input-wrap">
                        <span class="field-icon">📚</span>
                        <input type="text" name="program_name" placeholder="e.g. Graphic Design by Google" required>
                    </div>
                </div>
                <div class="pro-field">
                    <label>Platform</label>
                    <div class="input-wrap">
                        <span class="field-icon">🌐</span>
                        <select name="platform" required>
                            <option value="">Select Platform</option>
                            <option value="coursera">Coursera</option>
                            <option value="pitp">PITP</option>
                            <option value="google courses">Google Courses</option>
                            <option value="smit">SMIT</option>
                            <option value="nftp">NFTP</option>
                            <option value="navttc">NAVTTC</option>
                            <option value="bano qabil">Bano Qabil</option>
                            <option value="data camp">Data Camp</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Star Rating -->
            <div class="pro-field">
                <label>Your Rating</label>
                <div class="star-picker">
                    <input type="hidden" name="rating" id="ratingValue" value="5">
                    <div class="stars-row">
                        <span class="star-pick active" data-val="1">★</span>
                        <span class="star-pick active" data-val="2">★</span>
                        <span class="star-pick active" data-val="3">★</span>
                        <span class="star-pick active" data-val="4">★</span>
                        <span class="star-pick active" data-val="5">★</span>
                    </div>
                    <span class="rating-label-text" id="ratingText">Excellent (5/5)</span>
                </div>
            </div>

            <div class="form-row-two">
                <div class="pro-field">
                    <label>Difficulty Level</label>
                    <div class="difficulty-picker">
                        <input type="hidden" name="difficulty" id="difficultyVal" value="Medium">
                        <button type="button" class="diff-btn" data-val="Easy" onclick="setDifficulty('Easy')">😊 Easy</button>
                        <button type="button" class="diff-btn active-diff" data-val="Medium" onclick="setDifficulty('Medium')">😐 Medium</button>
                        <button type="button" class="diff-btn" data-val="Hard" onclick="setDifficulty('Hard')">😤 Hard</button>
                    </div>
                </div>
                <div class="pro-field">
                    <label>Would You Recommend?</label>
                    <div class="recommend-picker">
                        <input type="hidden" name="recommendation" id="recVal" value="Yes">
                        <button type="button" class="rec-btn active-rec" data-val="Yes" onclick="setRec('Yes')">👍 Yes</button>
                        <button type="button" class="rec-btn" data-val="No" onclick="setRec('No')">👎 No</button>
                    </div>
                </div>
            </div>

            <div class="pro-field">
                <label>Your Comment</label>
                <div class="input-wrap">
                    <textarea name="comment" rows="5" placeholder="Share your experience — what did you learn? Was it worth it? Any tips for future students?"></textarea>
                </div>
                <div class="char-hint">Be honest and specific — your words matter!</div>
            </div>

            <div class="form-actions-row">
                <a href="submit_review.php?reset=1" class="back-link">← Go Back</a>
                <button type="submit" name="submit_review" class="pro-submit-btn">
                    Submit Review ✓
                </button>
            </div>

        </form>

        <?php endif; ?>

    </div>
</div>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h2>CourseCompass</h2>
            <p>Helping students choose the right courses through authentic reviews.</p>
        </div>
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="submit_review.php">Submit Review</a></li>
                <li><a href="view_reviews.php">View Reviews</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 CourseCompass | All Rights Reserved</p>
    </div>
</footer>

<script>
/* Star Rating */
const stars = document.querySelectorAll('.star-pick');
const ratingLabels = ['','Terrible (1/5)','Poor (2/5)','Average (3/5)','Good (4/5)','Excellent (5/5)'];

stars.forEach(star => {
    star.addEventListener('click', function() {
        const val = parseInt(this.dataset.val);
        document.getElementById('ratingValue').value = val;
        document.getElementById('ratingText').textContent = ratingLabels[val];
        stars.forEach((s, i) => {
            s.classList.toggle('active', i < val);
        });
    });
    star.addEventListener('mouseover', function() {
        const val = parseInt(this.dataset.val);
        stars.forEach((s, i) => s.classList.toggle('hover-star', i < val));
    });
    star.addEventListener('mouseout', function() {
        stars.forEach(s => s.classList.remove('hover-star'));
    });
});

/* Difficulty Picker */
function setDifficulty(val) {
    document.getElementById('difficultyVal').value = val;
    document.querySelectorAll('.diff-btn').forEach(b => {
        b.classList.toggle('active-diff', b.dataset.val === val);
    });
}

/* Recommendation Picker */
function setRec(val) {
    document.getElementById('recVal').value = val;
    document.querySelectorAll('.rec-btn').forEach(b => {
        b.classList.toggle('active-rec', b.dataset.val === val);
    });
}
</script>

</body>
</html>