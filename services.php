<?php
require_once 'dbconnect.php';
?>
<section class="services-section">
    <div class="container">
        <span class="gold-subtitle">OUR SERVICES</span>
        <h2 class="section-main-title">Premium Beauty Treatments</h2>

        <div class="services-grid">
            <?php foreach ($services as $s): ?>
            <div class="service-card">
                <div class="service-img-box">
                    <img src="<?= htmlspecialchars($s['image'] ?: 'images/placeholder-service.jpg') ?>" 
                         alt="<?= htmlspecialchars($s['title']) ?>">
                </div>
                <div class="service-details">
                    <h3><?= htmlspecialchars($s['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
                    <?php if ($s['price'] > 0): ?>
                    <div style="margin:15px 0; font-weight:bold; color:#c5a059;">
                        Starting from <?= number_format($s['price'], 0) ?> PKR
                    </div>
                    <?php endif; ?>
                    <a href="book.php?service=<?= $s['id'] ?>" class="read-more">BOOK NOW</a>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($services)): ?>
            <p style="grid-column:1/-1; text-align:center; color:#777;">
                No services available at the moment.
            </p>
            <?php endif; ?>
        </div>
    </div>
</section>