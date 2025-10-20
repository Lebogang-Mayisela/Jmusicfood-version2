<?php
// send-email.php

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set response header
header('Content-Type: application/json');

// Configuration - UPDATE THESE VALUES
$to_email = "info@jmusicfood.co.za"; // Your email address
$from_email = "noreply@jmusicfood.co.za"; // Your domain email
$subject_prefix = "New Contact Form Submission - Jmusicfood";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input data
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $event_type = sanitize_input($_POST['event_type'] ?? 'Not specified');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // Check for errors
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please fix the following errors: ' . implode(', ', $errors)
        ]);
        exit;
    }
    
    // Spam protection - simple honeypot check
    if (!empty($_POST['website'])) {
        // Honeypot field filled - likely spam
        echo json_encode([
            'success' => false,
            'message' => 'Spam detected'
        ]);
        exit;
    }
    
    // Build email subject
    $subject = $subject_prefix . " - " . $event_type;
    
    // Build HTML email body
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1a1a1a; color: #D4AF37; padding: 20px; text-align: center; }
            .content { background: #f8f8f8; padding: 30px; }
            .field { margin-bottom: 20px; }
            .label { font-weight: bold; color: #1a1a1a; }
            .value { color: #666; margin-top: 5px; }
            .footer { text-align: center; padding: 20px; color: #999; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>JMUSICFOOD</h1>
                <p>New Contact Form Submission</p>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='label'>Name:</div>
                    <div class='value'>" . htmlspecialchars($name) . "</div>
                </div>
                
                <div class='field'>
                    <div class='label'>Email:</div>
                    <div class='value'>" . htmlspecialchars($email) . "</div>
                </div>
                
                <div class='field'>
                    <div class='label'>Phone:</div>
                    <div class='value'>" . htmlspecialchars($phone) . "</div>
                </div>
                
                <div class='field'>
                    <div class='label'>Event Type:</div>
                    <div class='value'>" . htmlspecialchars($event_type) . "</div>
                </div>
                
                <div class='field'>
                    <div class='label'>Message:</div>
                    <div class='value'>" . nl2br(htmlspecialchars($message)) . "</div>
                </div>
                
                <div class='field'>
                    <div class='label'>Submitted:</div>
                    <div class='value'>" . date('F j, Y, g:i a') . "</div>
                </div>
            </div>
            <div class='footer'>
                <p>This email was sent from the Jmusicfood contact form</p>
                <p>www.jmusicfood.co.za</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Plain text version for email clients that don't support HTML
    $plain_text_body = "
New Contact Form Submission - Jmusicfood

Name: $name
Email: $email
Phone: $phone
Event Type: $event_type

Message:
$message

Submitted: " . date('F j, Y, g:i a') . "
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . $from_email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Send email
    $mail_sent = mail($to_email, $subject, $email_body, $headers);
    
    if ($mail_sent) {
        // Success response
        echo json_encode([
            'success' => true,
            'message' => 'Thank you! Your message has been sent successfully. We will contact you shortly.'
        ]);
        
        // Optional: Send auto-reply to customer
        send_auto_reply($email, $name);
        
    } else {
        // Error response
        echo json_encode([
            'success' => false,
            'message' => 'Sorry, there was an error sending your message. Please try again or contact us directly via WhatsApp.'
        ]);
    }
    
} else {
    // Not a POST request
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to send auto-reply to customer
function send_auto_reply($customer_email, $customer_name) {
    $subject = "Thank you for contacting Jmusicfood";
    $from_email = "info@jmusicfood.co.za";
    
    $auto_reply_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1a1a1a; color: #D4AF37; padding: 30px; text-align: center; }
            .content { background: #f8f8f8; padding: 30px; }
            .signature { margin-top: 30px; border-top: 2px solid #D4AF37; padding-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>JMUSICFOOD</h1>
                <p style='font-size: 18px;'>Luxury. Rhythm. Taste.</p>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($customer_name) . ",</p>
                
                <p>Thank you for contacting Jmusicfood! We have received your message and our team will review it shortly.</p>
                
                <p>We pride ourselves on providing exceptional service and will get back to you within 24 hours during business days.</p>
                
                <p>In the meantime, feel free to:</p>
                <ul>
                    <li>Browse our gallery at www.jmusicfood.co.za</li>
                    <li>Chat with us on WhatsApp for immediate assistance</li>
                    <li>Follow us on social media for inspiration</li>
                </ul>
                
                <div class='signature'>
                    <p><strong>The Jmusicfood Team</strong></p>
                    <p>📧 info@jmusicfood.co.za<br>
                    📱 WhatsApp: +27 67 317 9075<br>
                    🌐 www.jmusicfood.co.za</p>
                    <p style='font-style: italic; color: #D4AF37;'>Where sound meets flavour</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . $from_email . "\r\n";
    
    mail($customer_email, $subject, $auto_reply_body, $headers);
}
?>