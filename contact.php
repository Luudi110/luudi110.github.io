<?php
/**
 * KONTAKTFORMULAR BACKEND
 * Håndterer form submission, validering og email sending
 * 
 * @author Luudi_110
 */

// Start session hvis nødvendigt
session_start();

// Konfiguration
$config = [
    'recipient_email' => 'kontakt@luudi110.dk', // SKIFT TIL DIN EMAIL
    'site_name' => 'Luudi_110 Portfolio',
    'redirect_delay' => 2, // Sekunder før redirect
    'enable_rate_limiting' => true,
    'max_attempts' => 3, // Max submissions per time period
    'time_window' => 3600 // Time window i sekunder (1 time)
];

// Error reporting (slå fra i produktion)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Sæt til 0 i produktion

// Tjek om formularen er submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ========================================
// RATE LIMITING (Spam beskyttelse)
// ========================================

if ($config['enable_rate_limiting']) {
    if (!isset($_SESSION['form_attempts'])) {
        $_SESSION['form_attempts'] = [];
    }
    
    // Fjern gamle attempts
    $current_time = time();
    $_SESSION['form_attempts'] = array_filter($_SESSION['form_attempts'], function($timestamp) use ($current_time, $config) {
        return ($current_time - $timestamp) < $config['time_window'];
    });
    
    // Tjek om rate limit er nået
    if (count($_SESSION['form_attempts']) >= $config['max_attempts']) {
        redirectWithMessage('error', 'Du har sendt for mange beskeder. Prøv igen senere.');
    }
    
    // Tilføj nuværende attempt
    $_SESSION['form_attempts'][] = $current_time;
}

// ========================================
// MODTAG OG SANITIZE INPUT
// ========================================

$name = sanitizeInput($_POST['name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$subject = sanitizeInput($_POST['subject'] ?? '');
$message = sanitizeInput($_POST['message'] ?? '');

// ========================================
// VALIDERING
// ========================================

$errors = [];

// Valider navn
if (empty($name)) {
    $errors[] = 'Navn er påkrævet';
} elseif (strlen($name) < 2) {
    $errors[] = 'Navn skal være mindst 2 tegn';
} elseif (strlen($name) > 100) {
    $errors[] = 'Navn må max være 100 tegn';
}

// Valider email
if (empty($email)) {
    $errors[] = 'Email er påkrævet';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Ugyldig email adresse';
}

// Valider emne
if (empty($subject)) {
    $errors[] = 'Emne er påkrævet';
} elseif (strlen($subject) < 3) {
    $errors[] = 'Emne skal være mindst 3 tegn';
} elseif (strlen($subject) > 200) {
    $errors[] = 'Emne må max være 200 tegn';
}

// Valider besked
if (empty($message)) {
    $errors[] = 'Besked er påkrævet';
} elseif (strlen($message) < 10) {
    $errors[] = 'Besked skal være mindst 10 tegn';
} elseif (strlen($message) > 5000) {
    $errors[] = 'Besked må max være 5000 tegn';
}

// Spam tjek - simpel honeypot eller keyword check
if (detectSpam($message)) {
    $errors[] = 'Din besked blev markeret som spam';
}

// Hvis der er valideringsfejl, redirect tilbage med fejl
if (!empty($errors)) {
    redirectWithMessage('error', implode('. ', $errors));
}

// ========================================
// SEND EMAIL
// ========================================

try {
    $emailSent = sendEmail($name, $email, $subject, $message, $config);
    
    if ($emailSent) {
        // Log succesfuld submission (valgfrit)
        logSubmission($name, $email, true);
        
        redirectWithMessage('success', 'Tak for din besked! Jeg vender tilbage hurtigst muligt.');
    } else {
        throw new Exception('Email kunne ikke sendes');
    }
} catch (Exception $e) {
    // Log fejl (valgfrit)
    logSubmission($name, $email, false, $e->getMessage());
    
    redirectWithMessage('error', 'Der opstod en fejl ved afsendelse. Prøv venligst igen.');
}

// ========================================
// HJÆLPEFUNKTIONER
// ========================================

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Simpel spam detection
 */
function detectSpam($message) {
    // Liste over spam keywords
    $spamKeywords = [
        'viagra', 'cialis', 'casino', 'lottery', 'winner',
        'click here', 'buy now', 'limited time', 'act now'
    ];
    
    $messageLower = strtolower($message);
    
    foreach ($spamKeywords as $keyword) {
        if (strpos($messageLower, $keyword) !== false) {
            return true;
        }
    }
    
    // Tjek for for mange links
    if (substr_count($message, 'http') > 3) {
        return true;
    }
    
    return false;
}

/**
 * Send email
 */
function sendEmail($name, $email, $subject, $message, $config) {
    // Email headers
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . $config['site_name'] . ' <noreply@' . $_SERVER['HTTP_HOST'] . '>';
    $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    $headers[] = 'X-Mailer: PHP/' . phpversion();
    
    // Email subject med prefix
    $emailSubject = '[' . $config['site_name'] . '] ' . $subject;
    
    // Email body (HTML format)
    $emailBody = buildEmailTemplate($name, $email, $subject, $message, $config);
    
    // Send email
    return mail(
        $config['recipient_email'],
        $emailSubject,
        $emailBody,
        implode("\r\n", $headers)
    );
}

/**
 * Build HTML email template
 */
function buildEmailTemplate($name, $email, $subject, $message, $config) {
    $template = '
    <!DOCTYPE html>
    <html lang="da">
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                background-color: #f4f4f4;
                margin: 0;
                padding: 0;
            }
            .container {
                max-width: 600px;
                margin: 20px auto;
                background: #ffffff;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .header {
                background: linear-gradient(135deg, #00d4ff 0%, #0066ff 100%);
                color: #ffffff;
                padding: 30px;
                text-align: center;
            }
            .header h1 {
                margin: 0;
                font-size: 24px;
            }
            .content {
                padding: 30px;
            }
            .field {
                margin-bottom: 20px;
                padding-bottom: 20px;
                border-bottom: 1px solid #e0e0e0;
            }
            .field:last-child {
                border-bottom: none;
            }
            .field-label {
                font-weight: bold;
                color: #0066ff;
                margin-bottom: 5px;
            }
            .field-value {
                color: #333;
            }
            .message-box {
                background-color: #f9f9f9;
                padding: 15px;
                border-left: 4px solid #00d4ff;
                border-radius: 4px;
            }
            .footer {
                background-color: #f4f4f4;
                padding: 20px;
                text-align: center;
                font-size: 12px;
                color: #666;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>📧 Ny Besked fra Portfolio</h1>
            </div>
            <div class="content">
                <p>Du har modtaget en ny besked fra din portfolio kontaktformular.</p>
                
                <div class="field">
                    <div class="field-label">👤 Navn:</div>
                    <div class="field-value">' . htmlspecialchars($name) . '</div>
                </div>
                
                <div class="field">
                    <div class="field-label">📧 Email:</div>
                    <div class="field-value"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></div>
                </div>
                
                <div class="field">
                    <div class="field-label">📋 Emne:</div>
                    <div class="field-value">' . htmlspecialchars($subject) . '</div>
                </div>
                
                <div class="field">
                    <div class="field-label">💬 Besked:</div>
                    <div class="message-box">' . nl2br(htmlspecialchars($message)) . '</div>
                </div>
                
                <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
                    <strong>Svar på denne email</strong> for at kontakte afsenderen direkte.
                </p>
            </div>
            <div class="footer">
                <p>Denne email blev sendt fra ' . $config['site_name'] . '</p>
                <p>Modtaget: ' . date('d/m/Y H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    return $template;
}

/**
 * Log submission (valgfri - til debugging)
 */
function logSubmission($name, $email, $success, $error = '') {
    $logFile = __DIR__ . '/logs/contact_log.txt';
    
    // Opret logs folder hvis den ikke findes
    if (!file_exists(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }
    
    $logEntry = sprintf(
        "[%s] %s - Name: %s, Email: %s, Status: %s %s\n",
        date('Y-m-d H:i:s'),
        $_SERVER['REMOTE_ADDR'] ?? 'Unknown IP',
        $name,
        $email,
        $success ? 'SUCCESS' : 'FAILED',
        $error ? "- Error: $error" : ''
    );
    
    // Skriv til log fil
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Redirect med besked
 */
function redirectWithMessage($status, $message) {
    // Du kan bruge sessions til at bevare beskeden
    $_SESSION['contact_message'] = [
        'status' => $status,
        'text' => $message
    ];
    
    // Redirect til index.php med status parameter
    header('Location: index.php?status=' . $status . '#contact');
    exit;
}

?>
