<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($blog_id === 0) {
    redirect('blogs.php');
}

// Fetch the specific blog post
$stmt = $pdo->prepare("SELECT b.*, u.full_name as author_name, d.qualifications, d.experience_years, s.name as specialty 
                       FROM health_blogs b 
                       JOIN users u ON b.author_id = u.id 
                       LEFT JOIN doctors d ON d.user_id = u.id
                       LEFT JOIN specializations s ON d.specialization_id = s.id
                       WHERE b.id = ?");
$stmt->execute([$blog_id]);
$blog = $stmt->fetch();

if (!$blog) {
    redirect('blogs.php');
}

// Format the content (simple newlines to paragraphs for this demo)
$content_html = '';
$paragraphs = explode("\n\n", $blog['content']);
foreach ($paragraphs as $p) {
    if (trim($p) !== '') {
        $content_html .= '<p style="margin-bottom: 1.5rem; line-height: 1.8; font-size: 1.1rem; color: var(--text-main);">' . nl2br(htmlspecialchars(trim($p))) . '</p>';
    }
}

// Get related blogs
$stmt = $pdo->prepare("SELECT * FROM health_blogs WHERE id != ? ORDER BY created_at DESC LIMIT 3");
$stmt->execute([$blog_id]);
$related = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container main-content" style="max-width: 900px;">
    
    <a href="blogs.php" class="btn btn-outline btn-sm mb-4"><i class="fa-solid fa-arrow-left"></i> Back to Blogs</a>

    <div class="glass-card" style="padding: 0; overflow: hidden; margin-bottom: 2rem;">
        <?php 
        $imgSrc = 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'; 
        if ($blog['id'] % 3 == 0) $imgSrc = 'https://images.unsplash.com/photo-1498837167922-41c143927040?auto=format&fit=crop&w=1200&q=80';
        if ($blog['id'] % 3 == 1) $imgSrc = 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80';
        ?>
        <div style="height: 350px; background: url('<?php echo $imgSrc; ?>') center/cover; position: relative;">
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 2rem; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: white;">
                <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($blog['title']); ?></h1>
                <div class="flex items-center gap-3">
                    <span style="font-size: 0.95rem; opacity: 0.9;"><i class="fa-regular fa-calendar mr-1"></i> <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                </div>
            </div>
        </div>
        
        <div style="padding: 3rem 2rem;">
            
            <div style="float: left; width: 250px; margin-right: 2rem; margin-bottom: 1rem; padding: 1.5rem; background: rgba(59, 130, 246, 0.05); border-left: 3px solid var(--primary); border-radius: var(--radius-sm);">
                <h5 class="mb-2 text-primary font-weight-bold">Written By:</h5>
                <h4 style="margin-bottom: 0.2rem;"><?php echo htmlspecialchars($blog['author_name']); ?></h4>
                <?php if ($blog['specialty']): ?>
                    <p class="text-sm text-secondary font-weight-bold mb-2"><?php echo htmlspecialchars($blog['specialty']); ?></p>
                <?php endif; ?>
                <?php if ($blog['qualifications']): ?>
                    <p class="text-muted text-sm mb-0"><i class="fa-solid fa-graduation-cap text-primary w-4"></i> <?php echo htmlspecialchars($blog['qualifications']); ?></p>
                <?php endif; ?>
                <?php if ($blog['experience_years']): ?>
                    <p class="text-muted text-sm mb-0 mt-1"><i class="fa-solid fa-briefcase text-secondary w-4"></i> <?php echo htmlspecialchars($blog['experience_years']); ?> Years Exp.</p>
                <?php endif; ?>
            </div>
            
            <!-- Blog Content -->
            <div class="blog-body">
                <?php echo $content_html; ?>
            </div>
            
            <div style="clear: both;"></div>
            
            <!-- Social Share Simulation -->
            <div class="mt-5 pt-3 flex justify-between items-center" style="border-top: 1px solid var(--border);">
                <span class="text-muted font-weight-bold">Share this article:</span>
                <div class="flex gap-2">
                    <button class="btn btn-outline" style="border-radius: 50%; width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-facebook-f"></i></button>
                    <button class="btn btn-outline" style="border-radius: 50%; width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-twitter"></i></button>
                    <button class="btn btn-outline" style="border-radius: 50%; width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-linkedin-in"></i></button>
                </div>
            </div>

        </div>
    </div>
    
    <!-- Related Articles -->
    <?php if (count($related) > 0): ?>
        <h3 class="mt-5 mb-4 px-2" style="border-left: 4px solid var(--secondary);">Recent Articles</h3>
        <div class="grid grid-cols-3 gap-3">
            <?php foreach ($related as $rel): ?>
                <a href="view_blog.php?id=<?php echo $rel['id']; ?>" class="glass-card" style="padding: 1rem; text-decoration: none; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s;">
                    <div style="width: 80px; height: 80px; border-radius: var(--radius-sm); overflow: hidden; flex-shrink: 0;">
                        <?php 
                        $relImg = 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80';
                        if ($rel['id'] % 3 == 0) $relImg = 'https://images.unsplash.com/photo-1498837167922-41c143927040?auto=format&fit=crop&w=200&q=80';
                        if ($rel['id'] % 3 == 1) $relImg = 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80';
                        ?>
                        <img src="<?php echo $relImg; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div>
                        <h6 style="color: var(--text-main); margin-bottom: 0.2rem;" class="line-clamp-2"><?php echo htmlspecialchars($rel['title']); ?></h6>
                        <small class="text-muted"><i class="fa-regular fa-clock"></i> <?php echo date('M d', strtotime($rel['created_at'])); ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <style>
            .glass-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        </style>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
