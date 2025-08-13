<?php
// blog.php - Blog Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Researches Website</title>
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
        .blog-hero {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 4rem 0;
        }
        .blog-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        }
        .blog-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .blog-content {
            padding: 1.5rem;
        }
        .blog-meta {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .blog-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        .blog-excerpt {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .blog-category {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .sidebar-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            margin-bottom: 2rem;
        }
        .popular-post {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }
        .popular-post:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .popular-post img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1rem;
        }
        .popular-post-content h6 {
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .popular-post-content p {
            font-size: 0.8rem;
            color: #6c757d;
            margin: 0;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="blog-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3">Research Blog</h1>
            <p class="lead mb-4">Stay updated with the latest research trends, insights, and discoveries</p>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="container my-5">
        <div class="row g-4">
            <!-- Main Blog Content -->
            <div class="col-lg-8">
                <div class="row g-4" id="blog-cards">
                    <?php
                    // Sample blog posts - Page 1
                    $blogPostsPage1 = [
                        [
                            'title' => 'The Future of Artificial Intelligence in Healthcare',
                            'excerpt' => 'Exploring how AI is revolutionizing medical diagnosis, treatment planning, and patient care in modern healthcare systems. Discover the latest breakthroughs and applications.',
                            'image' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Technology',
                            'author' => 'Dr. Sarah Johnson',
                            'date' => 'March 15, 2024',
                            'readTime' => '5 min read'
                        ],
                        [
                            'title' => 'Blockchain Technology: Beyond Cryptocurrency',
                            'excerpt' => 'Discover how blockchain is transforming industries beyond finance, from supply chain management to digital identity. Learn about real-world applications and future possibilities.',
                            'image' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Technology',
                            'author' => 'Prof. Michael Chen',
                            'date' => 'March 12, 2024',
                            'readTime' => '7 min read'
                        ],
                        [
                            'title' => 'Quantum Computing: Breaking New Grounds',
                            'excerpt' => 'An in-depth look at quantum computing breakthroughs and their potential impact on scientific research and cryptography. Explore the future of computing technology.',
                            'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Science',
                            'author' => 'Dr. Alice Lee',
                            'date' => 'March 10, 2024',
                            'readTime' => '6 min read'
                        ]
                    ];

                    // Sample blog posts - Page 2
                    $blogPostsPage2 = [
                        [
                            'title' => 'Data Privacy in the Digital Age',
                            'excerpt' => 'Examining the challenges and solutions for protecting personal data in an increasingly connected world. Understand the importance of digital privacy and security measures.',
                            'image' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Technology',
                            'author' => 'Prof. Mark Evans',
                            'date' => 'March 8, 2024',
                            'readTime' => '4 min read'
                        ],
                        [
                            'title' => 'Machine Learning Trends in 2024',
                            'excerpt' => 'A comprehensive overview of the latest machine learning developments and their applications across various industries. Stay ahead with cutting-edge AI insights.',
                            'image' => 'https://images.unsplash.com/photo-1503676382389-4809596d5290?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Technology',
                            'author' => 'Dr. Emily Clark',
                            'date' => 'March 5, 2024',
                            'readTime' => '8 min read'
                        ],
                        [
                            'title' => 'Cybersecurity Threats and Prevention',
                            'excerpt' => 'Understanding modern cybersecurity challenges and best practices for protecting digital assets and information. Learn essential security strategies for today\'s digital landscape.',
                            'image' => 'https://images.unsplash.com/photo-1465101178521-c1a9136a3b99?auto=format&fit=crop&w=600&q=80',
                            'category' => 'Technology',
                            'author' => 'Prof. David Kim',
                            'date' => 'March 3, 2024',
                            'readTime' => '6 min read'
                        ]
                    ];

                    // Display Page 1 posts
                    foreach ($blogPostsPage1 as $index => $post) {
                        // Truncate title to half length
                        $titleLength = strlen($post['title']);
                        $halfLength = ceil($titleLength / 2);
                        $truncatedTitle = substr($post['title'], 0, $halfLength);
                        if ($titleLength > $halfLength) {
                            $truncatedTitle .= '...';
                        }
                    ?>
                    <div class="col-lg-4 col-md-6 blog-page" data-page="1">
                        <article class="blog-card">
                            <img src="<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-image">
                            <div class="blog-content">
                                <span class="blog-category"><?php echo $post['category']; ?></span>
                                <h3 class="blog-title" title="<?php echo htmlspecialchars($post['title']); ?>"><?php echo htmlspecialchars($truncatedTitle); ?></h3>
                                <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                <div class="blog-meta">
                                    <i class="fas fa-user me-2"></i><?php echo $post['author']; ?>
                                    <i class="fas fa-calendar ms-3 me-2"></i><?php echo $post['date']; ?>
                                    <i class="fas fa-clock ms-3 me-2"></i><?php echo $post['readTime']; ?>
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
                            </div>
                        </article>
                    </div>
                    <?php } ?>

                    <!-- Page 2 posts (hidden by default) -->
                    <?php foreach ($blogPostsPage2 as $index => $post) { 
                        // Truncate title to half length
                        $titleLength = strlen($post['title']);
                        $halfLength = ceil($titleLength / 2);
                        $truncatedTitle = substr($post['title'], 0, $halfLength);
                        if ($titleLength > $halfLength) {
                            $truncatedTitle .= '...';
                        }
                    ?>
                    <div class="col-lg-4 col-md-6 blog-page" data-page="2" style="display: none;">
                        <article class="blog-card">
                            <img src="<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-image">
                            <div class="blog-content">
                                <span class="blog-category"><?php echo $post['category']; ?></span>
                                <h3 class="blog-title" title="<?php echo htmlspecialchars($post['title']); ?>"><?php echo htmlspecialchars($truncatedTitle); ?></h3>
                                <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                <div class="blog-meta">
                                    <i class="fas fa-user me-2"></i><?php echo $post['author']; ?>
                                    <i class="fas fa-calendar ms-3 me-2"></i><?php echo $post['date']; ?>
                                    <i class="fas fa-clock ms-3 me-2"></i><?php echo $post['readTime']; ?>
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
                            </div>
                        </article>
                    </div>
                    <?php } ?>
                </div>
                
                <!-- Pagination -->
                <nav class="mt-5">
                    <ul class="pagination justify-content-center" id="blog-pagination">
                        <li class="page-item active">
                            <a class="page-link" href="#" data-page="1">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="2">2</a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Search -->
                <div class="sidebar-card">
                    <h5 class="mb-3">Search Blog</h5>
                    <form class="d-flex">
                        <input type="search" class="form-control me-2" placeholder="Search articles...">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Categories -->
                <div class="sidebar-card">
                    <h5 class="mb-3">Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Technology (15)</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Science (8)</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Healthcare (12)</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Education (6)</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Business (9)</a></li>
                    </ul>
                </div>
                
                <!-- Popular Posts -->
                <div class="sidebar-card">
                    <h5 class="mb-3">Popular Posts</h5>
                    <div class="popular-post">
                        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=120&q=80" alt="AI in Healthcare">
                        <div class="popular-post-content">
                            <h6>The Future of AI in Healthcare</h6>
                            <p>March 15, 2024</p>
                        </div>
                    </div>
                    <div class="popular-post">
                        <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=120&q=80" alt="Blockchain">
                        <div class="popular-post-content">
                            <h6>Blockchain Beyond Cryptocurrency</h6>
                            <p>March 12, 2024</p>
                        </div>
                    </div>
                    <div class="popular-post">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=120&q=80" alt="Quantum Computing">
                        <div class="popular-post-content">
                            <h6>Quantum Computing Breakthroughs</h6>
                            <p>March 10, 2024</p>
                        </div>
                    </div>
                </div>
                
                <!-- Newsletter -->
                <div class="sidebar-card">
                    <h5 class="mb-3">Subscribe to Newsletter</h5>
                    <p class="text-muted mb-3">Get the latest research insights delivered to your inbox.</p>
                    <form>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Enter your email">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                    </form>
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
    
    <!-- Blog Pagination Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pagination = document.getElementById('blog-pagination');
            const blogCards = document.querySelectorAll('.blog-page');
            
            pagination.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (e.target.classList.contains('page-link')) {
                    const targetPage = e.target.getAttribute('data-page');
                    
                    // Update active pagination button
                    document.querySelectorAll('.page-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    e.target.parentElement.classList.add('active');
                    
                    // Show/hide cards based on page
                    blogCards.forEach(card => {
                        if (card.getAttribute('data-page') === targetPage) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }
            });
        });
    </script>
</body>
</html> 