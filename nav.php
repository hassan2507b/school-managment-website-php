<?php
// Shared Navbar & Head Include
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$pageTitle = $pageTitle ?? 'Elite Scholar';

// Navbar Links
$navLinks = [
  ["name" => "Home", "href" => "index.php"],
  ["name" => "About", "href" => "about.php"],
  ["name" => "Courses", "href" => "courses.php"],
  ["name" => "Campuses", "href" => "campuses.php"],
  ["name" => "Achievements", "href" => "achievements.php"]
];

// Navbar Buttons
$navButtons = [
  ["name" => "Admission Details", "href" => "admission_detailes.php"],
  ["name" => "Student Portal", "href" => "student_portal.php"],
  ["name" => "Contact Us", "href" => "contact_us.php"],
  ["name" => "Donation", "href" => "donation.php"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <?php if (!empty($extraHead)) echo $extraHead; ?>
  <style>
    body { font-family: 'Poppins', sans-serif; color: #222; background: #fff; }
    .top-announcement {
      background: #102E50;
      color: #fff;
      font-size: 0.85rem;
      padding: 6px 16px;
    }
    .top-announcement a { color: #ffcc00; text-decoration: none; font-weight: 600; }
    .top-announcement a:hover { text-decoration: underline; }
    .navbar { background: #fff; box-shadow: 0 2px 10px rgba(16, 46, 80, 0.1); }
    .navbar-brand { font-family: 'Pacifico', cursive; font-size: 1.9rem; color: #102E50 !important; }
    .nav-link {
      color: #102E50 !important;
      font-weight: 500;
      position: relative;
      transition: color 0.3s;
      margin-right: 4px;
    }
    .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -3px;
      width: 0;
      height: 2px;
      background: #102E50;
      transition: width 0.3s ease-in-out;
    }
    .nav-link:hover, .nav-link.active { color: #0b1e36 !important; font-weight: 600; }
    .nav-link:hover::after, .nav-link.active::after { width: 100%; }
    .btn-custom {
      background: #102E50;
      color: #fff;
      border: 2px solid #102E50;
      border-radius: 25px;
      padding: 6px 15px;
      margin: 4px;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .btn-custom:hover, .btn-custom.active-btn {
      background: transparent;
      color: #102E50;
      border: 2px solid #102E50;
    }
    .page-hero {
      background: linear-gradient(135deg, #102E50 0%, #1a4b82 100%);
      color: #fff;
      padding: 65px 20px;
      text-align: center;
    }
    .page-hero h1 {
      font-family: 'Pacifico', cursive;
      font-size: 2.75rem;
      margin-bottom: 12px;
    }
    .page-hero p {
      max-width: 720px;
      margin: 0 auto;
      opacity: 0.92;
      font-size: 1.05rem;
    }
    #backToTopBtn {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 999;
      display: none;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #102E50;
      color: #fff;
      border: 2px solid #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
    }
    #backToTopBtn:hover {
      background: #1a4b82;
      transform: translateY(-3px);
    }
    @media print {
      .no-print, .top-announcement, nav.navbar, #eliteFooter, #backToTopBtn { display: none !important; }
    }
  </style>
</head>
<body>

<div class="top-announcement d-none d-md-flex justify-content-between align-items-center px-4">
  <div>
    <i class="bi bi-megaphone-fill text-warning me-2"></i>
    Admissions Open for Academic Session <?= date("Y") ?>–<?= date("Y") + 1 ?> | Playgroup to S.S.C Part II
    <a href="admission_detailes.php#applyOnline" class="ms-2">Apply Online &rarr;</a>
  </div>
  <div class="d-flex gap-3 align-items-center">
    <span><i class="bi bi-telephone-fill me-1"></i> +92 300 1234567</span>
    <span><i class="bi bi-envelope-fill me-1"></i> info@elitescholars.pk</span>
    <a href="admin.php" class="text-white-50 fw-normal"><i class="bi bi-shield-lock me-1"></i>Staff Portal</a>
  </div>
</div>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="index.php">Elite Scholar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php foreach ($navLinks as $link): ?>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === $link['href'] ? 'active' : '' ?>" href="<?= $link['href'] ?>">
              <?= $link['name'] ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="d-flex flex-wrap align-items-center">
        <?php foreach ($navButtons as $btn): ?>
          <a href="<?= $btn['href'] ?>" class="btn btn-custom <?= $currentPage === $btn['href'] ? 'active-btn' : '' ?>">
            <?= $btn['name'] ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</nav>
