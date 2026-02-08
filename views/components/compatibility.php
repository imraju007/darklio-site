<?php
$check_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><path d="M20 6 9 17l-5-5"></path></svg>';
?>

<section id="compatibility" class="compatibility-section">

    <div class="compatibility-container">

        <!-- Header -->
        <div class="compatibility-header">
            <div class="compatibility-badge">Compatibility</div>
            <h2>Works with Everything</h2>
            <p>100% compatible with all major WordPress themes and plugins</p>
        </div>

        <!-- Cards -->
        <div class="compatibility-grid">

            <!-- Themes -->
            <div class="compatibility-card">
                <h3>Popular Themes</h3>

                <ul class="compatibility-list">
                    <?php if (!empty($compatibility_list['themes']) && is_array($compatibility_list['themes'])): ?>
                        <?php foreach ($compatibility_list['themes'] as $theme): ?>
                            <li>
                                <?php echo $check_icon; ?>
                                <span><?php echo htmlspecialchars($theme); ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>

                <div class="compatibility-more">
                    <p>+ 1,000+ more themes</p>
                </div>
            </div>

            <!-- Plugins -->
            <div class="compatibility-card">
                <h3>Popular Plugins</h3>

                <ul class="compatibility-list">
                    <?php if (!empty($compatibility_list['plugins']) && is_array($compatibility_list['plugins'])): ?>
                        <?php foreach ($compatibility_list['plugins'] as $plugin): ?>
                            <li>
                                <?php echo $check_icon; ?>
                                <span><?php echo htmlspecialchars($plugin); ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>

                <div class="compatibility-more">
                    <p>+ 5,000+ more plugins</p>
                </div>
            </div>

        </div>

    </div>
</section>
