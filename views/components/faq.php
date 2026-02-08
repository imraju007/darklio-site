<section id="faq" class="faq-section">
    <div class="faq-bg">
        <div class="faq-bg-container"></div>
    </div>

    <div class="faq-container">

        <!-- Header -->
        <div class="faq-header">
            <span class="faq-badge">FAQ</span>
            <h2>
                Questions?<br>
                <span>We have answers.</span>
            </h2>
        </div>

        <!-- Accordion -->
        <div class="faq-list">
            <?php if (!empty($faq_list) && is_array($faq_list)): ?>
                <?php foreach ($faq_list as $faq_item): ?>
                    <div class="faq-item">
                        <button class="faq-question">
                            <?php echo htmlspecialchars($faq_item['question']); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon"><path d="m6 9 6 6 6-6"></path></svg>
                        </button>
                        <div class="faq-answer">
                            <?php echo htmlspecialchars($faq_item['answer']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Footer CTA -->
        <div class="faq-footer">
            <p>Still have questions?</p>
            <a href="<?= $host; ?>contact-us" class="faq-link">
                Contact our support team
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

    </div>
</section>
