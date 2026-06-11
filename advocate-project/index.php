<?php
/**
 * Advocate Website - Homepage
 * Apple-inspired Legal Website
 */

require_once __DIR__ . '/includes/functions.php';
trackVisitor('home');

$practiceAreas = getPracticeAreas();
$testimonials = getTestimonials(true);
$stories = getPublishedStories(6);
$blogs = getPublishedBlogs(3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo sanitizeOutput(getSetting('advocate_name')); ?> - Trusted Legal Excellence. Expert legal representation in civil, criminal, family, and corporate law.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?php echo sanitizeOutput(getSetting('firm_name')); ?> - Trusted Legal Excellence">
    <meta property="og:description" content="Strategic legal representation backed by experience, integrity, and commitment.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="<?php echo SITE_URL; ?>">
    <title><?php echo sanitizeOutput(getSetting('firm_name')); ?> - Trusted Legal Excellence</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Schema Markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LegalService",
        "name": "<?php echo sanitizeOutput(getSetting('firm_name')); ?>",
        "description": "Trusted Legal Excellence. Expert legal representation.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo sanitizeOutput(getSetting('address')); ?>"
        },
        "telephone": "<?php echo sanitizeOutput(getSetting('phone')); ?>",
        "email": "<?php echo sanitizeOutput(getSetting('email')); ?>"
    }
    </script>
    
    <?php if (getSetting('google_analytics')): ?>
    <?php echo getSetting('google_analytics'); ?>
    <?php endif; ?>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- Disclaimer Modal -->
<div class="disclaimer-overlay" id="disclaimer-modal">
    <div class="disclaimer-modal">
        <div class="disclaimer-icon">
            <i class="fas fa-balance-scale"></i>
        </div>
        <h2>Legal Disclaimer</h2>
        <p>This website is intended solely for informational purposes and does not constitute legal advice, solicitation, or attorney-client relationship. By proceeding, you acknowledge and agree to these terms.</p>
        <div class="disclaimer-fields">
            <input type="email" id="disclaimer-email" placeholder="Email Address (Optional)">
            <input type="tel" id="disclaimer-phone" placeholder="Contact Number (Optional)">
        </div>
        <div class="disclaimer-buttons">
            <button class="btn btn-primary" id="disclaimer-accept">Accept & Continue</button>
            <button class="btn btn-outline" id="disclaimer-exit">Exit Website</button>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo SITE_URL; ?>" class="nav-brand">
            <div class="logo"><i class="fas fa-balance-scale"></i></div>
            <span class="firm-name"><?php echo sanitizeOutput(getSetting('firm_name')); ?></span>
        </a>
        
        <div class="nav-menu">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#practice-areas">Practice Areas</a>
            <a href="stories.php">Stories</a>
            <a href="blog.php">Blog</a>
            <a href="#testimonials">Testimonials</a>
            <a href="#contact">Contact</a>
        </div>
        
        <div class="nav-cta">
            <a href="#consultation" class="btn btn-primary">Schedule Consultation</a>
        </div>
        
        <div class="nav-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-content">
        <span class="hero-label" data-aos="fade-up">Trusted Legal Partner</span>
        <h1 class="hero-title" data-aos="fade-up">
            Trusted Legal Excellence.<br>
            <span>Proven Results.</span>
        </h1>
        <p class="hero-subtitle" data-aos="fade-up">
            Strategic legal representation backed by experience, integrity, and commitment to achieving the best outcomes for our clients.
        </p>
        <div class="hero-buttons" data-aos="fade-up">
            <a href="#consultation" class="btn btn-primary btn-lg">
                <i class="fas fa-calendar-alt"></i> Book Consultation
            </a>
            <a href="#practice-areas" class="btn btn-outline btn-lg">
                <i class="fas fa-arrow-right"></i> Explore Services
            </a>
        </div>
        
        <div class="hero-stats" data-aos="fade-up">
            <div class="stat-item">
                <div class="stat-number" data-target="<?php echo getSetting('advocate_experience') ?: '15'; ?>" data-suffix="+">0</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="<?php echo getSetting('advocate_cases') ?: '2500'; ?>" data-suffix="+">0</div>
                <div class="stat-label">Cases Handled</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="<?php echo getSetting('advocate_success_rate') ?: '95'; ?>" data-suffix="%">0</div>
                <div class="stat-label">Success Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="<?php echo getSetting('advocate_satisfaction') ?: '99'; ?>" data-suffix="%">0</div>
                <div class="stat-label">Client Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Practice Areas -->
<section class="section" id="practice-areas">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="section-label">What We Do</p>
            <h2 class="section-title">Practice Areas</h2>
            <p class="section-subtitle">Comprehensive legal services tailored to protect your rights and interests</p>
        </div>
        
        <div class="practice-grid">
            <?php foreach ($practiceAreas as $index => $area): ?>
            <div class="practice-card" data-aos="fade-up" style="animation-delay: <?php echo $index * 0.1; ?>s">
                <div class="practice-icon">
                    <i class="fas <?php echo sanitizeOutput($area['icon']); ?>"></i>
                </div>
                <h3><?php echo sanitizeOutput($area['title']); ?></h3>
                <p><?php echo sanitizeOutput($area['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section" id="about" style="background: var(--light-gray);">
    <div class="container">
        <div class="about-grid">
            <div class="about-image" data-aos="fade-right">
                <img src="assets/images/advocate-placeholder.jpg" alt="<?php echo sanitizeOutput(getSetting('advocate_name')); ?>" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 500%22%3E%3Crect fill=%22%23f5f5f7%22 width=%22400%22 height=%22500%22/%3E%3Ctext x=%22200%22 y=%22250%22 text-anchor=%22middle%22 fill=%22%2386868b%22 font-size=%2218%22%3EAdvocate Photo%3C/text%3E%3C/svg%3E'">
            </div>
            <div class="about-content" data-aos="fade-left">
                <p class="section-label">About the Advocate</p>
                <h2><?php echo sanitizeOutput(getSetting('advocate_name')); ?></h2>
                <p><?php echo sanitizeOutput(getSetting('advocate_bio')); ?></p>
                <p>Specializing in civil, criminal, family, and corporate law with a proven track record of successful outcomes for clients across India.</p>
                
                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Supreme Court Practice</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>High Court Experience</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>District Court Expert</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Tribunal Appearances</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section testimonials-section" id="testimonials">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="section-label">Client Stories</p>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Trusted by hundreds of clients across multiple practice areas</p>
        </div>
        
        <div class="swiper testimonial-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                            <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="testimonial-text">"<?php echo sanitizeOutput($testimonial['review']); ?>"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar"><?php echo strtoupper(substr($testimonial['client_name'], 0, 1)); ?></div>
                            <div class="testimonial-info">
                                <h4><?php echo sanitizeOutput($testimonial['client_name']); ?></h4>
                                <p><?php echo sanitizeOutput($testimonial['client_designation']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Web Stories Section -->
<?php if (!empty($stories)): ?>
<section class="section" id="stories">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="section-label">Web Stories</p>
            <h2 class="section-title">Legal Stories & Guides</h2>
            <p class="section-subtitle">Visual stories covering legal topics, case guides, and know your rights</p>
        </div>
        
        <div class="stories-grid">
            <?php foreach ($stories as $story): ?>
            <a href="stories/<?php echo sanitizeOutput($story['slug']); ?>" class="story-card" data-aos="fade-up">
                <img src="<?php echo $story['cover_image'] ? UPLOAD_URL . 'stories/' . sanitizeOutput($story['cover_image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 300 500%22%3E%3Crect fill=%22%231d1d1f%22 width=%22300%22 height=%22500%22/%3E%3Ctext x=%22150%22 y=%22250%22 text-anchor=%22middle%22 fill=%22%23fff%22 font-size=%2214%22%3EStory%3C/text%3E%3C/svg%3E'; ?>" alt="<?php echo sanitizeOutput($story['title']); ?>">
                <div class="story-card-overlay">
                    <div class="category"><?php echo sanitizeOutput($story['category_name'] ?? 'General'); ?></div>
                    <h3><?php echo sanitizeOutput($story['title']); ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="stories.php" class="btn btn-outline">View All Stories</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Consultation Section -->
<section class="section consultation-section" id="consultation">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="section-label" style="color: rgba(255,255,255,0.7);">Book Now</p>
            <h2 class="section-title">Schedule a Consultation</h2>
            <p class="section-subtitle">Get expert legal advice tailored to your situation</p>
        </div>
        
        <div style="max-width: 600px; margin: 0 auto;" data-aos="fade-up">
            <form id="consultation-form" class="contact-form" style="background: white; color: var(--primary);">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Case Type</label>
                        <select name="case_type" class="form-control">
                            <option value="">Select Case Type</option>
                            <option value="Civil Law">Civil Law</option>
                            <option value="Criminal Defense">Criminal Defense</option>
                            <option value="Family Law">Family Law</option>
                            <option value="Property Law">Property Law</option>
                            <option value="Corporate Law">Corporate Law</option>
                            <option value="Consumer Law">Consumer Law</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Preferred Date</label>
                        <input type="date" name="date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Preferred Time</label>
                        <input type="time" name="time" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Brief Description</label>
                    <textarea name="message" class="form-control" rows="3" placeholder="Briefly describe your legal matter..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    <i class="fas fa-calendar-check"></i> Book Consultation
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" id="contact">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="section-label">Get In Touch</p>
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">We're here to help with your legal needs</p>
        </div>
        
        <div class="contact-grid">
            <div class="contact-info" data-aos="fade-right">
                <h3>Office Information</h3>
                
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-item-text">
                        <h4>Office Address</h4>
                        <p><?php echo sanitizeOutput(getSetting('address')); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-phone"></i></div>
                    <div class="contact-item-text">
                        <h4>Phone</h4>
                        <p><?php echo sanitizeOutput(getSetting('phone')); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-item-text">
                        <h4>Email</h4>
                        <p><?php echo sanitizeOutput(getSetting('email')); ?></p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-item-text">
                        <h4>Working Hours</h4>
                        <p>Mon - Sat: 9:00 AM - 7:00 PM<br>Sunday: By Appointment</p>
                    </div>
                </div>
                
                <a href="https://wa.me/<?php echo getSetting('whatsapp'); ?>" target="_blank" class="btn btn-primary mt-3" style="background: #25d366;">
                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
            
            <div data-aos="fade-left">
                <form id="contact-form" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Case Type</label>
                            <select name="case_type" class="form-control">
                                <option value="">Select</option>
                                <option value="Civil Law">Civil Law</option>
                                <option value="Criminal Defense">Criminal Defense</option>
                                <option value="Family Law">Family Law</option>
                                <option value="Property Law">Property Law</option>
                                <option value="Corporate Law">Corporate Law</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Describe your legal matter..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3><?php echo sanitizeOutput(getSetting('firm_name')); ?></h3>
                <p><?php echo sanitizeOutput(getSetting('footer_content')); ?></p>
                <div class="footer-social">
                    <a href="<?php echo getSetting('facebook'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo getSetting('twitter'); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo getSetting('linkedin'); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?php echo getSetting('instagram'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo getSetting('youtube'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#practice-areas">Services</a>
                <a href="stories.php">Web Stories</a>
                <a href="blog.php">Blog</a>
                <a href="#contact">Contact</a>
            </div>
            
            <div class="footer-links">
                <h4>Practice Areas</h4>
                <a href="#">Civil Law</a>
                <a href="#">Criminal Defense</a>
                <a href="#">Family Law</a>
                <a href="#">Property Law</a>
                <a href="#">Corporate Law</a>
                <a href="#">Consumer Law</a>
            </div>
            
            <div class="footer-links">
                <h4>Contact</h4>
                <a href="tel:<?php echo getSetting('phone'); ?>"><?php echo sanitizeOutput(getSetting('phone')); ?></a>
                <a href="mailto:<?php echo getSetting('email'); ?>"><?php echo sanitizeOutput(getSetting('email')); ?></a>
                <a href="#"><?php echo sanitizeOutput(getSetting('address')); ?></a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo sanitizeOutput(getSetting('firm_name')); ?>. All rights reserved.</p>
            <p>Designed with excellence in legal services</p>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/<?php echo getSetting('whatsapp'); ?>" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
// Initialize Swiper for testimonials
const testimonialSwiper = new Swiper('.testimonial-swiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
    },
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    }
});
</script>

</body>
</html>
