<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Search and Filter Params
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$specialty_id = isset($_GET['specialty']) ? intval($_GET['specialty']) : 0;

// Base query
$query = "SELECT d.*, u.full_name, u.address, s.name as specialty 
          FROM doctors d 
          JOIN users u ON d.user_id = u.id 
          JOIN specializations s ON d.specialization_id = s.id 
          WHERE 1=1";

$params = [];

if ($search !== '') {
    $query .= " AND (u.full_name LIKE ? OR s.name LIKE ? OR u.address LIKE ?)";
    $searchParam = "%{$search}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if ($specialty_id > 0) {
    $query .= " AND d.specialization_id = ?";
    $params[] = $specialty_id;
}

$query .= " ORDER BY u.full_name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$doctors = $stmt->fetchAll();

// Fetch specializations for the filter dropdown
$spec_stmt = $pdo->query("SELECT * FROM specializations ORDER BY name ASC");
$specializations = $spec_stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Header -->
<div style="background: linear-gradient(135deg, rgba(30, 64, 175, 0.9), rgba(16, 185, 129, 0.8)), url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 4rem 0; color: white; text-align: center; border-radius: 0 0 30px 30px; margin-bottom: 3rem;">
    <div class="container animate-fade-in text-center">
        <h1 style="color: white; font-size: 3rem; margin-bottom: 0.5rem;">Find a Doctor</h1>
        <p style="font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">Search and book appointments with Sri Lanka's leading medical specialists.</p>
    </div>
</div>

<div class="container main-content pt-0">
    
    <!-- Search & Filter Bar -->
    <div class="glass-card mb-4" style="padding: 1.5rem 2rem;">
        <form action="doctors.php" method="GET" class="flex items-center gap-3" style="flex-wrap: wrap;">
            <div style="flex: 2; min-width: 250px;">
                <div style="position: relative;">
                    <i class="fa-solid fa-search" style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, specialty, or Kalmunai location..." style="padding-left: 45px; margin-bottom: 0;" value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <select name="specialty" class="form-control" style="margin-bottom: 0;">
                    <option value="0">All Specialties</option>
                    <?php foreach ($specializations as $spec): ?>
                        <option value="<?php echo $spec['id']; ?>" <?php echo ($specialty_id == $spec['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($spec['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="height: 100%; border-radius: var(--radius-sm);"><i class="fa-solid fa-filter mr-1"></i> Filter</button>
            </div>
            <?php if ($search !== '' || $specialty_id > 0): ?>
                <div>
                    <a href="doctors.php" class="btn btn-outline" style="height: 100%; border-radius: var(--radius-sm);">Clear</a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Results Section -->
    <h3 class="mb-3">
        <?php 
        $count = count($doctors);
        echo $count . " " . ($count === 1 ? "Doctor" : "Doctors") . " found"; 
        ?>
    </h3>

    <?php if ($count === 0): ?>
        <div class="alert alert-info text-center" style="padding: 3rem;">
            <i class="fa-solid fa-user-doctor mb-2" style="font-size: 3rem; color: var(--primary); opacity: 0.5;"></i>
            <h4 class="mb-1">No Doctors Found</h4>
            <p class="text-muted">We couldn't find any specialist matching your search criteria. Please try adjusting your filters.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-3">
            <?php foreach ($doctors as $doctor): ?>
                <div class="glass-card" style="padding: 1.5rem; display: flex; flex-direction: column;">
                    <div class="text-center mb-3">
                        <a href="view_doctor.php?id=<?php echo $doctor['id']; ?>" style="text-decoration: none;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($doctor['full_name']); ?>&background=random&size=100" alt="Doctor" style="border-radius: 50%; margin: 0 auto; box-shadow: var(--shadow-sm); border: 3px solid white; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';">
                            <h4 class="mt-2 text-primary hover:text-secondary" style="margin-bottom: 0.2rem; transition: color 0.3s ease;"><?php echo htmlspecialchars($doctor['full_name']); ?></h4>
                        </a>
                        <span class="badge badge-primary"><?php echo htmlspecialchars($doctor['specialty']); ?></span>
                    </div>
                    
                    <div style="flex: 1;">
                        <ul style="list-style: none; padding: 0; font-size: 0.9rem; color: var(--text-muted);">
                            <li class="mb-1"><i class="fa-solid fa-graduation-cap" style="width: 20px; color: var(--primary);"></i> <?php echo htmlspecialchars($doctor['qualifications']); ?></li>
                            <li class="mb-1"><i class="fa-solid fa-briefcase" style="width: 20px; color: var(--secondary);"></i> <?php echo htmlspecialchars($doctor['experience_years']); ?> Years Experience</li>
                            <li class="mb-1"><i class="fa-regular fa-clock" style="width: 20px; color: var(--warning);"></i> <?php echo htmlspecialchars($doctor['availability']); ?></li>
                            <?php if (!empty($doctor['address'])): ?>
                                <li class="mb-1 line-clamp-1" title="<?php echo htmlspecialchars($doctor['address']); ?>">
                                    <i class="fa-solid fa-location-dot" style="width: 20px; color: var(--danger);"></i> 
                                    <?php 
                                        $locParts = explode(',', $doctor['address']);
                                        echo htmlspecialchars(end($locParts)); 
                                    ?>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <div class="flex justify-between items-center mt-3 pt-3" style="border-top: 1px solid var(--border);">
                        <a href="view_doctor.php?id=<?php echo $doctor['id']; ?>" class="text-primary text-sm font-weight-bold">View Profile <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        <a href="patient/book_appointment.php?doc=<?php echo $doctor['id']; ?>" class="btn btn-primary btn-sm">Book <i class="fa-solid fa-calendar-check ml-1"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
