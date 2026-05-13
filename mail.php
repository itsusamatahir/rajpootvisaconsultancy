<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // -----------------------------
    // Sanitize inputs
    // -----------------------------
    $name    = trim(filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING));
    $email   = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $phone   = trim(filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING));
    $subject = trim(filter_var($_POST['subject'] ?? '', FILTER_SANITIZE_STRING));
    $message = trim($_POST['message'] ?? '');

    // -----------------------------
    // Validate inputs
    // -----------------------------
    if (empty($name) || empty($email) || empty($message)) {
        exit("Please fill all required fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Invalid email address.");
    }

    if (!empty($phone) && !preg_match('/^[0-9+\-\s()]+$/', $phone)) {
        exit("Invalid phone number.");
    }

    // -----------------------------
    // ADMIN EMAIL
    // -----------------------------
    $to_admin = "info@rajpootvisaconsultancy.com";
    $admin_subject = "New Contact Form Submission";

    $admin_message  = "New contact form message received:\n\n";
    $admin_message .= "Name: $name\n";
    $admin_message .= "Email: $email\n";
    $admin_message .= "Phone: $phone\n";
    $admin_message .= "Subject: $subject\n\n";
    $admin_message .= "Message:\n$message\n";

    $admin_headers  = "From: Rajpoot Visa Consultancy <info@rajpootvisaconsultancy.com>\r\n";
    $admin_headers .= "Reply-To: $email\r\n";
    $admin_headers .= "MIME-Version: 1.0\r\n";
    $admin_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $additional_parameters = "-f info@rajpootvisaconsultancy.com";

    if (!mail($to_admin, $admin_subject, $admin_message, $admin_headers, $additional_parameters)) {
        exit("Failed to send message. Please try again later.");
    }

    // -----------------------------
    // AUTO-REPLY EMAIL (IMAGE + PDF)
    // -----------------------------
    $auto_subject = "Thank You for Contacting Rajpoot Visa-Consultancy & Tourism Tour Operator";

    // Attachment paths
    $image_path = 'assets/message_image.png';
    $pdf_path   = 'assets/RVC.pdf';

    if (!file_exists($image_path) || !file_exists($pdf_path)) {
        exit("Attachment file not found.");
    }

    // Image data
    $image_name = basename($image_path);
    $image_type = mime_content_type($image_path);
    $image_data = chunk_split(base64_encode(file_get_contents($image_path)));

    // PDF data
    $pdf_name = basename($pdf_path);
    $pdf_type = mime_content_type($pdf_path);
    $pdf_data = chunk_split(base64_encode(file_get_contents($pdf_path)));

    // MIME boundary
    $boundary = md5(time());

    // Headers
    $auto_headers  = "From: Rajpoot Visa Consultancy <info@rajpootvisaconsultancy.com>\r\n";
    $auto_headers .= "Reply-To: info@rajpootvisaconsultancy.com\r\n";
    $auto_headers .= "MIME-Version: 1.0\r\n";
    $auto_headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

    // Message body
    $auto_message  = "--$boundary\r\n";
    $auto_message .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $auto_message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";

    $auto_message .= "Dear Sir/Madam,\n\n";
    $auto_message .= "Thank you for reaching out to Rajpoot Visa-Consultancy & Tourism Tour Operator. ";
    $auto_message .= "We would like to confirm that we have successfully received your message along with your contact details. ";
    $auto_message .= "Our team has carefully noted your inquiry and one of our representatives will contact you within the next 24 hours to assist you further.\n\n";
    $auto_message .= "In the meantime, we encourage you to review our Business Profile attached with this email to learn more about our services and professional expertise.\n\n";
    $auto_message .= "We truly appreciate your interest and trust in our consultancy. Should you require any urgent assistance, please feel free to reply to this email or contact us directly.\n\n";
    $auto_message .= "We look forward to assisting you soon.\n\n";
    $auto_message .= "Warm regards,\n\n";
    $auto_message .= "Rajpoot Visa-Consultancy & Tourism Tour Operator\n";
    $auto_message .= "Office No.8-9, Ground Floor, Madina Plaza,\n";
    $auto_message .= "Supter Town, Walton Road, Lahore Cantt.\n\n";
    $auto_message .= "T. +92 (0) 42 36413039\n";
    $auto_message .= "M. +92 (0) 321 8429308\n";
    $auto_message .= "E-Mail: info@rajpootvisaconsultancy.com\n";
    $auto_message .= "E-Mail: rajpoot.visaconsultancy@gmail.com\n";
    $auto_message .= "Website: www.rajpootvisaconsultancy.com\n\n";

    // -----------------------------
    // IMAGE ATTACHMENT
    // -----------------------------
    $auto_message .= "--$boundary\r\n";
    $auto_message .= "Content-Type: $image_type; name=\"$image_name\"\r\n";
    $auto_message .= "Content-Transfer-Encoding: base64\r\n";
    $auto_message .= "Content-Disposition: attachment; filename=\"$image_name\"\r\n\r\n";
    $auto_message .= $image_data . "\r\n";

    // -----------------------------
    // PDF ATTACHMENT
    // -----------------------------
    $auto_message .= "--$boundary\r\n";
    $auto_message .= "Content-Type: $pdf_type; name=\"$pdf_name\"\r\n";
    $auto_message .= "Content-Transfer-Encoding: base64\r\n";
    $auto_message .= "Content-Disposition: attachment; filename=\"$pdf_name\"\r\n\r\n";
    $auto_message .= $pdf_data . "\r\n";

    // End boundary
    $auto_message .= "--$boundary--";

    // Send auto-reply
    mail($email, $auto_subject, $auto_message, $auto_headers, $additional_parameters);

    echo "Message sent successfully. Please check your email.";
}
?>
