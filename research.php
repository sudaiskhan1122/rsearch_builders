<?php
// research.php - All Research Papers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Research Papers & Thesis</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <style>body { font-family: 'Inter', Arial, sans-serif; }</style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <main class="container my-5">
      <h1 class="mb-4 text-center">All Research Papers & Thesis</h1>
      <div class="row g-4" id="research-cards">
        <?php
        // Database connection for fetching research papers and thesis
        require_once 'includes/db.php';
        
        $researches = [];
        
        // Get active research papers from database
        $papers_query = $conn->query("SELECT * FROM research_papers WHERE status = 'active' ORDER BY created_at DESC");
        if ($papers_query && $papers_query->num_rows > 0) {
            while ($paper = $papers_query->fetch_assoc()) {
                $researches[] = [
                    'title' => $paper['title'],
                    'tutor' => $paper['author_name'],
                    'img' => getPaperImage($paper['thumbnail_image']),
                    'file' => '#',
                    'preview' => '#',
                    'type' => 'paper',
                    'description' => $paper['description'],
                    'category' => $paper['category'],
                    'tags' => $paper['tags'],
                    'upload_date' => $paper['created_at']
                ];
            }
        }
        
        // Get active thesis from database
        $thesis_query = $conn->query("SELECT * FROM thesis WHERE status = 'active' ORDER BY upload_date DESC");
        if ($thesis_query && $thesis_query->num_rows > 0) {
            while ($thesis = $thesis_query->fetch_assoc()) {
                $researches[] = [
                    'title' => $thesis['title'],
                    'tutor' => $thesis['author_name'],
                    'img' => getThesisImage($thesis['file_type']),
                    'file' => $thesis['file_path'],
                    'preview' => '#',
                    'type' => 'thesis',
                    'description' => $thesis['description'],
                    'file_type' => $thesis['file_type'],
                    'file_size' => formatFileSize($thesis['file_size']),
                    'upload_date' => $thesis['upload_date']
                ];
            }
        }
        
        // Sample research papers data as fallback
        if (count($researches) < 8) {
            $sampleData = [
              ['title' => 'AI in Healthcare', 'tutor' => 'Dr. Jane Smith', 'img' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Blockchain Security', 'tutor' => 'Prof. John Doe', 'img' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Quantum Computing', 'tutor' => 'Dr. Alice Lee', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Data Privacy Laws', 'tutor' => 'Prof. Mark Evans', 'img' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Machine Learning Trends', 'tutor' => 'Dr. Emily Clark', 'img' => 'https://images.unsplash.com/photo-1503676382389-4809596d5290?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Cybersecurity Threats', 'tutor' => 'Prof. David Kim', 'img' => 'https://images.unsplash.com/photo-1465101178521-c1a9136a3b99?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'Cloud Computing', 'tutor' => 'Dr. Sarah Brown', 'img' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=400&q=80'],
              ['title' => 'IoT Innovations', 'tutor' => 'Prof. Michael Green', 'img' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=400&q=80'],
            ];
            
            // Add sample research papers to fill up if needed
            $needed_papers = min(16 - count($researches), count($sampleData));
            for ($i = 0; $i < $needed_papers; $i++) {
              $item = $sampleData[$i];
              $item['file'] = '#';
              $item['preview'] = '#';
              $item['type'] = 'paper';
              $researches[] = $item;
            }
        }
        
        // Function to get appropriate image for research papers
        function getPaperImage($thumbnail_path) {
            if (!empty($thumbnail_path) && file_exists($thumbnail_path)) {
                return $thumbnail_path;
            }
            // Default images for different categories
            return 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';
        }
        
        // Helper functions
        function getThesisImage($fileType) {
            switch(strtolower($fileType)) {
                case 'pdf':
                    return 'https://images.unsplash.com/photo-1589998059171-988d887df646?auto=format&fit=crop&w=400&q=80';
                case 'doc':
                case 'docx':
                    return 'https://images.unsplash.com/photo-1586953983019-4ab92cbef627?auto=format&fit=crop&w=400&q=80';
                default:
                    return 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';
            }
        }
        
        function formatFileSize($bytes) {
            if ($bytes >= 1048576) {
                return round($bytes / 1048576, 2) . ' MB';
            } elseif ($bytes >= 1024) {
                return round($bytes / 1024, 2) . ' KB';
            } else {
                return $bytes . ' B';
            }
        }
        foreach ($researches as $research) {
        ?>
        <div class="col-12 col-sm-6 col-md-6 col-lg-3">
          <div class="card research-card shadow-sm">
            <img src="<?php echo $research['img']; ?>" class="card-img-top research-thumb" alt="<?php echo htmlspecialchars($research['title']); ?> thumbnail">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="card-title mb-0"><?php echo htmlspecialchars($research['title']); ?></h5>
                <?php if (isset($research['type']) && $research['type'] == 'thesis'): ?>
                  <span class="badge bg-success">
                    <i class="fas fa-book"></i> Thesis
                  </span>
                <?php else: ?>
                  <span class="badge bg-primary">
                    <i class="fas fa-file-alt"></i> Paper
                  </span>
                <?php endif; ?>
              </div>
              <p class="card-text">By <?php echo htmlspecialchars($research['tutor']); ?></p>
              <?php if (isset($research['file_type'])): ?>
                <small class="text-muted">Format: <?php echo strtoupper($research['file_type']); ?> | Size: <?php echo $research['file_size']; ?></small>
              <?php endif; ?>
              <div class="card-actions mt-2">
                <a href="<?php echo $research['preview']; ?>" class="btn btn-outline-primary preview-btn">Preview</a>
                <a href="<?php echo $research['file']; ?>" class="btn btn-primary download-btn" download>Download</a>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
      <!-- Pagination or Load More (placeholder) -->
      <div class="text-center mt-5">
        <button class="btn btn-lg btn-primary see-more-btn">Load More Research Papers</button>
      </div>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- Custom JS for card animation -->
    <script>
      window.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.research-card');
        if (cards.length > 0 && window.gsap) {
          gsap.from(cards, {
            opacity: 0,
            y: 40,
            duration: 0.7,
            stagger: 0.12,
            ease: 'power2.out',
          });
        }
      });
    </script>
</body>
</html> 