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
    'seo_head_title' => "About - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/about',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'About - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'about', 'isLoggedIn' => $users->checkLogin() ] );


?>

<div class="about-section">

    <div class="about-container">

        <div class="about-header">
            <span class="about-badge">About Us</span>

            <h1>
                Making the web<br>
                <span>darker and better</span>
            </h1>

            <p>
                We're on a mission to bring beautiful, accessible dark mode to every
                WordPress site on the planet.
            </p>
        </div>

        <div class="about-story">
            <h2>Our Story</h2>

            <p>
                Darklio was born from a simple frustration: implementing dark mode on
                WordPress was too complicated. As developers ourselves, we knew there had
                to be a better way.
            </p>

            <p>
                In 2023, we set out to create the most intuitive, powerful, and accessible
                dark mode solution for WordPress. After months of development and testing
                with thousands of themes and plugins, Darklio was launched.
            </p>

            <p>
                Today, over 50,000 websites trust Darklio to deliver stunning dark mode
                experiences to their users. And we're just getting started.
            </p>
        </div>

        <div class="about-values">

            <div class="value-card purple">
                <div class="value-icon"><?php echo $config->getIcon('Sparkle'); ?></div>
                <h3>Simplicity</h3>
                <p>We believe powerful tools should be simple to use. No complexity, no confusion.</p>
            </div>

            <div class="value-card pink">
                <div class="value-icon"><?php echo $config->getIcon('Love'); ?></div>
                <h3>Quality</h3>
                <p>Every line of code is crafted with care. Performance and reliability come first.</p>
            </div>

            <div class="value-card orange">
                <div class="value-icon"><?php echo $config->getIcon('Users'); ?></div>
                <h3>Community</h3>
                <p>We're building together. Your feedback shapes Darklio's future.</p>
            </div>

        </div>

        <div class="about-stats">

            <div class="stat">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Active Sites</div>
            </div>

            <div class="stat">
                <div class="stat-number">4.9</div>
                <div class="stat-label">Rating</div>
            </div>

            <div class="stat">
                <div class="stat-number">99%</div>
                <div class="stat-label">Satisfaction</div>
            </div>

            <div class="stat">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support</div>
            </div>

        </div>

    </div>

</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
