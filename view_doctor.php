<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$doctor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($doctor_id === 0) {
    redirect('doctors.php');
}

// Fetch doctor details
$stmt = $pdo->prepare("SELECT d.*, u.full_name, u.email, u.phone, u.address, s.name as specialty, s.description as spec_desc 
                       FROM doctors d 
                       JOIN users u ON d.user_id = u.id 
                       JOIN specializations s ON d.specialization_id = s.id 
                       WHERE d.id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    redirect('doctors.php');
}

// Fetch doctor's feedbacks
$stmt = $pdo->prepare("SELECT f.*, u.full_name as patient_name 
                       FROM feedbacks f 
                       JOIN users u ON f.patient_id = u.id 
                       WHERE f.doctor_id = ? 
                       ORDER BY f.created_at DESC");
$stmt->execute([$doctor_id]);
$feedbacks = $stmt->fetchAll();

// Calculate average rating
$total_rating = 0;
$avg_rating = 0;
if (count($feedbacks) > 0) {
    foreach ($feedbacks as $fb) {
        $total_rating += $fb['rating'];
    }
    $avg_rating = round($total_rating / count($feedbacks), 1);
}

include 'includes/header.php';
?>

<div class="container main-content pt-5">
    
    <a href="doctors.php" class="btn btn-outline btn-sm mb-4"><i class="fa-solid fa-arrow-left"></i> Back to Directory</a>

    <div class="glass-card mb-5" style="padding: 0; overflow: hidden;">
        
        <!-- Header Banner -->
        <div style="background: linear-gradient(135deg, rgba(30, 64, 175, 0.9), rgba(16, 185, 129, 0.8)); height: 180px; position: relative;">
            <div style="position: absolute; bottom: -60px; left: 40px; width: 150px; height: 150px; border-radius: 50%; border: 5px solid white; box-shadow: var(--shadow-md); background: white; overflow: hidden;">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($doctor['full_name']); ?>&background=random&size=200" alt="Doctor Profile" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
        
        <!-- Details Section -->
        <div style="padding: 2rem 2rem 2rem 220px; display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h2 style="color: var(--primary); margin-bottom: 0.2rem;"><?php echo htmlspecialchars($doctor['full_name']); ?></h2>
                <div class="mb-2">
                    <span class="badge badge-primary" style="font-size: 1rem;"><?php echo htmlspecialchars($doctor['specialty']); ?></span>
                    <?php if ($avg_rating > 0): ?>
                        <span class="badge badge-success" style="font-size: 1rem; margin-left: 0.5rem;"><i class="fa-solid fa-star text-warning"></i> <?php echo $avg_rating; ?> / 5</span>
                    <?php endif; ?>
                </div>
                <p class="text-muted" style="max-width: 600px; font-size: 1.1rem;">"<?php echo htmlspecialchars($doctor['spec_desc']); ?>"</p>
            </div>
            
            <div style="text-align: right; background: rgba(59, 130, 246, 0.05); padding: 1.5rem; border-radius: var(--radius-sm); border: 1px solid rgba(59, 130, 246, 0.1);">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem;">Rs. <?php echo number_format($doctor['consultation_fee']); ?></div>
                <p class="text-muted text-sm mb-3">Consultation Fee</p>
                <?php if (isLoggedIn() && $_SESSION['user_role'] === 'patient'): ?>
                    <a href="patient/book_appointment.php?doc=<?php echo $doctor['id']; ?>" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 1.5rem;"><i class="fa-solid fa-calendar-check mr-1"></i> Book Appointment</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 1.5rem;"><i class="fa-solid fa-right-to-bracket mr-1"></i> Login to Book</a>
                <?php endif; ?>
            </div>
        </div>
        
    </div>

    <!-- Split Info Section -->
    <div class="grid grid-cols-3 gap-4">
        
        <div style="grid-column: span 1;">
            <div class="glass-card mb-4" style="padding: 2rem;">
                <h4 class="mb-4" style="border-bottom: 2px solid var(--border); padding-bottom: 0.5rem;"><i class="fa-solid fa-address-card text-primary mr-1"></i> About Doctor</h4>
                
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1rem;">
                    <li>
                        <strong class="d-block mb-1 text-muted text-sm">Qualifications</strong>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-graduation-cap text-primary mt-1"></i>
                            <span><?php echo htmlspecialchars($doctor['qualifications']); ?></span>
                        </div>
                    </li>
                    <li>
                        <strong class="d-block mb-1 text-muted text-sm">Years of Experience</strong>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-briefcase text-secondary mt-1"></i>
                            <span><?php echo htmlspecialchars($doctor['experience_years']); ?> Years</span>
                        </div>
                    </li>
                    <li>
                        <strong class="d-block mb-1 text-muted text-sm">Availability Schedule</strong>
                        <div class="flex items-start gap-2">
                            <i class="fa-regular fa-clock text-warning mt-1"></i>
                            <span><?php echo htmlspecialchars($doctor['availability']); ?></span>
                        </div>
                    </li>
                    <?php if (!empty($doctor['address'])): ?>
                    <li>
                        <strong class="d-block mb-1 text-muted text-sm">Clinic Location</strong>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-danger mt-1"></i>
                            <span><?php echo htmlspecialchars($doctor['address']); ?></span>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        
        <div style="grid-column: span 2;">
            <div class="glass-card" style="padding: 2rem; height: 100%;">
                <h4 class="mb-4" style="border-bottom: 2px solid var(--border); padding-bottom: 0.5rem;"><i class="fa-regular fa-comments text-secondary mr-1"></i> Patient Reviews</h4>
                
                <?php if (count($feedbacks) > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <?php foreach ($feedbacks as $fb): ?>
                            <div style="padding: 1.5rem; border: 1px solid var(--border); border-radius: var(--radius-sm); background: rgba(255,255,255,0.4);">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center gap-2">
                                        <div style="width: 40px; height: 40px; background: var(--primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                            <?php echo strtoupper(substr($fb['patient_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong style="display: block; color: var(--text-main);"><?php echo htmlspecialchars($fb['patient_name']); ?></strong>
                                            <div class="text-warning text-sm">
                                                <?php 
                                                for ($i=1; $i<=5; $i++) {
                                                    if ($i <= $fb['rating']) echo '<i class="fa-solid fa-star"></i>';
                                                    else echo '<i class="fa-regular fa-star"></i>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-muted text-sm"><i class="fa-regular fa-calendar"></i> <?php echo date('M d, Y', strtotime($fb['created_at'])); ?></span>
                                </div>
                                <p class="mb-0 mt-3" style="color: var(--text-main); font-style: italic; line-height: 1.6;">
                                    <?php echo !empty($fb['comment']) ? '"' . htmlspecialchars($fb['comment']) . '"' : '<span class="text-muted">(No written comment provided)</span>'; ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center" style="padding: 4rem 2rem; opacity: 0.6;">
                        <i class="fa-regular fa-star text-muted mb-3" style="font-size: 3rem;"></i>
                        <h5>No Reviews Yet</h5>
                        <p class="mb-0">This doctor has not received any patient reviews yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
