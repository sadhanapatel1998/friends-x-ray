<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$categories = array_values(array_unique(array_map(static fn (array $b): string => $b['category'], $blogs)));
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-journal-medical"></i> Friends X-Ray Centre
      </span>
      <h1>Health Insights &amp; Blog</h1>
      <p class="page-hero-subtitle">
        Helpful diagnostic preparation guides, imaging insights, and preventive health articles for patients and families.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Blog</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<main>
  <section class="section-pad bg-light-fx">
    <div class="container">
      <div class="row align-items-end mb-5 g-3">
        <div class="col-lg-7" data-aos="fade-up">
          <span class="friends-eyebrow"><i class="bi bi-journal-medical"></i> Health Insights</span>
          <h2 class="section-title mb-0">Latest Diagnostic &amp; Health Articles</h2>
        </div>
        <div class="col-lg-5 text-lg-end" data-aos="fade-up">
          <div class="d-inline-flex flex-wrap gap-2 justify-content-lg-end" id="blogFilterGroup" role="group" aria-label="Filter articles by category">
            <button type="button" class="btn btn-sm rounded-pill px-3 btn-fx-teal border-0 blog-filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 blog-filter-btn" data-filter="<?= htmlspecialchars($cat); ?>">
                <?= htmlspecialchars($cat); ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="row g-4" id="blogGrid" data-aos="fade-up">
        <?php foreach ($blogs as $post): ?>
          <div class="col-md-6 col-lg-4 blog-card-col" data-category="<?= htmlspecialchars($post['category']); ?>">
            <article class="friends-gallery-card friends-blog-card">
              <a href="<?= htmlspecialchars($post['link']); ?>" class="friends-gallery-thumb">
                <img src="<?= htmlspecialchars($post['image']); ?>"
                  onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                  alt="<?= htmlspecialchars($post['title']); ?>">
                <span class="friends-gallery-tag"><?= htmlspecialchars($post['category']); ?></span>
              </a>
              <div class="friends-gallery-body">
                <div class="blog-meta-row">
                  <span><i class="bi bi-calendar3"></i> <?= htmlspecialchars($post['date']); ?></span>
                  <span><i class="bi bi-clock"></i> <?= htmlspecialchars($post['read_time']); ?></span>
                </div>
                <h4>
                  <a href="<?= htmlspecialchars($post['link']); ?>" class="text-decoration-none text-reset">
                    <?= htmlspecialchars($post['title']); ?>
                  </a>
                </h4>
                <p><?= htmlspecialchars($post['excerpt']); ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.blog-filter-btn');
    const cards = document.querySelectorAll('.blog-card-col');
    if (!buttons.length || !cards.length) return;

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        buttons.forEach((b) => {
          b.classList.remove('btn-fx-teal', 'border-0', 'active');
          b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-fx-teal', 'border-0', 'active');

        cards.forEach((card) => {
          const matches = filter === 'all' || card.dataset.category === filter;
          card.classList.toggle('d-none', !matches);
        });
      });
    });
  });
</script>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
