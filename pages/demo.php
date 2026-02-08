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
    'seo_head_title' => "Demo - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/demo',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Demo - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'demo', 'isLoggedIn' => $users->checkLogin() ] );


?>

<div class="demo-section">

    <div class="demo-container">

        <div class="demo-header">
            <span class="demo-badge">Interactive Demo</span>

            <h1>
                See Darklio<br>
                <span>in Action</span>
            </h1>

            <p>
                Toggle between light and dark mode to experience the instant, smooth
                transformation. This is exactly how it works on your WordPress site.
            </p>
        </div>

        <div id="demoContent" class="demo-content dark">
            <!-- Toggle -->

            <div class="demo-toggle-wrap">
                <button id="demoToggle" class="demo-toggle">

                    <div class="toggle-glow"></div>

                    <div class="toggle-body">

                        <div class="toggle-label is-light">
                            <?php echo $config->getIcon('Light'); ?>
                            Light Mode
                        </div>

                        <div class="toggle-switch">
                            <div class="toggle-knob">
                                <?php echo $config->getIcon('Dark', 'dark-icon'); ?>
                                <?php echo $config->getIcon('Light', 'light-icon'); ?>
                            </div>
                        </div>

                        <div class="toggle-label is-dark active">
                            <?php echo $config->getIcon('Dark'); ?>
                            Dark Mode
                        </div>

                    </div>
                </button>
            </div>

            <!-- Browser Mockup -->

            <div class="demo-browser">

                <div class="browser-glow"></div>

                <div class="browser-frame">

                    <div class="browser-bar">
                        <div class="browser-dots">
                            <span class="dot red"></span>
                            <span class="dot yellow"></span>
                            <span class="dot green"></span>
                        </div>

                        <div class="browser-url">
                            <div class="browser-url-text">https://yourwordpresssite.com</div>
                        </div>
                    </div>

                    <div class="browser-content">
                        <div class="layout-block light-layout">
                            <div class="layout-block-inner">
                                <!-- fake layout blocks -->
                                <div class="header-block">
                                    <div class="header-logo"></div>

                                    <div class="header-nav">
                                        <div class="header-link"></div>
                                        <div class="header-link"></div>
                                        <div class="header-cta"></div>
                                    </div>
                                </div>

                                <div class="hero-block-wrap">
                                    <div class="hero-block"></div>
                                    <div class="text-block"></div>
                                    <div class="hero-cta-block">
                                        <div class="hero-cta-btn gradient"></div>
                                        <div class="hero-cta-btn outlined"></div>
                                    </div>
                                </div>

                                <div class="card-grid">

                                    <div class="card card-purple">
                                        <div class="card-icon purple-icon">
                                            <!-- Sparkles icon -->
                                            <?php echo $config->getIcon('Sparkle'); ?>
                                        </div>
                                        <div class="line title purple"></div>
                                        <div class="line text purple"></div>
                                        <div class="line text short purple"></div>
                                    </div>

                                    <div class="card card-pink">
                                        <div class="card-icon pink-icon">
                                            <!-- Moon icon -->
                                            <?php echo $config->getIcon('Moon'); ?>
                                        </div>
                                        <div class="line title pink"></div>
                                        <div class="line text pink"></div>
                                        <div class="line text short pink"></div>
                                    </div>

                                    <div class="card card-orange">
                                        <div class="card-icon orange-icon"></div>
                                        <div class="line title orange"></div>
                                        <div class="line text orange"></div>
                                        <div class="line text short orange"></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="layout-block dark-layout">
                            <div class="layout-block-inner">
                                <!-- fake layout blocks -->
                                <div class="header-block">
                                    <div class="header-logo"></div>

                                    <div class="header-nav">
                                        <div class="header-link"></div>
                                        <div class="header-link"></div>
                                        <div class="header-cta"></div>
                                    </div>
                                </div>

                                <div class="hero-block-wrap">
                                    <div class="hero-block"></div>
                                    <div class="text-block"></div>
                                    <div class="hero-cta-block">
                                        <div class="hero-cta-btn gradient"></div>
                                        <div class="hero-cta-btn outlined"></div>
                                    </div>
                                </div>

                                <div class="card-grid">

                                    <div class="card card-purple">
                                        <div class="card-icon purple-icon">
                                            <!-- Sparkles icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>
                                                <path d="M20 3v4"/>
                                                <path d="M22 5h-4"/>
                                                <path d="M4 17v2"/>
                                                <path d="M5 18H3"/>
                                            </svg>
                                        </div>
                                        <div class="line title purple"></div>
                                        <div class="line text purple"></div>
                                        <div class="line text short purple"></div>
                                    </div>

                                    <div class="card card-pink">
                                        <div class="card-icon pink-icon">
                                            <!-- Moon icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                                            </svg>
                                        </div>
                                        <div class="line title pink"></div>
                                        <div class="line text pink"></div>
                                        <div class="line text short pink"></div>
                                    </div>

                                    <div class="card card-orange">
                                        <div class="card-icon orange-icon"></div>
                                        <div class="line title orange"></div>
                                        <div class="line text orange"></div>
                                        <div class="line text short orange"></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>


        <!-- Metrics -->

        <div class="demo-metrics">

            <div class="metric-card">
                <div class="metric-value">&lt; 100ms</div>
                <div class="metric-label">Instant Switch Time</div>
            </div>

            <div class="metric-card">
                <div class="metric-value">100%</div>
                <div class="metric-label">Smooth Animations</div>
            </div>

            <div class="metric-card">
                <div class="metric-value">Zero</div>
                <div class="metric-label">Flicker or Flash</div>
            </div>

        </div>

        <!-- CTA -->

        <div class="demo-cta">
            <h2>Ready for This on Your Site?</h2>
            <p>Get Darklio now and transform your WordPress site in minutes.</p>
            <button class="cta-btn">Get Started Free</button>
        </div>

    </div>

</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
