<?php
/**
 * AJAX Handler for form submissions
 * Advocate Website
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'contact_form':
        handleContactForm();
        break;
    case 'consultation':
        handleConsultation();
        break;
    case 'disclaimer_lead':
        handleDisclaimerLead();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function handleContactForm() {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $caseType = sanitizeInput($_POST['case_type'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        return;
    }
    
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO contact_leads (name, email, phone, case_type, message, source, ip_address) VALUES (?, ?, ?, ?, ?, 'contact_form', ?)");
        $stmt->execute([$name, $email, $phone, $caseType, $message, $_SERVER['REMOTE_ADDR'] ?? '']);
        
        echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
    } catch (Exception $e) {
        error_log("Contact form error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Server error. Please try again.']);
    }
}

function handleConsultation() {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $date = sanitizeInput($_POST['date'] ?? '');
    $time = sanitizeInput($_POST['time'] ?? '');
    $caseType = sanitizeInput($_POST['case_type'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        return;
    }
    
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO consultations (name, email, phone, preferred_date, preferred_time, case_type, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $date ?: null, $time ?: null, $caseType, $message, $_SERVER['REMOTE_ADDR'] ?? '']);
        
        echo json_encode(['success' => true, 'message' => 'Consultation booked successfully!']);
    } catch (Exception $e) {
        error_log("Consultation error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Server error. Please try again.']);
    }
}

function handleDisclaimerLead() {
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    
    if (empty($email) && empty($phone)) {
        echo json_encode(['success' => true]);
        return;
    }
    
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO contact_leads (name, email, phone, source, ip_address) VALUES ('Visitor', ?, ?, 'disclaimer_popup', ?)");
        $stmt->execute([$email, $phone, $_SERVER['REMOTE_ADDR'] ?? '']);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        error_log("Disclaimer lead error: " . $e->getMessage());
        echo json_encode(['success' => false]);
    }
}
