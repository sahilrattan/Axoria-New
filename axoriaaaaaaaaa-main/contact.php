<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "Contact Us";
include 'includes/header.php';

$message_sent = false;
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        // Check if table exists, if not create it (safe fallback but user will run query manually too)
        $create_table = "CREATE TABLE IF NOT EXISTS contact_submissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        mysqli_query($conn, $create_table);

        $query = "INSERT INTO contact_submissions (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
        if (mysqli_query($conn, $query)) {
            $message_sent = true;
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    } else {
        $error_message = "All fields are required.";
    }
}
?>

<style>
    .contact-wrapper {
        padding: 80px 10%;
        background: var(--bg-main);
        min-height: 80vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .contact-header {
        text-align: center;
        margin-bottom: 50px;
        max-width: 700px;
    }
    .contact-header h2 {
        font-size: 3rem;
        margin-bottom: 20px;
        color: var(--primary);
        font-weight: 800;
    }
    .contact-header p {
        color: var(--text-muted);
        font-size: 1.1rem;
    }
    .contact-container {
        background: var(--white);
        padding: 50px;
        border-radius: 30px;
        box-shadow: var(--shadow-md);
        width: 100%;
        max-width: 1000px;
    }
    .contact-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    .full-width {
        grid-column: span 2;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--primary);
    }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 15px 20px;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 12px;
        outline: none;
        transition: var(--transition);
        font-family: inherit;
        font-size: 1rem;
        background: #f8f9fa;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: var(--accent);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
    }
    .submit-btn-container {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    .submit-btn {
        width: 100%;
        max-width: 300px;
        padding: 18px;
        background: var(--primary);
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-size: 1rem;
    }
    .submit-btn:hover {
        background: var(--accent);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
    }
    .alert {
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 15px;
        animation: slideDown 0.5s ease-out;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .alert-success {
        background: #e7f4e8;
        color: #1e4620;
        border: 1px solid #c3e6cb;
    }
    .alert-danger {
        background: #fdf2f2;
        color: #9b1c1c;
        border: 1px solid #fbd5d5;
    }

    @media (max-width: 768px) {
        .contact-form-grid {
            grid-template-columns: 1fr;
        }
        .full-width {
            grid-column: span 1;
        }
        .contact-container {
            padding: 30px;
        }
        .contact-header h2 {
            font-size: 2.2rem;
        }
    }
</style>

<div class="contact-wrapper">
    <div class="contact-header reveal">
        <h2>Get in Touch <span style="color: var(--accent);">With Us</span></h2>
        <p>Have questions about our premium accessories? Fill out the form below and our team will get back to you shortly.</p>
    </div>

    <div class="contact-container reveal">
        <?php if ($message_sent): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> 
                <span>Thank you for contacting us! We'll get back to you shortly.</span>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> 
                <span><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <form action="contact.php" method="POST">
            <div class="contact-form-grid">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required>
                </div>
                <div class="form-group full-width">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="What is this regarding?" required>
                </div>
                <div class="form-group full-width">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Tell us how we can help..." required></textarea>
                </div>
            </div>
            <div class="submit-btn-container">
                <button type="submit" class="submit-btn" name="submit_contact">Send Message</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
