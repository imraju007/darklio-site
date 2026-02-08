<?php
session_start();
/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Changelog - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/changelog',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Changelog - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<?php
$versions = [
    [
        "version"  => "2.5.0",
        "date"     => "December 2024",
        "tag"      => "Latest",
        "tagClass"      => "latest",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Advanced color picker with HSL support" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Floating toggle widget with 12 position options" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "50% faster dark mode switching with optimized CSS" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced compatibility with Gutenberg blocks" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed flash on page load in Safari" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Resolved conflict with popular SEO plugins" ],
        ],
    ],
    [
        "version" => "2.4.2",
        "date"    => "November 2024",
        "items"   => [
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Improved WooCommerce checkout page styling" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better RTL language support" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed toggle button positioning on mobile" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Corrected color inversion for custom logos" ],
        ],
    ],
    [
        "version"  => "2.4.0",
        "date"     => "October 2024",
        "tag"      => "Major Update",
        "tagClass"      => "major",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Custom CSS editor for Pro users" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "White label option for agencies" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Export/import settings functionality" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Redesigned admin interface with modern UI" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Added 8 new preset color themes" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed compatibility with WordPress 6.4" ],
        ],
    ],
    [
        "version" => "2.3.5",
        "date"    => "September 2024",
        "items"   => [
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Performance optimizations - reduced bundle size by 30%" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better caching plugin compatibility" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed issue with sticky headers" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Resolved color contrast on buttons" ],
        ],
    ],
    [
        "version" => "2.3.0",
        "date"    => "August 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Auto-detection of system dark mode preference" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Schedule dark mode by time of day" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced Elementor widget support" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed image brightness adjustment" ],
        ],
    ],
    [
        "version" => "2.2.0",
        "date"    => "July 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Developer API with WordPress hooks" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Live preview in customizer" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Improved mobile responsiveness" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better color contrast algorithms" ],
        ],
    ],
    [
        "version" => "2.1.0",
        "date"    => "June 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Multi-site network support" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced security measures" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed menu dropdown styling" ],
        ],
    ],
    [
        "version"  => "2.0.0",
        "date"     => "May 2024",
        "tag"      => "Major Release",
        "tagClass"      => "major",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Complete UI redesign" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Advanced customization options" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Pro version launch" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Rewritten core for better performance" ],
        ],
    ],
];
$typeConfig = [
    "new" => [
        "label" => "New",
        "class" => "new"
    ],
    "improvement" => [
        "label" => "Improved",
        "class" => "improved"
    ],
    "fix" => [
        "label" => "Fixed",
        "class" => "fixed"
    ],
];
?>

<div class="changelog-section">
    <div class="changelog-container">

        <!-- Header -->
        <header class="changelog-header">
            <span class="badge">Product Updates</span>
            <h1>
                What’s New in<br>
                <span>Darklio</span>
            </h1>
            <p>Stay up to date with new features, improvements, and bug fixes. We're constantly evolving Darklio based on your feedback.</p>
        </header>

        <!-- Timeline -->
        <div class="timeline">

            <!-- Item -->
            <?php foreach ($versions as $version) {?>
                <div class="timeline-item">
                    <div class="timeline-line"></div>
                    <div class="timeline-content">
                        <div class="timeline-dot">v<?= substr($version['version'], 0, 1); ?></div>

                        <div class="timeline-card">
                            <div class="card-header">
                                <h2>Version <?= $version['version']; ?></h2>
                                <?php if(isset($version['tag'])): ?>
                                    <span class="label <?= $version['tagClass']; ?>"><?= $version['tag']; ?></span>
                                <?php endif; ?>
                                <time><?= $version['date']; ?></time>
                            </div>

                            <ul class="changes">
                                <?php foreach ($version['items'] as $item) { ?>
                                    <li>
                                        <span class="change-badge <?= $typeConfig[$item['type']]['class']; ?>"><?= $typeConfig[$item['type']]['label']; ?></span>
                                        <div class="change-inner">
                                            <?= $item['icon']; ?>
                                            <span class="change-text"><?= $item['text']; ?></span>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- CTA -->
        <div class="cta-box">
            <h2>What’s Coming Next?</h2>
            <p>Check out our public roadmap to see what features we're working on and vote for your favorites.</p>

            <div class="cta-actions">
                <a class="cta-btn-primary" href="<?= $config->host ?>roadmap">View Roadmap →</a>
            </div>
        </div>

    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
