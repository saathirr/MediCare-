<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
include 'includes/header.php';

// Fetch a few featured doctors for the homepage
$stmt = $pdo->query("SELECT d.*, u.full_name, s.name as specialty 
                     FROM doctors d 
                     JOIN users u ON d.user_id = u.id 
                     JOIN specializations s ON d.specialization_id = s.id 
                     LIMIT 3");
$featured_doctors = $stmt->fetchAll();
?>

<!-- Hero Section -->
<style>
    /* Inline styles specific for the hero slider */
    .hero {
        position: relative;
        padding: 6rem 0;
        color: white;
        text-align: center;
        border-radius: 0 0 40px 40px;
        margin-bottom: 4rem;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }
    .hero-slider {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -1;
    }
    .hero-slide {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 1.5s ease-in-out;
    }
    .hero-slide.active {
        opacity: 1;
    }
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(rgba(30, 64, 175, 0.7), rgba(30, 64, 175, 0.85));
        z-index: -1;
    }
</style>

<section class="hero">
    <div class="hero-slider">
        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1920&q=80" class="hero-slide active" alt="Hospitality 1">
        <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1920&q=80" class="hero-slide" alt="Hospitality 2">
        <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=1920&q=80" class="hero-slide" alt="Hospitality 3">
    </div>
    <div class="hero-overlay"></div>

    <div class="container animate-fade-in" style="position: relative; z-index: 1;">
        <span class="badge" style="background: rgba(255,255,255,0.2); margin-bottom: 1rem; padding: 0.5rem 1rem;">Sri Lanka's #1 Healthcare Provider</span>
        <h1 style="font-size: 3.5rem; margin-bottom: 1.5rem; color: white;">Advanced Healthcare<br>Made Personal</h1>
        <p style="font-size: 1.25rem; max-width: 700px; margin: 0 auto 2.5rem; opacity: 0.9;">Book appointments with top specialists, access your medical records securely, and experience world-class healthcare from the comfort of your home.</p>
        
        <div class="flex justify-center gap-3" style="flex-wrap: wrap;">
            <?php if (isLoggedIn() && $_SESSION['user_role'] === 'patient'): ?>
                <a href="patient/book_appointment.php" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">Book an Appointment Now <i class="fa-solid fa-calendar-check ml-1"></i></a>
            <?php else: ?>
                <a href="register.php" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">Join MediCare Plus <i class="fa-solid fa-user-plus ml-1"></i></a>
            <?php endif; ?>
            <a href="doctors.php" class="btn btn-outline" style="border-color: white; color: white; font-size: 1.1rem; padding: 1rem 2rem; background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">Find a Doctor <i class="fa-solid fa-user-doctor ml-1"></i></a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<div class="container mb-4" style="margin-top: -8rem; position: relative; z-index: 10;">
    <div class="glass-card grid grid-cols-4 text-center">
        <div>
            <h3 style="color: var(--primary); font-size: 2.5rem;">50+</h3>
            <p class="text-muted font-weight-bold">Specialist Doctors</p>
        </div>
        <div>
            <h3 style="color: var(--primary); font-size: 2.5rem;">24/7</h3>
            <p class="text-muted font-weight-bold">Emergency Care</p>
        </div>
        <div>
            <h3 style="color: var(--primary); font-size: 2.5rem;">15k+</h3>
            <p class="text-muted font-weight-bold">Happy Patients</p>
        </div>
        <div>
            <h3 style="color: var(--primary); font-size: 2.5rem;">10+</h3>
            <p class="text-muted font-weight-bold">Service Centers</p>
        </div>
    </div>
</div>

<div class="container main-content">
    
    <?php displayFlashMessages(); ?>

    <!-- Services Highlight -->
    <div class="text-center mb-4">
        <h2 style="font-size: 2.5rem;">Our Core Services</h2>
        <p class="text-muted" style="max-width: 600px; margin: 0 auto;">Comprehensive medical solutions tailored to your unique needs.</p>
    </div>
    
    <div class="grid grid-cols-3 mb-4">
        <div class="glass-card text-center transition" style="padding: 2.5rem 1.5rem;">
            <div style="width: 70px; height: 70px; background: rgba(30, 64, 175, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i class="fa-solid fa-heart-pulse" style="font-size: 2rem; color: var(--primary);"></i>
            </div>
            <h3>Cardiology Care</h3>
            <p class="text-muted mb-2">State-of-the-art heart care center providing diagnostics and advanced treatments.</p>
            <a href="services.php" style="font-weight: 600;">Learn More <i class="fa-solid fa-arrow-right text-sm"></i></a>
        </div>
        
        <div class="glass-card text-center transition" style="padding: 2.5rem 1.5rem;">
            <div style="width: 70px; height: 70px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i class="fa-solid fa-flask-vial" style="font-size: 2rem; color: var(--secondary);"></i>
            </div>
            <h3>Laboratory Services</h3>
            <p class="text-muted mb-2">Quick and accurate path lab testing with online report viewing capabilities.</p>
            <a href="services.php" style="font-weight: 600;">Learn More <i class="fa-solid fa-arrow-right text-sm"></i></a>
        </div>
        
        <div class="glass-card text-center transition" style="padding: 2.5rem 1.5rem;">
            <div style="width: 70px; height: 70px; background: rgba(245, 158, 11, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i class="fa-solid fa-truck-medical" style="font-size: 2rem; color: var(--warning);"></i>
            </div>
            <h3>Emergency 24/7</h3>
            <p class="text-muted mb-2">Round-the-clock emergency departments equipped for critical situations.</p>
            <a href="services.php" style="font-weight: 600;">Learn More <i class="fa-solid fa-arrow-right text-sm"></i></a>
        </div>
    </div>
    
    <div class="text-center mb-4">
        <a href="services.php" class="btn btn-outline">View All Services</a>
    </div>

    <!-- Featured Doctors -->
    <div class="mt-4 mb-4" style="background: rgba(255,255,255,0.4); border-radius: var(--radius-lg); padding: 4rem 2rem;">
        <div class="text-center mb-4">
            <h2 style="font-size: 2.5rem;">Meet Our Specialists</h2>
            <p class="text-muted" style="max-width: 600px; margin: 0 auto;">Connect with Sri Lanka's leading medical professionals.</p>
        </div>
        
        <div class="grid grid-cols-3">
            <?php foreach ($featured_doctors as $doctor): ?>
                <div class="glass-card" style="padding: 1.5rem;">
                    <div class="text-center mb-3">
                        <a href="view_doctor.php?id=<?php echo $doctor['id']; ?>" style="text-decoration: none;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($doctor['full_name']); ?>&background=random&size=100" alt="Doctor" style="border-radius: 50%; margin: 0 auto; box-shadow: var(--shadow-sm); border: 3px solid white; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';">
                            <h4 class="mt-2 text-primary" style="margin-bottom: 0.2rem;"><?php echo htmlspecialchars($doctor['full_name']); ?></h4>
                        </a>
                        <span class="badge badge-primary"><?php echo htmlspecialchars($doctor['specialty']); ?></span>
                    </div>
                    <p class="text-muted text-center" style="font-size: 0.9rem; margin-bottom: 1rem;">
                        <?php echo htmlspecialchars(substr($doctor['qualifications'], 0, 60)) . '...'; ?>
                    </p>
                    <div class="flex justify-between items-center" style="border-top: 1px solid var(--border); padding-top: 1rem;">
                        <a href="view_doctor.php?id=<?php echo $doctor['id']; ?>" class="text-primary text-sm font-weight-bold">View Profile <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        <a href="patient/book_appointment.php?doc=<?php echo $doctor['id']; ?>" class="btn btn-primary btn-sm">Book</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="doctors.php" class="btn btn-primary">Find Your Doctor <i class="fa-solid fa-search ml-1"></i></a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
