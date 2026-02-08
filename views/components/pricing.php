<?php
$check_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><path d="M20 6 9 17l-5-5"></path></svg>';
?>
<section id="pricing" class="pricing-section">

    <div class="pricing-container">

        <!-- Header -->
        <div class="pricing-header">
            <div class="pricing-badge">Simple Pricing</div>
            <h2>Start free.<br><span>Scale when ready.</span></h2>
            <p>No subscriptions. No hidden fees. Pay once, use forever.</p>
        </div>

        <!-- Plans -->
        <div class="pricing-grid">

            <?php if (!empty($pricing_list) && is_array($pricing_list)): ?>
                <?php foreach ($pricing_list as $pricing_item): ?>
                    <div class="pricing-card <?php echo !empty($pricing_item['featured']) && $pricing_item['featured'] ? 'featured' : ''; ?>">
                        <?php if (!empty($pricing_item['badge'])): ?>
                            <div class="pricing-popular">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path><path d="M20 3v4"></path><path d="M22 5h-4"></path><path d="M4 17v2"></path><path d="M5 18H3"></path></svg>
                                <?php echo htmlspecialchars($pricing_item['badge']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="pricing-card-header">
                            <div class="pricing-title"><?php echo htmlspecialchars($pricing_item['type']); ?></div>

                            <div class="pricing-price">
                                <span class="price">$<?php echo htmlspecialchars($pricing_item['price']); ?></span>
                                <span class="period">/ <?php echo htmlspecialchars($pricing_item['period']); ?></span>
                            </div>

                            <p class="pricing-desc"><?php echo htmlspecialchars($pricing_item['desc']); ?></p>
                        </div>

                        <ul class="pricing-features">
                            <?php if (!empty($pricing_item['features']) && is_array($pricing_item['features'])): ?>
                                <?php foreach ($pricing_item['features'] as $feature): ?>
                                    <li>
                                        <div class="pricing-features-icon">
                                            <?php echo $check_icon; ?>
                                        </div>
                                        <span class="pricing-features-title"><?php echo htmlspecialchars($feature); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>

                        <a href="<?= $host; ?><?= $pricing_item['action']['link']; ?>" class="pricing-btn <?php echo $pricing_item['action']['type']; ?>">
                            <?php echo htmlspecialchars($pricing_item['action']['label']); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Footer -->
        <div class="pricing-footer">
            <div class="pricing-trust">
                <div class="pricing-trust-badge">
                    <?php echo $check_icon; ?>
                    <span>30-day money-back</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php echo $check_icon; ?>
                    <span>24/7 customer support</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php echo $check_icon; ?>
                    <span>Instant access</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php echo $check_icon; ?>
                    <span>Secure payment</span>
                </div>
            </div>

            <p>All prices in USD. No recurring charges. One-time payment for lifetime access.</p>
        </div>

    </div>
</section>
