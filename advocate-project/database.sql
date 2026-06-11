-- =====================================================
-- Advocate Website Database Schema
-- Production-Ready MySQL Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS advocate_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE advocate_website;

-- =====================================================
-- ADMINS TABLE
-- =====================================================
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
    failed_attempts INT DEFAULT 0,
    last_failed_attempt DATETIME DEFAULT NULL,
    lock_until DATETIME DEFAULT NULL,
    last_login DATETIME DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- WEBSITE SETTINGS TABLE
-- =====================================================
CREATE TABLE website_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('text', 'textarea', 'image', 'json') DEFAULT 'text',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- STORY CATEGORIES TABLE
-- =====================================================
CREATE TABLE story_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- STORIES TABLE
-- =====================================================
CREATE TABLE stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL UNIQUE,
    category_id INT DEFAULT NULL,
    author VARCHAR(100) DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    meta_title VARCHAR(255) DEFAULT NULL,
    meta_description TEXT,
    focus_keyword VARCHAR(100) DEFAULT NULL,
    status ENUM('draft', 'published', 'scheduled') DEFAULT 'draft',
    scheduled_at DATETIME DEFAULT NULL,
    views INT DEFAULT 0,
    unique_visitors INT DEFAULT 0,
    clicks INT DEFAULT 0,
    shares INT DEFAULT 0,
    avg_read_time DECIMAL(5,2) DEFAULT 0,
    published_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES story_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- STORY PAGES TABLE
-- =====================================================
CREATE TABLE story_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    story_id INT NOT NULL,
    page_order INT NOT NULL DEFAULT 0,
    heading VARCHAR(255) DEFAULT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    video VARCHAR(255) DEFAULT NULL,
    background_color VARCHAR(20) DEFAULT '#ffffff',
    background_image VARCHAR(255) DEFAULT NULL,
    cta_text VARCHAR(100) DEFAULT NULL,
    cta_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (story_id) REFERENCES stories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- BLOG CATEGORIES TABLE
-- =====================================================
CREATE TABLE blog_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- BLOGS TABLE
-- =====================================================
CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL UNIQUE,
    content LONGTEXT,
    excerpt TEXT,
    featured_image VARCHAR(255) DEFAULT NULL,
    category_id INT DEFAULT NULL,
    tags VARCHAR(500) DEFAULT NULL,
    author VARCHAR(100) DEFAULT NULL,
    meta_title VARCHAR(255) DEFAULT NULL,
    meta_description TEXT,
    focus_keyword VARCHAR(100) DEFAULT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    published_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES blog_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- CONTACT LEADS TABLE
-- =====================================================
CREATE TABLE contact_leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    case_type VARCHAR(100) DEFAULT NULL,
    message TEXT,
    source ENUM('contact_form', 'consultation', 'disclaimer_popup') DEFAULT 'contact_form',
    status ENUM('new', 'contacted', 'converted', 'closed') DEFAULT 'new',
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- CONSULTATIONS TABLE
-- =====================================================
CREATE TABLE consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    preferred_date DATE DEFAULT NULL,
    preferred_time TIME DEFAULT NULL,
    case_type VARCHAR(100) DEFAULT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- VISITORS TABLE
-- =====================================================
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    page_visited VARCHAR(500) DEFAULT NULL,
    referrer VARCHAR(500) DEFAULT NULL,
    country VARCHAR(100) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    device_type ENUM('desktop', 'tablet', 'mobile') DEFAULT 'desktop',
    browser VARCHAR(50) DEFAULT NULL,
    os VARCHAR(50) DEFAULT NULL,
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- ANALYTICS TABLE
-- =====================================================
CREATE TABLE analytics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entity_type ENUM('story', 'blog', 'page') NOT NULL,
    entity_id INT NOT NULL,
    event_type ENUM('view', 'click', 'share', 'cta_click') DEFAULT 'view',
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT,
    referrer VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TESTIMONIALS TABLE
-- =====================================================
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_designation VARCHAR(100) DEFAULT NULL,
    client_image VARCHAR(255) DEFAULT NULL,
    review TEXT NOT NULL,
    rating TINYINT DEFAULT 5,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- AUDIT LOGS TABLE
-- =====================================================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) DEFAULT NULL,
    entity_id INT DEFAULT NULL,
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- PRACTICE AREAS TABLE
-- =====================================================
CREATE TABLE practice_areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50) DEFAULT NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- DEFAULT DATA INSERTS
-- =====================================================

-- Default Admin (password: Admin@123)
INSERT INTO admins (username, email, password, full_name, role) VALUES
('admin', 'admin@advocatewebsite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'super_admin');

-- Default Website Settings
INSERT INTO website_settings (setting_key, setting_value, setting_type) VALUES
('firm_name', 'Advocate Law Firm', 'text'),
('logo', '', 'image'),
('address', '123 Legal Avenue, New Delhi, India - 110001', 'textarea'),
('phone', '+91 98765 43210', 'text'),
('email', 'contact@advocatelaw.com', 'text'),
('whatsapp', '+919876543210', 'text'),
('facebook', 'https://facebook.com/', 'text'),
('twitter', 'https://twitter.com/', 'text'),
('linkedin', 'https://linkedin.com/', 'text'),
('instagram', 'https://instagram.com/', 'text'),
('youtube', 'https://youtube.com/', 'text'),
('footer_content', 'Providing trusted legal services with integrity and excellence.', 'textarea'),
('google_analytics', '', 'textarea'),
('search_console', '', 'text'),
('advocate_name', 'Adv. Rajesh Kumar', 'text'),
('advocate_image', '', 'image'),
('advocate_bio', 'With over 15 years of experience in legal practice, Adv. Rajesh Kumar has successfully represented clients in complex civil, criminal, and corporate matters.', 'textarea'),
('advocate_experience', '15', 'text'),
('advocate_cases', '2500', 'text'),
('advocate_success_rate', '95', 'text'),
('advocate_satisfaction', '99', 'text');

-- Default Practice Areas
INSERT INTO practice_areas (title, slug, description, icon, display_order) VALUES
('Civil Law', 'civil-law', 'Comprehensive civil litigation services including property disputes, contract enforcement, and recovery suits.', 'fa-balance-scale', 1),
('Criminal Defense', 'criminal-defense', 'Strong criminal defense representation for bail matters, trials, and appeals in all courts.', 'fa-gavel', 2),
('Family Law', 'family-law', 'Sensitive handling of divorce, custody, maintenance, and domestic violence matters.', 'fa-users', 3),
('Property Law', 'property-law', 'Expert guidance on real estate transactions, title disputes, and property documentation.', 'fa-home', 4),
('Corporate Law', 'corporate-law', 'Business formation, compliance, mergers, and corporate governance advisory.', 'fa-building', 5),
('Consumer Law', 'consumer-law', 'Protection of consumer rights and representation before consumer forums.', 'fa-shield-alt', 6),
('Arbitration', 'arbitration', 'Alternative dispute resolution through arbitration and mediation proceedings.', 'fa-handshake', 7),
('Contract Law', 'contract-law', 'Drafting, review, and enforcement of commercial and personal contracts.', 'fa-file-contract', 8);

-- Default Story Categories
INSERT INTO story_categories (name, slug, description) VALUES
('Legal Tips', 'legal-tips', 'Quick legal tips and advice'),
('Case Studies', 'case-studies', 'Real case study breakdowns'),
('Know Your Rights', 'know-your-rights', 'Understanding your legal rights'),
('Property Guide', 'property-guide', 'Property law guides and tips');

-- Default Blog Categories
INSERT INTO blog_categories (name, slug, description) VALUES
('Legal News', 'legal-news', 'Latest legal news and updates'),
('Case Analysis', 'case-analysis', 'In-depth case analysis'),
('Legal Tips', 'legal-tips', 'Practical legal tips'),
('Property Law', 'property-law', 'Property law articles');

-- Default Testimonials
INSERT INTO testimonials (client_name, client_designation, review, rating, is_featured, display_order) VALUES
('Amit Sharma', 'Business Owner', 'Exceptional legal service. The team handled my property dispute with utmost professionalism and secured a favorable outcome.', 5, 1, 1),
('Priya Patel', 'IT Professional', 'Outstanding criminal defense representation. They were available 24/7 and fought relentlessly for justice.', 5, 1, 2),
('Rahul Verma', 'Entrepreneur', 'The corporate law expertise helped us navigate complex compliance issues smoothly. Highly recommended.', 5, 1, 3),
('Sunita Devi', 'Homemaker', 'Compassionate and effective handling of my family law matter. They made a difficult time much easier.', 5, 1, 4);
