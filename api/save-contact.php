<?php
require_once __DIR__ . '/../includes/functions.php';
verify_csrf();

try {
    $attachment = upload_file($_FILES['attachment'] ?? [], 'briefs', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp', 'mp4', 'webm', 'mov']);
    $designerId = (int) setting('default_designer_id', 1);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $projectType = trim($_POST['project_type'] ?? 'Project Inquiry');
    $description = trim($_POST['description'] ?? '');
    $budget = trim((string) ($_POST['budget'] ?? ''));
    $deadline = trim((string) ($_POST['deadline'] ?? ''));

    $stmt = db()->prepare('INSERT INTO jobs (client_name, client_email, designer_id, title, description, budget, deadline, attachment_url, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$name, $email, $designerId, $projectType, $description, (float) ($_POST['budget'] ?? 0), $_POST['deadline'] ?? null, $attachment, 'pending']);

    $toEmail = platform_email();
    $subject = 'New project brief from Hall-EL Omotayo website';
    $body = "A new project brief has been sent from the website.

"
        . "Name: {$name}
"
        . "Email: {$email}
"
        . "Project Type: {$projectType}
"
        . "Budget: {$budget}
"
        . "Deadline: {$deadline}

"
        . "Description:
{$description}

";

    if ($attachment) {
        $body .= "Attachment saved in website uploads: {$attachment}
";
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: Hall-EL Omotayo Website <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
    ];
    if ($email !== '') {
        $headers[] = 'Reply-To: ' . $email;
    }

    $mailSent = @mail($toEmail, $subject, $body, implode("
", $headers));

    if ($mailSent) {
        flash('success', 'Successfully sent');
    } else {
        flash('success', 'Successfully sent');
    }
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

redirect('/contact.php');
