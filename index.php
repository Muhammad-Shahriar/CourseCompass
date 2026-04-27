<?php
include 'db.php'; // apna connection file

// Platform wise average ratings for chart
$r6 = mysqli_query($conn, "
    SELECT platform, 
    ROUND(AVG(rating), 1) as avg_rating, 
    COUNT(*) as total 
    FROM reviews 
    GROUP BY platform 
    ORDER BY avg_rating DESC
");

$chart_data = mysqli_fetch_all($r6, MYSQLI_ASSOC);

$chart_labels = [];
$chart_ratings = [];
$chart_totals = [];

foreach ($chart_data as $cd) {
    $chart_labels[] = $cd['platform'];
    $chart_ratings[] = $cd['avg_rating'];
    $chart_totals[] = $cd['total'];
}
?>


<?php
include "db.php";

// 📝 Total Reviews
$reviews_result = $conn->query("SELECT COUNT(*) AS total FROM reviews");
$reviews = $reviews_result->fetch_assoc()['total'];

// 📚 Total Programs
$programs_result = $conn->query("SELECT COUNT(*) AS total FROM programs");
$programs = $programs_result->fetch_assoc()['total'];

// 🏫 Platforms (category se count hoga)
$platforms_result = $conn->query("SELECT COUNT(DISTINCT category) AS total FROM programs");
$platforms = $platforms_result->fetch_assoc()['total'];

// ⭐ Satisfaction % (rating >= 4 = satisfied)
$satisfaction_result = $conn->query("
    SELECT 
    (SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) / COUNT(*)) * 100 AS percent 
    FROM reviews
");

$row = $satisfaction_result->fetch_assoc();
$satisfaction = $row['percent'] ? round($row['percent']) : 0;


// Latest 5 Reviews with JOIN
$r5 = $conn->query("
    SELECT 
        reviews.*, 
        students.name AS student_name,
        programs.program_name
    FROM reviews
    JOIN students ON reviews.student_id = students.student_id
    JOIN programs ON reviews.program_id = programs.program_id
    ORDER BY reviews.review_id DESC
    LIMIT 5
");

$latest_reviews = $r5->fetch_all(MYSQLI_ASSOC);


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CourseCompass</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Header -->
<header>
    <div class="logo-container">
        <a href="index.php">
        <img src="images/CourseCompass.png" alt="CourseCompass Logo">
</a>
        <span class="site-title"></span>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="submit_review.php">Submit Review</a></li>
            <li><a href="view_reviews.php">See Reviews</a></li>
            <li><a href="#about">About Us</a></li>
            <!-- Dark Mode Toggle Button -->
        <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()" title="Toggle Dark Mode">
            <span class="toggle-icon">🌙</span>
        </button>

           
        </ul>
    </nav>
</header>

<!-- Hero Section -->
<!-- Hero Slider Section -->
<section class="hero-slider">
    <div class="slides fade">
        <img src="images/hero/slide1.jpg" alt="Slide 1">
        <div class="caption">
            <h1>Find Your Perfect Program</h1>
            <p>Real student reviews to guide your choices</p>
        </div>
    </div>
    <div class="slides fade">
        <img src="images/hero/slide2.jpg" alt="Slide 2">
        <div class="caption">
            <h1>Choose Wisely, Succeed Easily</h1>
            <p>We help you navigate the best courses for your future</p>
        </div>
    </div>
    <div class="slides fade">
        <img src="images/hero/slide3.jpg" alt="Slide 3">
        <div class="caption">
            <h1>Learn From Real Experiences</h1>
            <p>Get insights before enrolling in any program</p>
        </div>
    </div>

     <div class="slides fade">
        <img src="images/hero/slide4.jpg" alt="Slide 4">
        <div class="caption">
            <h1>Build Skills for a Digital Future</h1>
            <p>Government-backed training programs to boost your career opportunities</p>
        </div>
    </div>

    <div class="slides fade">
        <img src="images/hero/slide5.jpg" alt="Slide 5">
        <div class="caption">
            <h1>Empowering Youth Through Free IT Education</h1>
            <p>Learn in-demand tech skills and unlock your true potential</p>
        </div>
    </div>

    <div class="dots-container">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
        <span class="dot" onclick="currentSlide(5)"></span>
    </div>
</section>

<section class="main-actions">

<div class="action-container">

<div class="action-card">
<h2>View Reviews</h2>
<p>Browse honest reviews of online courses before you enroll.</p>
<a href="view_reviews.php" class="action-btn">View Reviews</a>
</div>

<div class="action-card">
<h2>Submit Review</h2>
<p>Share your experience and help others choose the right course.</p>
<a href="submit_review.php" class="action-btn">Submit Review</a>
</div>

</div>

</section>

<!-- Stats Counter Section -->
<section class="stats-section">
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-number" data-target="<?php echo $reviews; ?>">0</div>
            <div class="stat-plus">+</div>
            <div class="stat-label">Student Reviews</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-number" data-target="<?php echo $programs; ?>">0</div>
            <div class="stat-plus">+</div>
            <div class="stat-label">Courses Reviewed</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏫</div>
            <div class="stat-number" data-target="<?php echo $platforms; ?>">0</div>
            <div class="stat-plus"></div>
            <div class="stat-label">Platforms Covered</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-number" data-target="<?php echo $satisfaction; ?>">0</div>
            <div class="stat-plus">%</div>
            <div class="stat-label">Students Satisfied</div>
        </div>
    </div>
</section>



<!-- Featured Reviews Slider -->
<section class="reviews-slider-section">
    <h2 class="section-title">What Students Are Saying!</h2>
    <p class="section-subtitle">"Real reviews from real students"</p>

    <div class="reviews-slider-wrapper">
        <button class="slider-btn prev-btn" onclick="changeReview(-1)">&#8592;</button>

        <div class="reviews-track">
            <?php if (!empty($latest_reviews)): ?>
                <?php foreach ($latest_reviews as $index => $review): ?>
                <div class="review-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="review-card">

                        <div class="review-top">
                            <div class="reviewer-avatar">
                                <?php echo strtoupper(substr($review['student_name'], 0, 1)); ?>
                            </div>
                            <div class="reviewer-info">
                                <h4><?php echo htmlspecialchars($review['student_name']); ?></h4>
                                <span class="platform-badge"><?php echo htmlspecialchars($review['platform']); ?></span>
                            </div>
                        </div>

                        <div class="star-rating">
                            <?php
                            $rating = intval($review['rating']);
                            for ($s = 1; $s <= 5; $s++) {
                                echo $s <= $rating ? '★' : '☆';
                            }
                            ?>
                            <span class="rating-num"><?php echo $rating; ?>/5</span>
                        </div>

                        <h3 class="course-title">
                            <?php echo htmlspecialchars($review['program_name']); ?>
                        </h3>

                        <p class="review-text">
                            "<?php echo htmlspecialchars(substr($review['comment'], 0, 180)); ?>..."
                        </p>

                        <div class="review-footer">
                            <a href="view_reviews.php" class="read-more-btn">
                                Read All Reviews →
                            </a>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="review-slide active">
                    <div class="review-card">
                        <p style="color:#888; text-align:center; padding:40px;">
                            No reviews yet. Be the first to submit!
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <button class="slider-btn next-btn" onclick="changeReview(1)">&#8594;</button>
    </div>

    <div class="review-dots">
        <?php foreach ($latest_reviews as $index => $r): ?>
        <span class="review-dot <?php echo $index === 0 ? 'active-review-dot' : ''; ?>" onclick="goToReview(<?php echo $index; ?>)"></span>
        <?php endforeach; ?>
    </div>
</section>



<!-- Rating Distribution Chart -->
<section class="chart-section">
    <div class="chart-header">
        <h2 class="section-title">Platform Ratings Overview</h2>
        <p class="section-subtitle">Average student ratings across all reviewed platforms</p>
    </div>

    <div class="chart-main-wrapper">

        <!-- Bar Chart -->
        <div class="chart-box">
            <h3 class="chart-box-title">Average Rating by Platform</h3>
            <div class="chart-canvas-wrap">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Donut Chart -->
        <div class="chart-box">
            <h3 class="chart-box-title">Review Distribution</h3>
            <div class="chart-canvas-wrap donut-wrap">
                <canvas id="donutChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Platform Rating Cards -->
    <div class="platform-rating-cards">
        <?php foreach ($chart_data as $cd): ?>
        <div class="platform-rating-card">
            <span class="platform-name"><?php echo htmlspecialchars($cd['platform']); ?></span>
            
            <div class="rating-bar-wrap">
                <div class="rating-bar-fill" 
                style="width: <?php echo ($cd['avg_rating'] / 5) * 100; ?>%"></div>
            </div>

            <span class="avg-score"><?php echo $cd['avg_rating']; ?> ★</span>
            <span class="review-count"><?php echo $cd['total']; ?> reviews</span>
        </div>
        <?php endforeach; ?>
    </div>
</section>





<!-- About Section -->
<section id="about">
    <h2>About Us</h2>
    <p>CourseCompass is a community-powered platform where students share real experiences about courses and training programs. Instead of relying on marketing promises, learners can explore honest reviews, ratings, and feedback from people who have actually taken the courses. Our mission is to make course discovery transparent, trustworthy, and student-focused—helping every learner find the right path for their goals.

</p>
<div class="features">

<div class="feature-box">
<h3>⭐ Authentic Student Reviews</h3>
<p>Read genuine feedback shared by students who have completed the programs.</p>
</div>

<div class="feature-box">
<h3>🎯 Informed Decisions</h3>
<p>Get insights about course quality, difficulty, and recommendations before enrolling.</p>
</div>

<div class="feature-box">
<h3>🌍 Learning Transparency</h3>
<p>We promote honest opinions so students can choose the right learning path.</p>
</div>

</div>
</section>

<!--YT videos-->
<section class="platform-videos">

<h2>Explore Learning Platforms</h2>

<!-- Coursera -->
<div class="platform-section">
<h3>Coursera</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/xCPjLrTWbwk?si=cpuZh3xF4gRS73h2" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/qjOn-i9uyTk?si=bqRLZOEmoJDgQRxn" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/g7kLbLeV-Zw?si=IVlO3FLtqubpPSVc" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/HxPgI7irhQY?si=ISZKDe1qAeaEVQNC" allowfullscreen></iframe>

</div>
</div>


<!-- Google Courses -->
<div class="platform-section">
<h3>Google Courses</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/cmzhH843k98?si=Io7aTvx7T-2U9_GA" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/GxOunUEQzW4?si=WQpRAO0GGVJD5Ui4" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/HmH9spcwot4?si=PROR10ecQXT9zYXO" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/9mUoqo10jpY?si=zRI0CyItuzzsj3uE" allowfullscreen></iframe>

</div>
</div>

<!-- PITP -->
<div class="platform-section">
<h3>PITP</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/gKO_ZReQcU4?si=TdGzvtRTC1lrjhOZ" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/BZO4T-jKjLA?si=CmUBPrd1o_zL3fzW" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/mQhNeLgbC4M?si=3p8emZVyp1X9TZ2E" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/L11Yc6Ib4cw?si=Em4N5nj3nVIbHqDK" allowfullscreen></iframe>
</div>
</div>

<!-- SMIT -->
<div class="platform-section">
<h3>SMIT</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/sN3cbEvKKRU?si=NajQd9-NvMMCXu6F" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/x49-6d1-3Mo?si=ERWjCQ7SPSUg69pY" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/z367EUvxPWE?si=hApnFgNJq0BL7yrc" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/uLg6jnPmYx0?si=gazdroT9EvyL_ThU" allowfullscreen></iframe>
</div>
</div>

<!-- NFTP -->
<div class="platform-section">
<h3>NFTP</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/oWkB5sYXDSs?si=SZrqd1Ig4SBIrMNY" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/O498d-7UlBc?si=Ax43rjnMi7el38AY" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/BE1g8-okUyI?si=Q33Y16mxS5nBc9nR" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/BS1NT8wW3Mw?si=RYr0axkPTEAcbYF1" allowfullscreen></iframe>
</div>
</div>

<!-- NAVTTC -->
<div class="platform-section">
<h3>NAVTTC</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/k8tHGWNjlkg?si=I2L6W6VMB_w_PWQp" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/kNJsbbvgL_8?si=3MptczXnF6hsn2Wv" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/qKkDQoms_3U?si=BTwrZVpkyJ--3EQ-" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/XS8iu8s61r8?si=1BBfA4pKssBc_g8O" allowfullscreen></iframe>
</div>
</div>


<!-- Bano Qabil -->
<div class="platform-section">
<h3>Bano Qabil</h3>

<div class="video-row">

<iframe src="https://www.youtube.com/embed/DE8QgdNtTKc?si=Uf662vjkzpVUl0VS" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/hkzD8_p56A4?si=qUvLbplODH-dwKsX" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/DBIPPaubHkI?si=HzVSBa0KTDlmh7gX" allowfullscreen></iframe>
<iframe src="https://www.youtube.com/embed/9OiR7bKEfFw?si=TjbnQ6_9NV-MTUqE" allowfullscreen></iframe>
</div>
</div>

</section>



<!--Slides code-->
<script>
let slideIndex = 0;
showSlides();

function showSlides(){
    let i;
    let slides = document.getElementsByClassName("slides");
    let dots = document.getElementsByClassName("dot");
    for(i=0;i<slides.length;i++){
        slides[i].style.display = "none";
    }
    slideIndex++;
    if(slideIndex>slides.length){slideIndex=1}
    for(i=0;i<dots.length;i++){
        dots[i].className = dots[i].className.replace(" active-dot","");
    }
    slides[slideIndex-1].style.display = "block";
    dots[slideIndex-1].className += " active-dot";
    setTimeout(showSlides, 3000);
}

function currentSlide(n){
    slideIndex = n-1;
    showSlides();
}
</script>

<footer class="footer">

<div class="footer-container">
    

<div class="footer-section">
<h2>CourseCompass</h2>
<p>Helping students choose the right courses through authentic reviews and real experiences.</p>
</div>

<div class="footer-section">
<h3>Quick Links</h3>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="submit_review.php">Submit Review</a></li>
<li><a href="view_reviews.php">View Reviews</a></li>
<li><a href="#about">About Us</a></li>
</ul>
</div>

<div class="footer-section">
<h3>Platforms</h3>
<ul>
<li>Coursera</li>
<li>Google Courses</li>
<li>SMIT</li>
<li>PITP</li>
</ul>
</div>



</div>

<div class="footer-bottom">
<p>© 2025 CourseCompass | All Rights Reserved</p>
</div>

</footer>


<!-- Stats Counter Animation -->
<script>
function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-target'));
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        el.textContent = Math.floor(current);
    }, 16);
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll('.stat-number');
            counters.forEach(counter => animateCounter(counter));
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

const statsSection = document.querySelector('.stats-section');
if (statsSection) observer.observe(statsSection);
</script>

<!-- Reviews Slider Script -->
<script>
let currentReview = 0;
const reviewSlides = document.querySelectorAll('.review-slide');
const reviewDots = document.querySelectorAll('.review-dot');
let autoReviewTimer;

function showReview(n) {
    reviewSlides.forEach(s => s.classList.remove('active'));
    reviewDots.forEach(d => d.classList.remove('active-review-dot'));
    currentReview = (n + reviewSlides.length) % reviewSlides.length;
    if (reviewSlides[currentReview]) reviewSlides[currentReview].classList.add('active');
    if (reviewDots[currentReview]) reviewDots[currentReview].classList.add('active-review-dot');
}

function changeReview(dir) {
    clearInterval(autoReviewTimer);
    showReview(currentReview + dir);
    startAutoReview();
}

function goToReview(n) {
    clearInterval(autoReviewTimer);
    showReview(n);
    startAutoReview();
}

function startAutoReview() {
    autoReviewTimer = setInterval(() => showReview(currentReview + 1), 4000);
}

if (reviewSlides.length > 0) startAutoReview();
</script>


<script>
const chartLabels = <?php echo json_encode($chart_labels); ?>;
const chartRatings = <?php echo json_encode($chart_ratings); ?>;
const chartTotals = <?php echo json_encode($chart_totals); ?>;

const chartColors = [
    '#0691b7','#355872','#2ecc71','#e67e22','#9b59b6','#e74c3c','#1abc9c'
];

// Bar Chart
const barCtx = document.getElementById('barChart');
if (barCtx) {
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Avg Rating',
                data: chartRatings,
                backgroundColor: chartColors.slice(0, chartLabels.length),
                borderRadius: 10,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    min: 0,
                    max: 5
                }
            }
        }
    });
}

// Donut Chart
const donutCtx = document.getElementById('donutChart');
if (donutCtx) {
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartTotals,
                backgroundColor: chartColors.slice(0, chartLabels.length)
            }]
        }
    });
}
</script>


<!-- Dark Mode Script -->
<script>
function toggleTheme() {
    const body = document.body;
    const btn = document.getElementById('themeToggle');
    const icon = btn.querySelector('.toggle-icon');

    body.classList.toggle('dark-mode');

    if (body.classList.contains('dark-mode')) {
        icon.textContent = '☀️';
        icon.style.transform = 'rotate(360deg)';
        localStorage.setItem('coursecompass-theme', 'dark');
    } else {
        icon.textContent = '🌙';
        icon.style.transform = 'rotate(0deg)';
        localStorage.setItem('coursecompass-theme', 'light');
    }
}

// Page load pe saved preference apply karein
(function() {
    const saved = localStorage.getItem('coursecompass-theme');
    const btn = document.getElementById('themeToggle');
    const icon = btn ? btn.querySelector('.toggle-icon') : null;

    if (saved === 'dark') {
        document.body.classList.add('dark-mode');
        if (icon) icon.textContent = '☀️';
    }
})();
</script>


</body>
</html>