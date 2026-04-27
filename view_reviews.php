<?php
include 'db.php';

$platform = isset($_GET['platform']) ? $_GET['platform'] : '';
$search   = isset($_GET['search'])   ? $_GET['search']   : '';

$reviews = [];

if($platform){
    $avgQuery  = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE platform='$platform'");
    $avgData   = $avgQuery->fetch_assoc();
    $avg_rating = round($avgData['avg_rating'], 1);

    $countQuery = $conn->query("SELECT COUNT(*) as total FROM reviews WHERE platform='$platform'");
    $countData  = $countQuery->fetch_assoc();
    $total_reviews = $countData['total'];

    $recQuery = $conn->query("SELECT recommendation, COUNT(*) as count FROM reviews WHERE platform='$platform' GROUP BY recommendation");
    $rec_yes = 0; $rec_no = 0;
    while($r = $recQuery->fetch_assoc()){
        if(in_array($r['recommendation'], ['Yes','yes','YES'])) $rec_yes = $r['count'];
        else $rec_no = $r['count'];
    }

    if($search){
        $stmt = $conn->prepare("
            SELECT reviews.*, students.name AS student_name, students.institute, students.city, programs.program_name
            FROM reviews
            JOIN students ON reviews.student_id = students.student_id
            JOIN programs  ON reviews.program_id  = programs.program_id
            WHERE reviews.platform=? AND programs.program_name LIKE ?
            ORDER BY reviews.created_at DESC
        ");
        $search_term = "%".$search."%";
        $stmt->bind_param("ss", $platform, $search_term);
    } else {
        $stmt = $conn->prepare("
            SELECT reviews.*, students.name AS student_name, students.institute, students.city, programs.program_name
            FROM reviews
            JOIN students ON reviews.student_id = students.student_id
            JOIN programs  ON reviews.program_id  = programs.program_id
            WHERE reviews.platform=?
            ORDER BY reviews.created_at DESC
        ");
        $stmt->bind_param("s", $platform);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) $reviews[] = $row;
}

$platforms = [
    'coursera'      => ['name'=>'Coursera',      'icon'=>'🎓', 'desc'=>'World-class online degrees & certificates'],
    'google courses'=> ['name'=>'Google Courses', 'icon'=>'🔵', 'desc'=>'Professional certificates by Google'],
    'pitp'          => ['name'=>'PITP',           'icon'=>'💻', 'desc'=>'Pakistan IT Training Program'],
    'smit'          => ['name'=>'SMIT',           'icon'=>'🏫', 'desc'=>'Saylani Mass IT Training'],
    'nftp'          => ['name'=>'NFTP',           'icon'=>'🚀', 'desc'=>'National Freelancing Training Program'],
    'navttc'        => ['name'=>'NAVTTC',         'icon'=>'🛠️', 'desc'=>'National Vocational & Technical Training'],
    'bano qabil'    => ['name'=>'Bano Qabil',     'icon'=>'⚡', 'desc'=>'Punjab government IT skills program'],
    'data camp'     => ['name'=>'Data Camp',      'icon'=>'📊', 'desc'=>'Data Science & Analytics courses'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Reviews — CourseCompass</title>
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
            <li><a href="view_reviews.php" class="active-nav">See Reviews</a></li>
            <li><a href="index.php#about">About Us</a></li>
        </ul>
    </nav>
</header>

<!-- Page Hero -->
<div class="vr-hero">
    <div class="vr-hero-content">
        <h1>Browse Student Reviews</h1>
        <p>Real experiences from real students — choose your platform to explore</p>
    </div>
</div>

<!-- Platform Grid -->
<section class="vr-platform-section">
    <h2 class="vr-section-label">Select a Platform</h2>
    <div class="vr-platform-grid">
        <?php foreach($platforms as $key => $p): ?>
        <a href="view_reviews.php?platform=<?php echo urlencode($key); ?>" 
           class="vr-platform-card <?php echo ($platform === $key) ? 'vr-platform-active' : ''; ?>">
            <div class="vr-plat-icon"><?php echo $p['icon']; ?></div>
            <h3><?php echo $p['name']; ?></h3>
            <p><?php echo $p['desc']; ?></p>
            <span class="vr-plat-arrow">→</span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if($platform): ?>

<!-- Platform Header Banner -->
<div class="vr-platform-banner">
    <div class="vr-banner-inner">
        <div class="vr-banner-left">
            <span class="vr-banner-icon"><?php echo $platforms[$platform]['icon'] ?? '🎓'; ?></span>
            <div>
                <h2><?php echo $platforms[$platform]['name'] ?? ucfirst($platform); ?></h2>
                <p><?php echo $total_reviews; ?> reviews found</p>
            </div>
        </div>
        <a href="view_reviews.php" class="vr-change-btn">← Change Platform</a>
    </div>
</div>

<!-- Analytics Strip -->
<div class="vr-analytics-strip">
    <div class="vr-analytics-inner">

        <div class="vr-analytic-item">
            <div class="vr-analytic-big">
                <?php echo $avg_rating; ?>
                <span class="vr-star-gold">★</span>
            </div>
            <div class="vr-analytic-label">Average Rating</div>
            <div class="vr-mini-stars">
                <?php for($s=1;$s<=5;$s++): ?>
                    <span style="color:<?php echo $s<=$avg_rating?'#FFD700':'#ddd'; ?>">★</span>
                <?php endfor; ?>
            </div>
        </div>

        <div class="vr-analytic-divider"></div>

        <div class="vr-analytic-item">
            <div class="vr-analytic-big"><?php echo $total_reviews; ?></div>
            <div class="vr-analytic-label">Total Reviews</div>
            <div class="vr-analytic-sub">from verified students</div>
        </div>

        <div class="vr-analytic-divider"></div>

        <div class="vr-analytic-item">
            <div class="vr-analytic-big" style="color:#2ecc71;"><?php echo $rec_yes; ?></div>
            <div class="vr-analytic-label">Recommended</div>
            <div class="vr-analytic-sub">
                <?php if($total_reviews > 0): ?>
                <?php echo round(($rec_yes/$total_reviews)*100); ?>% would recommend
                <?php endif; ?>
            </div>
        </div>

        <div class="vr-analytic-divider"></div>

        <div class="vr-analytic-item">
            <div class="vr-analytic-big" style="color:#e74c3c;"><?php echo $rec_no; ?></div>
            <div class="vr-analytic-label">Not Recommended</div>
            <div class="vr-analytic-sub">honest feedback</div>
        </div>

    </div>
</div>

<!-- Search Bar -->
<div class="vr-search-wrap">
    <form method="GET" action="view_reviews.php" class="vr-search-form">
        <input type="hidden" name="platform" value="<?php echo htmlspecialchars($platform); ?>">
        <div class="vr-search-inner">
            <span class="vr-search-icon">🔍</span>
            <input type="text" name="search" 
                   value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Search by program or course name...">
            <button type="submit">Search</button>
            <?php if($search): ?>
            <a href="view_reviews.php?platform=<?php echo urlencode($platform); ?>" class="vr-clear-btn">✕ Clear</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php endif; ?>

<!-- Reviews Grid -->
<section class="vr-reviews-section">
    <?php if(count($reviews) > 0): ?>

    <div class="vr-results-bar">
        <span><?php echo count($reviews); ?> review<?php echo count($reviews)>1?'s':''; ?> 
        <?php echo $search ? 'for "<strong>'.htmlspecialchars($search).'</strong>"' : ''; ?></span>
        <a href="submit_review.php" class="vr-add-review-btn">+ Add Your Review</a>
    </div>

    <div class="vr-review-grid">
        <?php foreach($reviews as $i => $row): ?>
        <div class="vr-review-card" style="animation-delay: <?php echo $i*0.07; ?>s">

            <div class="vr-card-top">
                <div class="vr-avatar">
                    <?php echo strtoupper(substr($row['student_name'] ?? 'S', 0, 1)); ?>
                </div>
                <div class="vr-card-meta">
                    <h4><?php echo htmlspecialchars($row['student_name']); ?></h4>
                    <span class="vr-institute">
                        🏫 <?php echo htmlspecialchars($row['institute']); ?>
                        &nbsp;•&nbsp;
                        📍 <?php echo htmlspecialchars($row['city']); ?>
                    </span>
                </div>
                <?php if(in_array($row['recommendation'], ['Yes','yes','YES'])): ?>
                <span class="vr-badge vr-badge-yes">✓ Recommended</span>
                <?php else: ?>
                <span class="vr-badge vr-badge-no">✗ Not Recommended</span>
                <?php endif; ?>
            </div>

            <h3 class="vr-program-name"><?php echo htmlspecialchars($row['program_name']); ?></h3>

            <div class="vr-card-tags">
                <span class="vr-tag vr-tag-diff">
                    <?php 
                    $diff_icons = ['Easy'=>'😊','Medium'=>'😐','Hard'=>'😤'];
                    echo ($diff_icons[$row['difficulty']] ?? '') . ' ' . $row['difficulty']; 
                    ?>
                </span>
                <span class="vr-tag vr-tag-plat"><?php echo ucfirst($row['platform']); ?></span>
            </div>

            <div class="vr-stars-row">
                <?php for($s=1;$s<=5;$s++): ?>
                <span class="vr-star <?php echo $s<=$row['rating']?'vr-star-on':'vr-star-off'; ?>">★</span>
                <?php endfor; ?>
                <span class="vr-rating-num"><?php echo $row['rating']; ?>/5</span>
            </div>

            <?php if(!empty($row['comment'])): ?>
            <blockquote class="vr-comment">
                "<?php echo htmlspecialchars(substr($row['comment'], 0, 220)); ?><?php echo strlen($row['comment'])>220?'...':''; ?>"
            </blockquote>
            <?php endif; ?>

            <div class="vr-card-footer">
                <span class="vr-date">🕒 <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <?php elseif($platform): ?>

    <div class="vr-empty-state">
        <div class="vr-empty-icon">🔍</div>
        <h3>No Reviews Found</h3>
        <p><?php echo $search ? 'No results for "'.htmlspecialchars($search).'". Try a different search.' : 'Be the first to review a '.ucfirst($platform).' course!'; ?></p>
        <a href="submit_review.php" class="pro-submit-btn">Submit First Review</a>
    </div>

    <?php else: ?>

    <div class="vr-empty-state">
        <div class="vr-empty-icon">👆</div>
        <h3>Select a Platform Above</h3>
        <p>Choose any platform from the cards above to browse student reviews.</p>
    </div>

    <?php endif; ?>
</section>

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
        <div class="footer-section">
            <h3>Platforms</h3>
            <ul>
                <li>Coursera</li><li>Google Courses</li>
                <li>SMIT</li><li>PITP</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 CourseCompass | All Rights Reserved</p>
    </div>
</footer>

</body>
</html>