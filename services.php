<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
include 'includes/header.php';

// Search filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM specializations";
$params = [];

if ($search !== '') {
    $query .= " WHERE name LIKE ? OR description LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$services = $stmt->fetchAll();

// Map specific icons to specific services (for visual appeal)
$icon_map = [
    'Cardiology' => '<i class="fa-solid fa-heart-pulse" style="color: #ef4444;"></i>',
    'Pediatrics' => '<i class="fa-solid fa-baby" style="color: #3b82f6;"></i>',
    'Neurology' => '<i class="fa-solid fa-brain" style="color: #8b5cf6;"></i>',
    'Dermatology' => '<i class="fa-solid fa-hands-holding-circle" style="color: #f59e0b;"></i>',
    'Orthopedics' => '<i class="fa-solid fa-bone" style="color: #64748b;"></i>'
];
?>

<!-- Minimal Page Header -->
<div style="background: linear-gradient(135deg, var(--primary-dark), var(--primary)); padding: 4rem 0; color: white; text-align: center; border-radius: 0 0 30px 30px; margin-bottom: 3rem; box-shadow: var(--shadow-md);">
    <div class="container animate-fade-in">
        <h1 style="color: white; font-size: 3rem; margin-bottom: 0.5rem;">Our Medical Services</h1>
        <p style="font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">Comprehensive, state-of-the-art healthcare solutions provided by leading experts.</p>
    </div>
</div>

<div class="container main-content pt-0">
    
    <!-- Search Bar -->
    <div class="glass-card mb-4" style="padding: 1.5rem 2rem;">
        <form action="services.php" method="GET" class="flex items-center gap-3">
            <div style="flex: 1; position: relative;">
                <i class="fa-solid fa-search" style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                <input type="text" name="search" class="form-control" placeholder="Search for a medical service or specialization..." style="padding-left: 45px; margin-bottom: 0;" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="btn btn-primary" style="height: 100%; border-radius: var(--radius-sm);">Search <i class="fa-solid fa-arrow-right ml-1"></i></button>
            <?php if ($search !== ''): ?>
                <a href="services.php" class="btn btn-outline" style="height: 100%; border-radius: var(--radius-sm);">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (count($services) === 0): ?>
        <div class="alert alert-info text-center" style="padding: 3rem;">
            <i class="fa-solid fa-stethoscope mb-2" style="font-size: 3rem; color: var(--primary); opacity: 0.5;"></i>
            <h4 class="mb-1">No Services Found</h4>
            <p class="text-muted">We couldn't find any services matching '<?php echo htmlspecialchars($search); ?>'.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-3">
            <?php foreach ($services as $service): ?>
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">
                    <?php 
                    echo isset($icon_map[$service['name']]) ? $icon_map[$service['name']] : '<i class="fa-solid fa-stethoscope" style="color: var(--primary);"></i>'; 
                    ?>
                </div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($service['name']); ?></h3>
                <p class="text-muted mb-3">
                    <?php echo htmlspecialchars($service['description']); ?>
                </p>
                <a href="doctors.php?specialty=<?php echo urlencode($service['id']); ?>" class="btn btn-outline btn-block mt-2" style="font-weight: 600;">Find a Specialist <i class="fa-solid fa-arrow-right ml-1 text-sm"></i></a>
            </div>
        <?php endforeach; ?>
        
        <!-- Additional Generic Services for visual weight -->
        <div class="glass-card" style="padding: 2rem;">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">
                <i class="fa-solid fa-flask-vial" style="color: var(--secondary);"></i>
            </div>
            <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Laboratory Tests</h3>
            <p class="text-muted mb-3">
                Full-service clinical laboratory testing providing accurate and timely results directly to your patient portal.
            </p>
            <a href="patient/book_appointment.php" class="btn btn-outline btn-block mt-2" style="font-weight: 600;">Book a Lab Visit <i class="fa-solid fa-arrow-right ml-1 text-sm"></i></a>
        </div>
        
        <div class="glass-card" style="padding: 2rem; background: linear-gradient(135deg, rgba(30, 64, 175, 0.05), rgba(16, 185, 129, 0.05)); border: 1px solid var(--primary-light);">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">
                <i class="fa-solid fa-video" style="color: var(--primary);"></i>
            </div>
            <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Telemedicine Consultation</h3>
            <p class="text-muted mb-3">
                Consult with our experienced doctors online from your home via secure video streaming and messaging.
            </p>
            <a href="register.php" class="btn btn-primary btn-block mt-2">Get Started</a>
        </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
