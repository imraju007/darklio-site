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
    'seo_head_title' => "Features - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/features',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Features - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'features', 'isLoggedIn' => $users->checkLogin() ] );

$mainFeatures = [
    [
        'icon' => $config->getIcon('Zap'),
        'title' => 'One-Click Activation',
        'description' => 'Enable dark mode instantly. No complex setup, no coding required.',
        'color' => 'yellow',
        'details' => 'Simply install the plugin, click activate, and your entire WordPress site transforms. Our intelligent algorithms automatically detect and convert all elements.',
    ],
    [
        'icon' => $config->getIcon('Moon'),
        'title' => 'Auto Detection',
        'description' => 'Respects user system preferences. Automatic theme switching based on OS settings.',
        'color' => 'purple',
        'details' => 'Darklio automatically detects if your visitors prefer dark mode based on their system settings and applies it instantly. No user input needed.',
    ],
    [
        'icon' => $config->getIcon('Palette'),
        'title' => 'Custom Theming',
        'description' => 'Full control over colors. Create unique dark modes that match your brand.',
        'color' => 'cyan',
        'details' => 'Choose from preset themes or create your own with our advanced color picker. Customize backgrounds, text, accents, borders, and more.',
    ],
    [
        'icon' => $config->getIcon('Settings'),
        'title' => 'Floating Toggle',
        'description' => 'Beautiful switch widget. Let users control their preference with one click.',
        'color' => 'green',
        'details' => 'Add a sleek, customizable toggle button anywhere on your site. Users can switch between light and dark mode instantly with smooth animations.',
    ],
    [
        'icon' => $config->getIcon('Code'),
        'title' => 'Developer API',
        'description' => 'Hooks and filters for advanced customization. Built for developers who need more.',
        'color' => 'indigo',
        'details' => 'Access our comprehensive API with WordPress hooks and filters. Programmatically control dark mode, add custom rules, and integrate with your existing code.',
    ],
    [
        'icon' => $config->getIcon('Gauge'),
        'title' => 'Performance First',
        'description' => 'Optimized and lightweight. Less than 10KB with zero impact on page speed.',
        'color' => 'pink',
        'details' => 'Darklio is built with performance in mind. Clean, efficient code ensures your site stays fast while looking beautiful in dark mode.',
    ],
];
$additionalFeatures = [
    [
        'icon' => $config->getIcon('Eye'),
        'title' => 'Live Preview',
        'description' => 'See changes in real-time before publishing',
    ],
    [
        'icon' => $config->getIcon('Smartphone'),
        'title' => 'Mobile Optimized',
        'description' => 'Perfect dark mode on all devices',
    ],
    [
        'icon' => $config->getIcon('Globe'),
        'title' => 'RTL Support',
        'description' => 'Full right-to-left language compatibility',
    ],
    [
        'icon' => $config->getIcon('Shield'),
        'title' => 'Privacy Focused',
        'description' => 'GDPR compliant, no tracking',
    ],
    [
        'icon' => $config->getIcon('Layers'),
        'title' => 'Multi-Site Ready',
        'description' => 'Works with WordPress multisite networks',
    ],
    [
        'icon' => $config->getIcon('Workflow'),
        'title' => 'Smart Caching',
        'description' => 'Integrates with all major caching plugins',
    ],
];
?>
<div class="features-page">
    <div class="container">

        <div class="header">
            <span class="badge">All Features</span>
            <h1>
                Everything You Need.<br>
                <span class="gradient-text">Nothing You Don't.</span>
            </h1>
            <p>
                Professional dark mode functionality without the complexity.
                Discover all the features that make Darklio the best WordPress dark mode solution.
            </p>
        </div>

        <div class="features-grid">
            <?php foreach ($mainFeatures as $feature): ?>
                <div class="feature-card">
                    <div class="icon-box <?= $feature['color'] ?>">
                        <?= $feature['icon'] ?>
                    </div>
                    <h3><?= $feature['title'] ?></h3>
                    <p class="lead"><?= $feature['description'] ?></p>
                    <p><?= $feature['details'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="more-features">
            <h2>And Much More...</h2>

            <div class="more-grid">
                <?php foreach ($additionalFeatures as $feature): ?>
                    <div class="more-card">
                        <div class="icon"><?= $feature['icon'] ?></div>
                        <h3><?= $feature['title'] ?></h3>
                        <p><?= $feature['description'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="cta-box">
            <h2>Ready to Transform Your Site?</h2>
            <p>Join 50,000+ WordPress sites using Darklio for beautiful dark mode.</p>

            <div class="cta-actions">
                <a href="<?= $config->host; ?>pricing" class="cta-btn-primary">Get Started Free</a>
                <a href="#" class="cta-btn-secondary disable">View Demo</a>
            </div>
        </div>


    </div>
</div>





<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
