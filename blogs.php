<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Fetch all health blogs
$stmt = $pdo->query("SELECT b.*, u.full_name as author_name 
                     FROM health_blogs b 
                     JOIN users u ON b.author_id = u.id 
                     ORDER BY b.created_at DESC");
$blogs = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Header -->
<div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(30, 64, 175, 0.8)), url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 4rem 0; color: white; text-align: center; border-radius: 0 0 30px 30px; margin-bottom: 3rem;">
    <div class="container animate-fade-in text-center">
        <h1 style="color: white; font-size: 3rem; margin-bottom: 0.5rem;">Health Blogs & Tips</h1>
        <p style="font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">Read the latest insights and medical advice from our top specialists.</p>
    </div>
</div>

<div class="container main-content pt-0">
    
    <?php if (count($blogs) === 0): ?>
        <div class="alert alert-info text-center" style="padding: 3rem;">
            <i class="fa-solid fa-newspaper mb-2" style="font-size: 3rem; color: var(--primary); opacity: 0.5;"></i>
            <h4 class="mb-1">No Blogs Found</h4>
            <p class="text-muted">Stay tuned! Our doctors are currently writing new health tips for you.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-3">
            <?php foreach ($blogs as $blog): ?>
                <div class="glass-card" style="padding: 0; display: flex; flex-direction: column; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div style="height: 200px; overflow: hidden;">
                        <?php 
                        // Just use a nice unsplash placeholder for demo purposes if it's default
                        $imgSrc = 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; 
                        if ($blog['id'] % 3 == 0) $imgSrc = 'https://images.unsplash.com/photo-1498837167922-41c143927040?auto=format&fit=crop&w=800&q=80';
                        if ($blog['id'] % 3 == 1) $imgSrc = 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80';
                        ?>
                        <img src="<?php echo $imgSrc; ?>" alt="Blog Image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                    </div>
                    
                    <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                        <span class="badge badge-primary mb-2" style="align-self: flex-start;"><i class="fa-regular fa-calendar mr-1"></i> <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                        
                        <h4 class="mt-2 text-primary line-clamp-2" style="margin-bottom: 0.5rem; flex-shrink: 0;"><?php echo htmlspecialchars($blog['title']); ?></h4>
                        
                        <div style="flex: 1;">
                            <p class="text-muted text-sm line-clamp-3 mb-0" style="line-height: 1.6;">
                                <?php echo htmlspecialchars(strip_tags($blog['content'])); ?>
                            </p>
                        </div>
                        
                        <div class="flex justify-between items-center mt-3 pt-3" style="border-top: 1px solid var(--border);">
                            <span class="text-sm font-weight-bold" style="color: var(--text-main);"><i class="fa-solid fa-user-doctor text-secondary mr-1"></i> <?php echo htmlspecialchars($blog['author_name']); ?></span>
                            <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="text-primary text-sm font-weight-bold">Read More <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<style>
.glass-card:hover img {
    transform: scale(1.05);
}
.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
}
</style>

<?php include 'includes/footer.php'; ?>
