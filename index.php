<?php
// Static Homepage for Researches Website (No DB connection)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Researches Website</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/navbar.css"/>
  <link rel="stylesheet" href="css/index.css"/>
  <style>
    body { font-family: 'Inter', Arial, sans-serif; }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <!-- Slider Section -->
  <section class="slider-section mt-4">
    <div class="custom-slider d-flex align-items-center">
      <div class="slider-desc flex-grow-1">
        <h2 id="slider-title">Research Collaboration</h2>
        <p id="slider-text">Connect with top researchers and access a vast library of academic resources.</p>
      </div>
      <div class="slider-img-wrapper">
        <img id="slider-img" src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=400&q=80" alt="Research" class="img-fluid rounded shadow">
      </div>
      <button class="slider-btn slider-btn-left" id="slider-prev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
      <button class="slider-btn slider-btn-right" id="slider-next" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
    </div>
  </section>

  <!-- Welcome Section -->
  <section class="welcome-section container my-5">
    <div class="text-center">
      <h1 class="display-4 mb-3">Welcome to the Researches Website</h1>
      <p class="lead">Upload, share, and discover academic researches and books.</p>
      <a href="#" class="btn btn-primary btn-lg mt-3">Get Started</a>
    </div>
  </section>

  <!-- Research Papers Section (Static) -->
  <section class="research-section container my-5">
    <h2 class="mb-4 text-center">Best Research Papers & Thesis</h2>
    <div class="row g-4" id="research-cards">
      <?php
      $example_papers = [
        [
          'title' => 'AI in Healthcare',
          'tutor' => 'Dr. Jane Smith',
          'img' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80',
          'type' => 'paper'
        ],
        [
          'title' => 'Blockchain Security',
          'tutor' => 'Prof. John Doe',
          'img' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=400&q=80',
          'type' => 'paper'
        ],
        [
          'title' => 'Machine Learning',
          'tutor' => 'Dr. Sarah Wilson',
          'img' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=400&q=80',
          'type' => 'thesis',
          'file_type' => 'pdf'
        ],
        [
          'title' => 'Data Privacy Laws',
          'tutor' => 'Dr. Ahmed Khan',
          'img' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?auto=format&fit=crop&w=400&q=80',
          'type' => 'thesis',
          'file_type' => 'docx'
        ]
      ];

      foreach ($example_papers as $research) {
      ?>
      <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card research-card shadow-sm">
          <img src="<?php echo $research['img']; ?>" class="card-img-top research-thumb" alt="<?php echo htmlspecialchars($research['title']); ?> thumbnail">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="card-title mb-0"><?php echo htmlspecialchars($research['title']); ?></h5>
              <?php if ($research['type'] == 'thesis'): ?>
                <span class="badge bg-success"><i class="fas fa-book"></i> Thesis</span>
              <?php else: ?>
                <span class="badge bg-primary"><i class="fas fa-file-alt"></i> Paper</span>
              <?php endif; ?>
            </div>
            <p class="card-text">By <?php echo htmlspecialchars($research['tutor']); ?></p>
            <?php if (!empty($research['file_type'])): ?>
              <small class="text-muted">Format: <?php echo strtoupper($research['file_type']); ?></small>
            <?php endif; ?>
            <div class="card-actions mt-2">
              <a href="#" class="btn btn-outline-primary preview-btn">Preview</a>
              <a href="#" class="btn btn-primary download-btn" download>Download</a>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="text-center mt-5">
      <a href="research.php" class="btn btn-lg btn-primary see-more-btn">See More Research Papers</a>
    </div>
  </section>

  <!-- Testimonials Section -->
  <?php include 'testimonials.php'; ?>

  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/navbar.js"></script>
  <script src="js/index.js"></script>
</body>
</html>
