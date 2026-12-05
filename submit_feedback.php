<?php
// submit_feedback.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contact_us.php");
    exit;
}

$fullName   = trim($_POST['full_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$subject    = trim($_POST['subject'] ?? '');
$message    = trim($_POST['message'] ?? '');
$ratingRaw  = trim($_POST['rating'] ?? '');
$rating     = ($ratingRaw !== '' && is_numeric($ratingRaw)) ? (int)$ratingRaw : null;
$department = trim($_POST['department'] ?? '') ?: null;
$city       = trim($_POST['city'] ?? '') ?: null;

$errors = [];
if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    $errors[] = "Please fill all required fields (Full Name, Valid Email, Subject, and Message).";
}

// Safe file upload handling
$attachmentPath = null;
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
    $allowedExts = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
    $size = (int)$_FILES['attachment']['size'];

    if (!in_array($ext, $allowedExts, true)) {
        $errors[] = "Invalid attachment file type. Allowed: JPG, PNG, PDF, DOC, DOCX.";
    } elseif ($size > 2 * 1024 * 1024) {
        $errors[] = "Attachment size exceeds 2MB limit.";
    } else {
        $uploadDir = __DIR__ . "/uploads/";
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        $safeFilename = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $safeFilename)) {
            $attachmentPath = "uploads/" . $safeFilename;
        }
    }
}

$ticketId = null;
if (empty($errors)) {
    $conn = getDbConnection();
    if ($conn) {
        $status = 'Pending';
        $createdAt = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO feedbacks (full_name, email, phone, subject, message, rating, department, attachment, city, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssisssss", $fullName, $email, $phone, $subject, $message, $rating, $department, $attachmentPath, $city, $status, $createdAt);
            if ($stmt->execute()) {
                $ticketId = $conn->insert_id;
            } else {
                $errors[] = "Failed to save your feedback. Please try again.";
            }
            $stmt->close();
        }
    } else {
        $errors[] = "Database connection unavailable. Please ensure MySQL is running.";
    }
}

$pageTitle = "Feedback Status — Elite Scholar";
include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1><?= empty($errors) ? 'Thank You!' : 'Submission Issue' ?></h1>
    <p><?= empty($errors) ? 'We have received your message and our team will respond shortly.' : 'Please review the message below and try again.' ?></p>
  </div>
</section>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card border-0 shadow rounded-4 p-4">
        <?php if (empty($errors)): ?>
          <div class="text-center mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size:3.5rem;"></i>
            <h3 class="fw-bold mt-2" style="color:#102E50;">Feedback Submitted Successfully</h3>
            <p class="text-muted">Ticket Reference: <span class="badge bg-primary fs-6">#FB-<?= str_pad((string)$ticketId, 4, '0', STR_PAD_LEFT) ?></span></p>
          </div>
          <div class="bg-light rounded-3 p-3 border mb-4">
            <div class="row g-2 small">
              <div class="col-md-6"><strong>Name:</strong> <?= htmlspecialchars($fullName) ?></div>
              <div class="col-md-6"><strong>Email:</strong> <?= htmlspecialchars($email) ?></div>
              <div class="col-md-6"><strong>Type:</strong> <?= htmlspecialchars($subject) ?></div>
              <div class="col-md-6"><strong>Department:</strong> <?= htmlspecialchars($department ?? 'General') ?></div>
              <div class="col-12"><strong>Message:</strong> <?= nl2br(htmlspecialchars($message)) ?></div>
            </div>
          </div>
          <div class="text-center">
            <a href="contact_us.php" class="btn btn-outline-primary rounded-pill px-4 me-2">Send Another Message</a>
            <a href="index.php" class="btn text-white rounded-pill px-4" style="background:#102E50;">Back to Home</a>
          </div>
        <?php else: ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="text-center">
            <a href="contact_us.php" class="btn text-white rounded-pill px-4" style="background:#102E50;">Go Back to Contact Form</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
