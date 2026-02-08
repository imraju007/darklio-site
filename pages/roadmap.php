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
    'seo_head_title' => "Roadmap - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/roadmap',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Roadmap - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<?php
$roadmap_list = [
    [
        'status' => 'completed',
        'title' => 'Recently Shipped',
        'icon' => $config->getIcon("CircleCheck"),
        'color' => 'green',
        'items' => [
            ['name' => 'Custom CSS Editor', 'votes' => 342, 'comments' => 28],
            ['name' => 'White Label Options', 'votes' => 289, 'comments' => 15],
            ['name' => 'Advanced Color Picker', 'votes' => 456, 'comments' => 42],
            ['name' => 'Export/Import Settings', 'votes' => 198, 'comments' => 12],
        ],
    ],
    [
        'status' => 'in-progress',
        'title' => 'In Development',
        'icon' => $config->getIcon("Rocket"),
        'color' => 'purple',
        'items' => [
            [
                'name' => 'Dark Mode Analytics Dashboard',
                'votes' => 567,
                'comments' => 38,
                'eta' => 'Q1 2025',
            ],
            [
                'name' => 'AI-Powered Color Scheme Generator',
                'votes' => 823,
                'comments' => 64,
                'eta' => 'Q1 2025',
            ],
            [
                'name' => 'Gradient Background Support',
                'votes' => 445,
                'comments' => 31,
                'eta' => 'February 2025',
            ],
            [
                'name' => 'Video Content Dark Mode',
                'votes' => 389,
                'comments' => 22,
                'eta' => 'February 2025',
            ],
        ],
    ],
    [
        'status' => 'planned',
        'title' => 'Planned Features',
        'icon' => $config->getIcon("Clock"),
        'color' => 'blue',
        'items' => [
            ['name' => 'Mobile App for Remote Control', 'votes' => 712, 'comments' => 56],
            ['name' => 'Advanced Scheduling Rules', 'votes' => 634, 'comments' => 43],
            ['name' => 'Multi-Theme Support (Per Page)', 'votes' => 521, 'comments' => 39],
            ['name' => 'Dark Mode Templates Library', 'votes' => 489, 'comments' => 35],
            ['name' => 'Integration with Popular Themes', 'votes' => 398, 'comments' => 27],
            ['name' => 'Accessibility Enhancements (WCAG 3.0)', 'votes' => 356, 'comments' => 24],
        ],
    ],
    [
        'status' => 'considering',
        'title' => 'Under Consideration',
        'icon' => $config->getIcon("Sparkle"),
        'color' => 'orange',
        'items' => [
            ['name' => 'Browser Extension for Testing', 'votes' => 267, 'comments' => 18],
            ['name' => 'Team Collaboration Features', 'votes' => 234, 'comments' => 14],
            ['name' => 'A/B Testing Integration', 'votes' => 198, 'comments' => 11],
            ['name' => 'Custom Fonts for Dark Mode', 'votes' => 176, 'comments' => 9],
            ['name' => 'Figma Plugin Integration', 'votes' => 145, 'comments' => 7],
        ],
    ],
];
?>

<div class="roadmap">

    <div class="roadmap-container">

        <!-- Header -->
        <header class="roadmap-header">

            <span class="badge blue">Product Roadmap</span>

            <h1>
                Building the Future<br>
                <span>Together</span>
            </h1>

            <p class="subtitle">
                See what we're working on and what's coming next.
                Your feedback shapes our roadmap.
            </p>

        </header>


        <!-- Section -->
        <?php foreach ($roadmap_list as $roadmap): ?>
            <div class="roadmap-section">

                <h2>
                    <div class="roadmap-icon <?= $roadmap['color']; ?>">
                        <?= $roadmap['icon']; ?>
                    </div>
                    <?= $roadmap['title']; ?>
                </h2>

                <div class="roadmap-grid">

                    <?php foreach ($roadmap['items'] as $item): ?>
                        <div class="roadmap-card">
                            <h3>
                                <?= $item['name']; ?>
                                <?php if(isset($item['eta'])): ?>
                                    <span class="tag"><?= $item['eta']; ?></span>
                                <?php endif; ?>
                            </h3>
                            <div class="roadmap-info">
                                <div class="roadmap-info-item">
                                    <?= $config->getIcon("ThumbsUp") ?>
                                    <span><?= $item['votes']; ?> votes</span>
                                </div>
                                <div class="roadmap-info-item">
                                    <?= $config->getIcon("MessageSquare") ?>
                                    <span><?= $item['comments']; ?> comments</span>
                                </div>
                            </div>
                            <button>
                                <?= $config->getIcon("ThumbsUp") ?>
                                Upvote
                            </button>
                        </div>
                    <?php endforeach; ?>

                </div>

            </div>
        <?php endforeach; ?>


        <!-- CTA -->
        <!-- CTA -->
        <div class="cta-box">
            <?= $config->getIcon("Sparkle"); ?>
            <h2>Have a Feature Idea?</h2>
            <p>We'd love to hear from you! Submit your ideas and help shape the future of Darklio.</p>

            <div class="cta-actions">
                <a class="cta-btn-primary" href="<?= $config->host ?>">Submit Feature Request →</a>
                <a class="cta-btn-secondary" href="<?= $config->host ?>changelog">View Changelog</a>
            </div>
        </div>


        <!-- Stats -->
        <div class="roadmap-stats">

            <div class="stat">
                <h3>24+</h3>
                <p>Features in Development</p>
            </div>

            <div class="stat">
                <h3>5,800+</h3>
                <p>Community Votes</p>
            </div>

            <div class="stat">
                <h3>Monthly</h3>
                <p>Update Releases</p>
            </div>

        </div>

    </div>

</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
