<?php
// C:\xampp\htdocs\togdheerLab\videos.php
$pageTitle = "Video Lessons";
require_once 'includes/db_connect.php';

// Fetch videos
try {
    $stmt = $pdo->query("SELECT * FROM videos ORDER BY category, title");
    $videos = $stmt->fetchAll();
} catch (Exception $e) {
    $videos = [];
}

include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">Embedded Video Lessons</h1>
        <p class="lead text-muted">Watch high-quality animated classes and chemistry lab guide walkthroughs.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <div class="row g-4">
        <?php if (!empty($videos)): ?>
            <?php foreach ($videos as $v): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm glass-card h-100 overflow-hidden">
                        <div class="ratio ratio-16x9 bg-black rounded">
                            <?php 
                            $url = $v['url'];
                            $is_youtube = (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false);
                            $is_video_file = preg_match('/\.(mp4|webm|ogg)$/i', $url);
                            $is_local = !preg_match('/^(https?:)?\/\//i', $url);
                            
                            if (($is_video_file || $is_local) && !$is_youtube): ?>
                                <video src="<?php echo htmlspecialchars($url); ?>" controls class="w-100 h-100 rounded"></video>
                            <?php else: ?>
                                <iframe src="<?php echo htmlspecialchars($url); ?>" title="<?php echo htmlspecialchars($v['title']); ?>" allowfullscreen></iframe>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-4">
                            <span class="badge bg-success mb-2" style="background-color: var(--primary-color) !important;"><?php echo htmlspecialchars($v['category']); ?></span>
                            <h5 class="fw-bold mb-0 text-dark-emphasis"><?php echo htmlspecialchars($v['title']); ?></h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-camera-video fs-1 d-block mb-3"></i>
                No educational video lectures populated.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
