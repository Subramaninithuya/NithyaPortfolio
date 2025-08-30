<?php
// Check if the form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and retrieve form data
    // htmlspecialchars() converts special characters to HTML entities to prevent XSS attacks.
    // trim() removes whitespace from the beginning and end of a string.
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Your email address where you want to receive messages
    $to = "nithyalaxmi07@gmail.com"; // <<-- **CHANGE THIS TO YOUR ACTUAL EMAIL ADDRESS**

    // Subject for the email you will receive
    $subject = "New Contact Form Submission from " . $name;

    // Construct the email body
    $email_body = "Name: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n\n";
    $email_body .= "Message:\n" . $message . "\n";

    // Headers for the email
    // 'From:' sets the sender's email. It's good practice to set it to an email on your domain
    // or to a "no-reply" address, and use the user's email for 'Reply-To'.
    // 'Reply-To:' ensures that when you reply to the email, it goes back to the user's email address.
    $headers = "From: webmaster@yourdomain.com\r\n"; // <<-- **CHANGE THIS to a valid email on your domain or a "no-reply" address**
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-type: text/plain; charset=UTF-8\r\n"; // Ensure correct character encoding

    // Attempt to send the email
    if (mail($to, $subject, $email_body, $headers)) {
        // Email sent successfully. Redirect to a thank you page or display a success message.
        // It's generally better to redirect to prevent re-submission if the user refreshes.
        header("Location: thank_you.html"); // Create this HTML file for a nice confirmation.
        exit(); // Stop script execution after redirect
    } else {
        // Email failed to send. Display an error message.
        echo "<html><body><p style='text-align: center; padding: 20px; color: red;'>Oops! Something went wrong and your message could not be sent. Please try again later.</p>";
        echo "<p style='text-align: center;'><a href='contact.html'>Go Back</a></p></body></html>";
    }

} else {
    // If someone tries to access send_email.php directly without submitting the form
    echo "<html><body><p style='text-align: center; padding: 20px;'>Access Denied. Please submit the form via the contact page.</p>";
    echo "<p style='text-align: center;'><a href='contact.html'>Go to Contact Page</a></p></body></html>";
}
?>