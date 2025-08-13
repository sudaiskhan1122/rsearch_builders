<?php
// about.php - About Us Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Researches Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; }
        .about-hero {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 4rem 0;
        }
        .team-member {
            text-align: center;
            margin-bottom: 2rem;
        }
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 4px solid #e9ecef;
        }
        .stats-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            margin-bottom: 2rem;
        }
        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3">About Researches Website</h1>
            <p class="lead mb-4">Connecting researchers worldwide and advancing knowledge through collaboration</p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-4">Our Mission</h2>
                <p class="lead mb-4">We believe that knowledge should be accessible to everyone. Our platform connects researchers, students, and professionals from around the world, fostering collaboration and innovation.</p>
                <p class="text-muted">Through our comprehensive research database, we provide access to cutting-edge studies, academic papers, and groundbreaking discoveries across all fields of study.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" alt="Research Collaboration" class="img-fluid rounded shadow">
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Impact</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number">10K+</div>
                        <h5>Research Papers</h5>
                        <p class="text-muted">Published and shared</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number">5K+</div>
                        <h5>Researchers</h5>
                        <p class="text-muted">Active contributors</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number">50+</div>
                        <h5>Countries</h5>
                        <p class="text-muted">Global reach</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number">100K+</div>
                        <h5>Downloads</h5>
                        <p class="text-muted">Papers downloaded</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="container my-5">
        <h2 class="text-center mb-5">Our Team</h2>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" alt="Dr. Sarah Johnson">
                    <h5>Dr. Sarah Johnson</h5>
                    <p class="text-muted">Founder & CEO</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80" alt="Prof. Michael Chen">
                    <h5>Prof. Michael Chen</h5>
                    <p class="text-muted">Chief Research Officer</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=300&q=80" alt="Dr. Emily Rodriguez">
                    <h5>Dr. Emily Rodriguez</h5>
                    <p class="text-muted">Head of Technology</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80" alt="David Thompson">
                    <h5>David Thompson</h5>
                    <p class="text-muted">Lead Developer</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- Custom JS -->
    <script src="js/navbar.js"></script>
</body>
</html> 