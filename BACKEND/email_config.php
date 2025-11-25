<?php
// vendor is outside the BACKEND folder → go one level up
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ===============================================
// Everything else stays exactly the same
// ===============================================
class EmailSender {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupEmail();
    }
    
    private function setupEmail() {
        try {
            $this->mail->isSMTP();
            $this->mail->Host       = 'smtp.gmail.com';
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = 'gendersmart01@gmail.com';
            $this->mail->Password   = 'unzhocvxhnhkjwlq';
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = 587;
            
            $this->mail->setFrom('gendersmart01@gmail.com', 'GenderSmart Faculty Portal');
            $this->mail->isHTML(true);
            $this->mail->SMTPDebug = 0;          // change to 2 only if you need to debug
            
        } catch (Exception $e) {
            error_log("Email config error: " . $e->getMessage());
        }
    }
    
    public function sendFacultyCredentials($facultyEmail, $facultyName, $facultyId, $password) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($facultyEmail, $facultyName);
            $this->mail->Subject = 'Your Faculty Account Credentials - GenderSmart';
            $this->mail->Body    = $this->getEmailTemplate($facultyName, $facultyId, $password);
            $this->mail->AltBody = $this->getPlainTextTemplate($facultyName, $facultyId, $password);
            
            $this->mail->send();
            error_log("Email successfully sent to: $facultyEmail");
            return true;
            
        } catch (Exception $e) {
            error_log("Email failed to $facultyEmail: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    private function getEmailTemplate($name, $facultyId, $password) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 0 auto; background: #ffffff; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; background: #f9f9f9; }
                .credentials { background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; padding: 20px; }
                .important { color: #e74c3c; font-weight: bold; background: #ffeaa7; padding: 10px; border-radius: 5px; margin: 15px 0; }
                .password { font-family: monospace; font-size: 18px; background: #2d3436; color: #fff; padding: 10px; border-radius: 5px; text-align: center; margin: 10px 0; }
                .button { display: inline-block; background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>GenderSmart Faculty Portal</h1>
                    <p>Your Faculty Account is Ready!</p>
                </div>
                <div class='content'>
                    <h2>Hello {$name},</h2>
                    <p>Your faculty account has been successfully created. Below are your login credentials:</p>
                    
                    <div class='credentials'>
                        <h3>Login Credentials</h3>
                        <p><strong>Faculty ID:</strong> {$facultyId}</p>
                        <p><strong>Password:</strong></p>
                        <div class='password'>{$password}</div>
                    </div>
                    
                    <p><strong>Login URL:</strong></p>
                    <a href='http://your-domain-here.com/faculty_login.php' class='button'>Access Faculty Portal</a>
                    
                    <div class='important'>
                        <p><strong>Important Security Notice:</strong></p>
                        <ul>
                            <li>Keep your credentials secure and confidential</li>
                            <li>Change your password after first login</li>
                            <li>Do not share your password with anyone</li>
                            <li>This is an automated message - do not reply</li>
                        </ul>
                    </div>
                    
                    <p>If you have any questions or need assistance, please contact the system administrator.</p>
                    
                    <p>Best regards,<br>
                    <strong>GenderSmart Administration Team</strong></p>
                </div>
                <div class='footer'>
                    <p>This is an automated message. Please do not reply to this email.</p>
                    <p>© 2025 GenderSmart. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getPlainTextTemplate($name, $facultyId, $password) {
        return "
GenderSmart Faculty Portal - Account Credentials

Hello {$name},

Your faculty account has been successfully created.

LOGIN CREDENTIALS:
Faculty ID: {$facultyId}
Password: {$password}

Login URL: http://your-domain-here.com/faculty_login.php

IMPORTANT:
• Change your password immediately after logging in
• Never share your credentials
• This is an automated message

Best regards,
GenderSmart Administration Team
        ";
    }
}
?>