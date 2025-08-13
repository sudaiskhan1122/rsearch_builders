
<section class="testimonials-section py-5 bg-light">
  <link rel="stylesheet" href="navbar.css">
  <div class="container">
    <h2 class="text-center mb-4 text-warning fw-bold">TESTIMONIALS</h2>
    <p class="text-center mb-5">Subscribe Easy Tutorials YouTube channel to watch more videos.</p>

    <div class="d-flex overflow-auto gap-4 px-2" style="scroll-snap-type: x mandatory;">
      <?php
      $testimonials = [
        [
          'name' => 'Avinash Kr',
          'role' => 'Co-Founder & CEO',
          'text' => 'Like this video and ask your questions in comment section. Don\'t forget to Subscribe Easy Tutorials YouTube channel.',
          'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80'
        ],
        [
          'name' => 'Bharat Kunal',
          'role' => 'Manager and CEO',
          'text' => 'This channel is helpful for beginners and covers a wide range of web development topics.',
          'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=150&q=80'
        ],
        [
          'name' => 'Prabhakar D',
          'role' => 'CTO of XYZ',
          'text' => 'The tutorials are easy to follow and practical. A great learning source for frontend developers.',
          'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80'
        ],
        [
          'name' => 'Dr. Sarah Johnson',
          'role' => 'Research Director',
          'text' => 'Clear explanations and good visual examples. Highly recommend subscribing!',
          'image' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=150&q=80'
        ],
        [
          'name' => 'Prof. Michael Chen',
          'role' => 'Academic Advisor',
          'text' => 'The series on JavaScript and CSS animations are top-notch. Very engaging!',
          'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80'
        ]
      ];

      foreach ($testimonials as $t) {
      ?>
      <div class="card flex-shrink-0 shadow-sm p-3" style="min-width: 300px; scroll-snap-align: start;">
        <div class="text-center">
          <img src="<?= $t['image'] ?>" class="rounded-circle mb-3" style="width: 80px; height: 80px;" alt="<?= $t['name'] ?>">
          <p class="fst-italic text-muted">"<?= $t['text'] ?>"</p>
          <h5 class="fw-semibold mb-0"><?= $t['name'] ?></h5>
          <p class="text-muted small"><?= $t['role'] ?></p>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>
