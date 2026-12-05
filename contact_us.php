<?php
// contact_us.php
$pageTitle = "Contact Us — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    #feedbackFormContainer {
      padding: 30px;
      background-color: #ffffff;
      box-shadow: 0 4px 18px rgba(16, 46, 80, 0.1);
      border-radius: 14px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .form-group { display: flex; flex-direction: column; }
    .form-group label {
      font-weight: 600;
      margin-bottom: 6px;
      color: #102E50;
      font-size: 0.95rem;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      padding: 10px 12px;
      border: 1px solid #ced4da;
      border-radius: 8px;
      transition: border 0.3s, box-shadow 0.3s;
      font-family: 'Poppins', sans-serif;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: #102E50;
      box-shadow: 0 0 0 0.2rem rgba(16, 46, 80, 0.18);
      outline: none;
    }
    #submitFeedbackBtn {
      padding: 12px;
      background-color: #102E50;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 1.05rem;
      font-weight: 600;
      transition: background-color 0.3s ease;
      cursor: pointer;
    }
    #submitFeedbackBtn:hover { background-color: #0b1e36; }
    .contact-info-card {
      background: linear-gradient(145deg, #102E50, #1a4b82);
      color: #fff;
      border-radius: 14px;
      padding: 30px;
      height: 100%;
    }
    .contact-info-item {
      display: flex;
      gap: 14px;
      align-items: flex-start;
      margin-bottom: 18px;
    }
    .contact-info-item i {
      font-size: 1.35rem;
      color: #ffcc00;
      margin-top: 2px;
    }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Contact &amp; Feedback</h1>
    <p>Have questions about admissions, fees, academics, or campus visits? Our support team is ready to assist you.</p>
  </div>
</section>

<section class="container my-5">
  <div class="row g-4">
    <div class="col-lg-4" data-aos="fade-right">
      <div class="contact-info-card shadow">
        <h3 class="mb-3" style="font-family:'Pacifico',cursive;">Get in Touch</h3>
        <p class="text-white-50 mb-4">Reach out to Elite Scholars Head Office or submit your inquiry using the form.</p>

        <div class="contact-info-item">
          <i class="bi bi-geo-alt-fill"></i>
          <div>
            <strong>Head Office</strong>
            <div class="small text-white-75">123 Elite Road, Lahore, Pakistan</div>
          </div>
        </div>
        <div class="contact-info-item">
          <i class="bi bi-telephone-fill"></i>
          <div>
            <strong>Helpline</strong>
            <div class="small text-white-75">+92 300 1234567</div>
          </div>
        </div>
        <div class="contact-info-item">
          <i class="bi bi-envelope-fill"></i>
          <div>
            <strong>Email</strong>
            <div class="small text-white-75">info@elitescholars.pk</div>
          </div>
        </div>
        <div class="contact-info-item">
          <i class="bi bi-clock-fill"></i>
          <div>
            <strong>Office Hours</strong>
            <div class="small text-white-75">Mon – Sat: 8:00 AM – 4:00 PM</div>
          </div>
        </div>

        <hr class="border-light opacity-25 my-4">
        <h6 class="fw-bold mb-2">Quick Links</h6>
        <div class="d-flex flex-wrap gap-2">
          <a href="admission_detailes.php" class="btn btn-outline-light btn-sm rounded-pill">Admissions</a>
          <a href="campuses.php" class="btn btn-outline-light btn-sm rounded-pill">Campus Map</a>
          <a href="student_portal.php" class="btn btn-warning btn-sm rounded-pill text-dark fw-semibold">Student Portal</a>
        </div>
      </div>
    </div>

    <div class="col-lg-8" data-aos="fade-left">
      <form action="submit_feedback.php" method="POST" enctype="multipart/form-data" id="feedbackFormContainer">
        <h2 style="color: #102E50; font-family: 'Pacifico', cursive; text-align: center;">Send Us a Message</h2>

        <div class="row g-3">
          <div class="col-md-6 form-group">
            <label for="inputFullName">Full Name *</label>
            <input type="text" name="full_name" id="inputFullName" placeholder="e.g. Ali Raza" required />
          </div>
          <div class="col-md-6 form-group">
            <label for="inputEmail">Email Address *</label>
            <input type="email" name="email" id="inputEmail" placeholder="name@example.com" required />
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-6 form-group">
            <label for="inputPhone">Phone Number (optional)</label>
            <input type="text" name="phone" id="inputPhone" placeholder="+92 3XX XXXXXXX" />
          </div>
          <div class="col-md-6 form-group">
            <label for="inputCity">City / Location (optional)</label>
            <input type="text" name="city" id="inputCity" placeholder="Lahore, Karachi, Islamabad..." />
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-6 form-group">
            <label for="selectSubject">Subject / Feedback Type *</label>
            <select name="subject" id="selectSubject" required>
              <option value="">-- Select --</option>
              <option value="Inquiry">Inquiry</option>
              <option value="Suggestion">Suggestion</option>
              <option value="Complaint">Complaint</option>
              <option value="Appreciation">Appreciation</option>
            </select>
          </div>
          <div class="col-md-6 form-group">
            <label for="selectDepartment">Department / Concerned Area</label>
            <select name="department" id="selectDepartment">
              <option value="">-- Select --</option>
              <option value="Admissions">Admissions</option>
              <option value="Accounts">Accounts</option>
              <option value="Academics">Academics</option>
              <option value="IT Support">IT Support</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="textareaMessage">Message / Feedback Details *</label>
          <textarea name="message" id="textareaMessage" rows="4" placeholder="Write your message or feedback here..." required></textarea>
        </div>

        <div class="row g-3">
          <div class="col-md-6 form-group">
            <label for="selectRating">Rating (optional)</label>
            <select name="rating" id="selectRating">
              <option value="">-- Select --</option>
              <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
              <option value="4">⭐⭐⭐⭐ (Very Good)</option>
              <option value="3">⭐⭐⭐ (Good)</option>
              <option value="2">⭐⭐ (Fair)</option>
              <option value="1">⭐ (Needs Improvement)</option>
            </select>
          </div>
          <div class="col-md-6 form-group">
            <label for="inputAttachment">Attachment Upload (optional, max 2MB)</label>
            <input type="file" name="attachment" id="inputAttachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" />
          </div>
        </div>

        <button type="submit" id="submitFeedbackBtn"><i class="bi bi-send-fill me-2"></i>Submit Feedback</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
