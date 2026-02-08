<section id="testimonials" class="testimonials-section">

    <div class="testimonials-container">

        <!-- Header -->
        <div class="testimonials-header">
            <span class="testimonials-badge">Testimonials</span>
            <h2>
                Loved by developers.<br>
                <span>Trusted by 50,000+ sites.</span>
            </h2>
        </div>

        <!-- Grid -->
        <div class="testimonials-grid">

            <!-- Card -->
            <?php if (!empty($testimonials_list) && is_array($testimonials_list)): ?>
                <?php foreach ($testimonials_list as $testimonial): ?>
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote w-8 h-8 text-purple-400/40 mb-4"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path></svg>
                            </div>

                            <div class="testimonial-stars"><?php echo htmlspecialchars($testimonial['stars']); ?></div>

                            <p class="testimonial-text"><?php echo htmlspecialchars($testimonial['message']); ?></p>
                        </div>

                        <div class="testimonial-user">
                            <div class="testimonial-avatar"><?php echo htmlspecialchars($testimonial['user']['short']); ?></div>
                            <div>
                                <div class="testimonial-name"><?php echo htmlspecialchars($testimonial['user']['name']); ?></div>
                                <div class="testimonial-role"><?php echo htmlspecialchars($testimonial['user']['designation']); ?> • <?php echo htmlspecialchars($testimonial['user']['company']); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Stats -->
        <div class="testimonials-stats">

            <div class="testimonial-stat">
                <div class="testimonial-stat-number">10+</div>
                <div class="testimonial-stat-label">Active Installs</div>
            </div>

            <div class="testimonial-stat">
                <div class="testimonial-stat-number">4.5/5</div>
                <div class="testimonial-stat-label">Rating</div>
            </div>

            <div class="testimonial-stat">
                <div class="testimonial-stat-number">5+</div>
                <div class="testimonial-stat-label">5-Star Reviews</div>
            </div>

            <div class="testimonial-stat">
                <div class="testimonial-stat-number">95%</div>
                <div class="testimonial-stat-label">Satisfaction</div>
            </div>

        </div>

    </div>
</section>
