<?php get_header(); ?>

<div style="text-align:center; margin-top:40px;">
    <h1>Contact Us</h1>
    <p>We usually respond within 24 hours.</p>
</div>

<?php
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);

    if ($name && $email && $subject && $message) {

        $to = get_option('admin_email');
        $headers = "From: $name <$email>";

        $body = "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message";

        if (wp_mail($to, $subject, $body, $headers)) {
            $success = "Message sent successfully!";
        } else {
            $error = "Failed to send message. Try again.";
        }

    } else {
        $error = "All fields are required.";
    }
}
?>

<div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap; margin-top:30px;">

    <!-- INFO -->
    <div style="background:white; padding:20px; border-radius:10px; width:250px;">
        <h3>Contact Info</h3>
        <p>📍 Online Service</p>
        <p>📞 +251 900 000 000</p>
        <p>✉️ admin@example.com</p>
        <p>🕒 Mon - Fri: 9AM - 5PM</p>
    </div>

    <!-- FORM -->
    <form method="post" style="display:flex; flex-direction:column; width:300px; gap:10px; background:white; padding:20px; border-radius:10px;">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>

        <?php if ($success): ?>
            <p style="color:green;"><?php echo $success; ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
    </form>

</div>

<?php get_footer(); ?>