/**
 * Advocate Website - Main JavaScript
 * Apple-inspired interactions and animations
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initPageLoader();
    initNavbar();
    initDisclaimer();
    initCounters();
    initContactForm();
    initConsultationForm();
    initSmoothScroll();
    initAOS();
});

// =====================================================
// PAGE LOADER
// =====================================================
function initPageLoader() {
    const loader = document.querySelector('.page-loader');
    if (loader) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                loader.classList.add('hidden');
            }, 500);
        });
    }
}

// =====================================================
// NAVBAR
// =====================================================
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    // Scroll effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Mobile menu toggle
    if (navToggle) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
        });
    }
    
    // Close menu on link click
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            navToggle.classList.remove('active');
        });
    });
    
    // Close menu on outside click
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-menu') && !e.target.closest('.nav-toggle')) {
            navMenu.classList.remove('active');
        }
    });
}

// =====================================================
// DISCLAIMER POPUP
// =====================================================
function initDisclaimer() {
    const overlay = document.querySelector('.disclaimer-overlay');
    if (!overlay) return;
    
    // Check if user has already accepted
    if (!localStorage.getItem('disclaimer_accepted')) {
        setTimeout(() => {
            overlay.classList.add('active');
        }, 1000);
    }
    
    // Accept button
    const acceptBtn = document.getElementById('disclaimer-accept');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            // Save optional lead data
            const email = document.getElementById('disclaimer-email');
            const phone = document.getElementById('disclaimer-phone');
            
            if (email && email.value || phone && phone.value) {
                submitDisclaimerLead(email ? email.value : '', phone ? phone.value : '');
            }
            
            localStorage.setItem('disclaimer_accepted', 'true');
            overlay.classList.remove('active');
        });
    }
    
    // Exit button
    const exitBtn = document.getElementById('disclaimer-exit');
    if (exitBtn) {
        exitBtn.addEventListener('click', () => {
            window.location.href = 'https://www.google.com';
        });
    }
}

function submitDisclaimerLead(email, phone) {
    const formData = new FormData();
    formData.append('action', 'disclaimer_lead');
    formData.append('email', email);
    formData.append('phone', phone);
    
    fetch('includes/ajax-handler.php', {
        method: 'POST',
        body: formData
    }).catch(err => console.log('Lead submission error'));
}

// =====================================================
// ANIMATED COUNTERS
// =====================================================
function initCounters() {
    const counters = document.querySelectorAll('.stat-number');
    if (!counters.length) return;
    
    const observerOptions = {
        threshold: 0.5
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    counters.forEach(counter => observer.observe(counter));
}

function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-target'));
    const suffix = element.getAttribute('data-suffix') || '';
    const duration = 2000;
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current) + suffix;
    }, 16);
}

// =====================================================
// CONTACT FORM
// =====================================================
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;
        
        const formData = new FormData(form);
        formData.append('action', 'contact_form');
        
        try {
            const response = await fetch('includes/ajax-handler.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            
            if (data.success) {
                showNotification('Message sent successfully! We will get back to you soon.', 'success');
                form.reset();
            } else {
                showNotification(data.message || 'Something went wrong. Please try again.', 'error');
            }
        } catch (error) {
            showNotification('Network error. Please try again.', 'error');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

// =====================================================
// CONSULTATION FORM
// =====================================================
function initConsultationForm() {
    const form = document.getElementById('consultation-form');
    if (!form) return;
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Booking...';
        submitBtn.disabled = true;
        
        const formData = new FormData(form);
        formData.append('action', 'consultation');
        
        try {
            const response = await fetch('includes/ajax-handler.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            
            if (data.success) {
                showNotification('Consultation booked! We will confirm your appointment shortly.', 'success');
                form.reset();
            } else {
                showNotification(data.message || 'Something went wrong. Please try again.', 'error');
            }
        } catch (error) {
            showNotification('Network error. Please try again.', 'error');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

// =====================================================
// SMOOTH SCROLL
// =====================================================
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offset = 80;
                const position = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top: position, behavior: 'smooth' });
            }
        });
    });
}

// =====================================================
// AOS (Animate on Scroll) - Simple Implementation
// =====================================================
function initAOS() {
    const elements = document.querySelectorAll('[data-aos]');
    if (!elements.length) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    elements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

// Add aos-animate styles
document.addEventListener('DOMContentLoaded', () => {
    const style = document.createElement('style');
    style.textContent = '.aos-animate { opacity: 1 !important; transform: translateY(0) !important; }';
    document.head.appendChild(style);
});

// =====================================================
// NOTIFICATION
// =====================================================
function showNotification(message, type = 'success') {
    // Remove existing notifications
    document.querySelectorAll('.notification').forEach(n => n.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    Object.assign(notification.style, {
        position: 'fixed',
        top: '24px',
        right: '24px',
        zIndex: '10000',
        padding: '16px 24px',
        borderRadius: '12px',
        background: type === 'success' ? '#d1fae5' : '#fee2e2',
        color: type === 'success' ? '#065f46' : '#991b1b',
        fontSize: '14px',
        fontWeight: '500',
        boxShadow: '0 4px 20px rgba(0,0,0,0.1)',
        display: 'flex',
        alignItems: 'center',
        gap: '12px',
        animation: 'slideIn 0.3s ease'
    });
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Animation keyframes
const animStyles = document.createElement('style');
animStyles.textContent = `
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
`;
document.head.appendChild(animStyles);
