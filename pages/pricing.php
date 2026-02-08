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

function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Can contain multiple IPs — take the first one
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } elseif (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        // Cloudflare
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Pricing - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/pricing',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Pricing - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'pricing', 'isLoggedIn' => $users->checkLogin() ] );


if($users->checkLogin()){
    $user_info = $users->getUserInfo();
}
?>


<div class="pricing-page">

    <div class="pricing-container">
        <div class="pricing-header">
            <span class="pricing-badge">Simple Pricing</span>

            <h1>
                Start Free.<br>
                <span class="gradient-text">Scale When Ready.</span>
            </h1>

            <p>No subscriptions. No hidden fees. Pay once, use forever.</p>
        </div>

        <div class="pricing-grid">

            <?php if (!empty($config->pricing_list) && is_array($config->pricing_list)): ?>
                <?php foreach ($config->pricing_list as $pricing_item): ?>
                    <div class="pricing-card <?= !empty($pricing_item['featured']) && $pricing_item['featured'] ? 'featured' : ''; ?>">

                        <?php if (!empty($pricing_item['badge'])): ?>
                            <div class="popular-badge">
                                <?= $config->getIcon('Sparkle'); ?>
                                <?= htmlspecialchars($pricing_item['badge']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="plan-header">
                            <span class="plan-name"><?= htmlspecialchars($pricing_item['type']); ?></span>
                            <div class="price-row">
                                <span class="price">$<?= htmlspecialchars($pricing_item['price']); ?></span>
                                <span class="period">/ <?= htmlspecialchars($pricing_item['period']); ?></span>
                            </div>
                            <p class="plan-desc"><?= htmlspecialchars($pricing_item['desc']); ?></p>
                        </div>

                        <ul class="feature-list">
                            <?php if (!empty($pricing_item['features']) && is_array($pricing_item['features'])): ?>
                                <?php foreach ($pricing_item['features'] as $feature): ?>
                                    <li>
                                        <div class="feature-icon">
                                            <?= $config->getIcon('Check'); ?>
                                        </div>
                                        <span class="feature-title"><?= htmlspecialchars($feature); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>

                        <button class="pricing-btn <?= $pricing_item['action']['type']; ?>" onclick="processPayment('<?= $pricing_item['priceId']; ?>')">
                            <?= htmlspecialchars($pricing_item['action']['label']); ?> <?= $config->getIcon("RightArrow2"); ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>


        <div class="comparison-section">

            <h2 class="comparison-title">Detailed Comparison</h2>

            <div class="comparison-card">
                <table class="comparison-table">

                    <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Free</th>
                        <th>Pro</th>
                    </tr>
                    </thead>

                    <tbody>
                    <tr>
                        <td>Auto Dark Mode</td>
                        <td class="check green"><?php echo $config->getIcon("Check"); ?></td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Floating Toggle</td>
                        <td class="check green"><?php echo $config->getIcon("Check"); ?></td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Basic Colors</td>
                        <td class="check green"><?php echo $config->getIcon("Check"); ?></td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Websites</td>
                        <td>1</td>
                        <td class="purple-text">2-100</td>
                    </tr>
                    <tr>
                        <td>Advanced Colors</td>
                        <td class="muted">—</td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Custom CSS</td>
                        <td class="muted">—</td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>White Label</td>
                        <td class="muted">—</td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Priority Support</td>
                        <td class="muted">—</td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    <tr>
                        <td>Premium Button Design</td>
                        <td class="muted">—</td>
                        <td class="check purple"><?php echo $config->getIcon("Check"); ?></td>
                    </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <!-- Footer -->
        <div class="pricing-footer">
            <div class="pricing-trust">
                <div class="pricing-trust-badge">
                    <?php echo $config->getIcon('Check'); ?>
                    <span>30-day money-back</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php echo $config->getIcon('Check');; ?>
                    <span>24/7 customer support</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php echo $config->getIcon('Check'); ?>
                    <span>Instant access</span>
                </div>
                <span style="font-size: 24px">•</span>
                <div class="pricing-trust-badge">
                    <?php $config->getIcon('Check'); ?>
                    <span>Secure payment</span>
                </div>
            </div>

            <p>All prices in USD. No recurring charges. One-time payment for lifetime access.</p>

            <div class="trust-rating">
                <?php echo $config->getIcon('Star'); ?>
                <?php echo $config->getIcon('Star'); ?>
                <?php echo $config->getIcon('Star'); ?>
                <?php echo $config->getIcon('Star'); ?>
                <?php echo $config->getIcon('Star'); ?>
                <span>Rated 4.5/5 by 10+ users</span>
            </div>
        </div>

    </div>

</div>

<div class="modal-overlay">
    <div class="modal-content dark-modal">

        <!-- Header -->
        <div class="modal-header">
            <h3>User Info</h3>
            <span class="modal-close-btn">
        <?php echo $config->getIcon('Close'); ?>
      </span>
        </div>

        <!-- Body -->
        <div class="modal-body">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="name" placeholder="Enter your name" />
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" placeholder="Enter your email" />
            </div>

        </div>

        <!-- Footer -->
        <div class="modal-footer">
            <button id="next-process-btn" class="next-btn">
                Next <?= $config->getIcon("RightArrow2", "arrow"); ?>
            </button>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const modalOverlay = document.querySelector(".modal-overlay");
        const modalContent = document.querySelector(".modal-content");
        const closeBtn = document.querySelector(".modal-close-btn");

        // Open Modal
        window.openModal = function () {
            modalOverlay.classList.add("active");
            document.body.style.overflow = "hidden";
        };

        // Close Modal
        window.closeModal = function () {
            modalOverlay.classList.remove("active");
            modalContent.style.opacity = 1;
            document.body.style.overflow = "";
        };

        // Hide Modal Content
        window.hideModalContent = function () {
            modalContent.style.opacity = 0;
        };

        // Close Button
        closeBtn?.addEventListener("click", closeModal);

        // Click Outside
        modalOverlay.addEventListener("click", (e) => {
            if (!modalContent.contains(e.target)) {
                closeModal();
            }
        });

        // ESC Key Close
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") {
                closeModal();
            }
        });

    });

</script>


<script>
    Paddle.Environment.set('sandbox');

    Paddle.Initialize({
        token: '<?= $config->paddle_token; ?>',
        checkout: {
            settings: {
                // displayMode: "inline",
                // frameTarget: "checkout-container",
                // frameStyle: "width: 100%; min-width: 312px; background-color: transparent;",
                theme: "dark",
                allowLogout: false
            }
        },
        eventCallback: function(data) {
            if(data.name === 'checkout.completed'){
                location.replace("<?= $config->host; ?>thank-you")
            }
            if(data.name === 'checkout.closed'){
                window.closeModal();
            }
        }
    });

    function processPayment(id) {
        <?php if($users->checkLogin()): ?>
        Paddle.Checkout.open({
            items: [
                {
                    priceId: id,
                    quantity: 1
                }
            ],
            customer: {
                email: '<?= $user_info['email']; ?>',
            },
            customData : {
                email: '<?= $user_info['email']; ?>',
                name: '<?= $user_info['name']; ?>',
                ip: '<?= get_client_ip() ?>'
            }
        });
        <?php else: ?>
        window.openModal();
        document.getElementById('next-process-btn').onclick = () => {
            const email = document.getElementById('email').value.trim();
            const name  = document.getElementById('name').value.trim();

            if (email.length > 0 && name.length > 0) {
                window.hideModalContent();
                Paddle.Checkout.open({
                    items: [
                        {
                            priceId: id,
                            quantity: 1
                        }
                    ],
                    customer: {
                        email: email,
                    },
                    customData : {
                        email: email,
                        name: name,
                        ip: '<?= get_client_ip() ?>'
                    }
                });
            }else{
                alert("Please fill in both Name and Email");
            }


        }
        <?php endif; ?>
    }
</script>



<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
