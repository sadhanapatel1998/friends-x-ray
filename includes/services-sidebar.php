<div class="related-services-sidebar">
    <h3 class="related-services-title">All Services</h3>
    <div class="related-services-list">
        <?php foreach ($services as $svc):
            $svcSlug = $svc['slug'] ?? '';
            $isActive = ($svcSlug === $currentSlug);
            $svcHref = $svcSlug . '.php';
            ?>
            <a href="<?= htmlspecialchars($svcHref); ?>" class="related-service-card <?= $isActive ? 'is-featured' : ''; ?>"
                <?= $isActive ? 'aria-current="page"' : ''; ?>>
                <div class="related-service-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <?= $svc['icon']; ?>
                    </svg>
                </div>
                <h4 class="related-service-name"><?= htmlspecialchars($svc['title']); ?></h4>
            </a>
        <?php endforeach; ?>
    </div>
</div>