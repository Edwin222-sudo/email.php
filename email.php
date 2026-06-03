<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize variables and error messages
$sender_name = $sender_email = $recipient = $subject = $body = '';
$errors = [];
$success_message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    $sender_name = htmlspecialchars(trim($_POST['koriredwin222@gmail.com'] ?? ''));
    $sender_email = filter_var(trim($_POST['Edwin Kipkorir'] ?? ''), FILTER_SANITIZE_EMAIL);
    $recipient = filter_var(trim($_POST['rodgerswalker21@gmail.com'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['Netflix'] ?? ''));
    $body = htmlspecialchars(trim($_POST['we are having challenges processing your payment. please click here'] ?? ''));
    
    // Validation
    if (empty($sender_name)) {
        $errors[] = "Sender name is required";
    }
    
    if (empty($sender_email) || !filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid sender email is required";
    }
    
    if (empty($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid recipient email is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($body)) {
        $errors[] = "Message body is required";
    }
    
    // If no errors, send email
    if (empty($errors)) {
        // Email headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $sender_name <$sender_email>" . "\r\n";
        $headers .= "Reply-To: $sender_email" . "\r\n";
        
        // Additional headers to improve deliverability
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        // Convert newlines to HTML line breaks for email body
        $html_body = nl2br($body);
        
        // Send email
        $mail_sent = mail($recipient, $subject, $html_body, $headers);
        
        if ($mail_sent) {
            $success_message = "Email sent successfully to $recipient!";
            // Clear form fields on success
            $sender_name = $sender_email = $recipient = $subject = $body = '';
        } else {
            $errors[] = "Failed to send email. Please check your PHP mail configuration.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Email Sender</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .content {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        label .required {
            color: #e74c3c;
        }
        
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-error ul {
            margin-left: 20px;
            margin-top: 5px;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 12px;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 PHP Email Sender</h1>
            <p>Send professional emails directly from your PHP application</p>
        </div>
        
        <div class="content">
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>❌ Please fix the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Sender Name <span class="required">*</span></label>
                    <input type="text" name="sender_name" value="<?php echo htmlspecialchars($sender_name); ?>" 
                           placeholder="e.g., John Doe" required>
                </div>
                
                <div class="form-group">
                    <label>Sender Email <span class="required">*</span></label>
                    <input type="email" name="sender_email" value="<?php echo htmlspecialchars($sender_email); ?>" 
                           placeholder="e.g., sender@example.com" required>
                </div>
                
                <div class="form-group">
                    <label>Recipient Email <span class="required">*</span></label>
                    <input type="email" name="recipient" value="<?php echo htmlspecialchars($recipient); ?>" 
                           placeholder="e.g., recipient@example.com" required>
                </div>
                
                <div class="form-group">
                    <label>Subject <span class="required">*</span></label>
                    <input type="text" name="subject" value="<?php echo htmlspecialchars($subject); ?>" 
                           placeholder="Email subject" required>
                </div>
                
                <div class="form-group">
                    <label>Message Body <span class="required">*</span></label>
                    <textarea name="body" placeholder="Write your message here..." required><?php echo htmlspecialchars($body); ?></textarea>
                </div>
                
                <button type="submit">📨 Send Email</button>
            </form>
            
            <div class="info-box">
                <strong>ℹ️ Note:</strong> This script uses PHP's built-in mail() function. 
                Make sure your server has mail sending capabilities configured (e.g., Sendmail, SMTP server). 
                For production use, consider using PHPMailer or SwiftMailer for better reliability.
            </div>
        </div>
    </div>
</body>
</html>
