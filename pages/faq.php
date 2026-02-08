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
    'seo_head_title' => "Faq - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/faq',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Faq - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'faq', 'isLoggedIn' => $users->checkLogin() ] );


$faqCategories = [
    [
        'category'  => 'Getting Started',
        'questions' => [
            [
                'question' => 'Does Darklio work with my WordPress theme?',
                'answer'   => 'Yes! Darklio is compatible with all WordPress themes including Astra, GeneratePress, Divi, Elementor, OceanWP, Neve, Kadence, and thousands more. We guarantee 100% compatibility or your money back. Our intelligent algorithms automatically detect and convert all theme elements to dark mode.',
            ],
            [
                'question' => 'How do I install Darklio?',
                'answer'   => "Installing Darklio is super easy! You can install it directly from the WordPress plugin directory (Plugins → Add New → Search 'Darklio'), or upload the plugin manually. Once installed, simply activate it and you're done! Dark mode will be enabled instantly. The entire process takes less than 2 minutes.",
            ],
            [
                'question' => 'Do I need coding skills to use Darklio?',
                'answer'   => 'Not at all! Darklio is designed to work out of the box with zero coding required. Our intuitive interface makes it easy for anyone to set up and customize dark mode. However, for advanced users, we provide a comprehensive developer API with WordPress hooks and filters for custom implementations.',
            ],
        ],
    ],
    [
        'category'  => 'Features & Functionality',
        'questions' => [
            [
                'question' => 'Can I customize the dark mode colors?',
                'answer'   => 'Absolutely! The free version includes basic color customization, while the Pro version offers unlimited control. You can customize backgrounds, text colors, accent colors, borders, shadows, and more. Choose from preset themes or create your own unique dark mode that perfectly matches your brand identity.',
            ],
            [
                'question' => 'How does auto-detection work?',
                'answer'   => "Darklio automatically detects your visitor's system preferences (dark/light mode setting in their OS or browser) and applies the matching theme instantly. This happens in milliseconds, before the page renders, eliminating any flash. Users can also manually toggle between modes using the floating switch button.",
            ],
            [
                'question' => "Will dark mode affect my site's performance?",
                'answer'   => "Not at all! Darklio is optimized to be incredibly lightweight (less than 10KB total) with zero impact on your site's loading speed or Core Web Vitals scores. It's built with performance in mind using clean, efficient code. Many users actually report improved user engagement after adding dark mode.",
            ],
            [
                'question' => 'Can users switch between light and dark mode?',
                'answer'   => 'Yes! Darklio includes a beautiful, customizable floating toggle button that lets users switch between light and dark mode with one click. The transition is smooth and instant. User preferences are saved in cookies (with GDPR compliance) so their choice persists across visits.',
            ],
        ],
    ],
    [
        'category'  => 'Pro Version',
        'questions' => [
            [
                'question' => "What's included in the Pro version?",
                'answer'   => "Pro includes everything in Free plus: unlimited websites, advanced color controls with full customization, custom CSS injection, white label options (remove branding), priority email support with 24-hour response times, developer API access with hooks and filters, early access to new features, premium templates, and lifetime updates. It's a one-time payment with no recurring fees.",
            ],
            [
                'question' => 'Can I use Pro on multiple sites?',
                'answer'   => "Yes! The Pro license includes unlimited website usage. You can activate Darklio Pro on as many WordPress sites as you want—whether they're yours or your clients'. This makes it perfect for agencies and developers managing multiple projects.",
            ],
            [
                'question' => 'What is white labeling?',
                'answer'   => 'White labeling allows you to remove all Darklio branding from the plugin interface and replace it with your own. This is perfect for agencies who want to present dark mode as part of their own service offering. You can customize the plugin name, logos, and documentation links.',
            ],
        ],
    ],
    [
        'category'  => 'Compatibility & Support',
        'questions' => [
            [
                'question' => 'Does it work with WooCommerce?',
                'answer'   => 'Yes! Darklio is fully compatible with WooCommerce and will automatically apply dark mode to all shop pages, product pages, cart, and checkout. We\'ve tested it extensively with popular WooCommerce themes and it works flawlessly. Many e-commerce sites report reduced bounce rates after adding dark mode.',
            ],
            [
                'question' => 'Is it compatible with page builders?',
                'answer'   => 'Absolutely! Darklio works seamlessly with all major page builders including Elementor, Beaver Builder, Divi Builder, WPBakery, Gutenberg, and more. Your custom-designed pages will look perfect in dark mode without any additional configuration.',
            ],
            [
                'question' => 'What kind of support do you provide?',
                'answer'   => "Free users get community support through our forums and extensive documentation. Pro users receive priority email support with typical response times under 24 hours, access to video tutorials, and direct support from our development team. We're committed to helping you succeed with dark mode.",
            ],
            [
                'question' => 'Is there a refund policy?',
                'answer'   => "Yes! We offer a 30-day money-back guarantee on all Pro purchases. If you're not completely satisfied with Darklio Pro for any reason, contact us within 30 days and we'll refund you in full, no questions asked. We stand behind our product 100%.",
            ],
        ],
    ],
    [
        'category'  => 'Technical Questions',
        'questions' => [
            [
                'question' => 'Does it work with caching plugins?',
                'answer'   => 'Yes! Darklio integrates seamlessly with all major caching plugins including WP Rocket, W3 Total Cache, WP Super Cache, LiteSpeed Cache, and more. Our smart caching detection ensures dark mode works perfectly even with aggressive caching enabled.',
            ],
            [
                'question' => 'Is it GDPR compliant?',
                'answer'   => "Yes, Darklio is fully GDPR compliant. We don't track users, collect personal data, or connect to external servers. User preferences are stored locally in browser cookies with proper consent handling. You maintain full control and privacy.",
            ],
            [
                'question' => 'Can I add custom CSS?',
                'answer'   => 'Yes! The Pro version includes a custom CSS editor where you can add your own styles to fine-tune the dark mode appearance. This is perfect for handling edge cases or styling specific elements that need extra attention. Changes are applied instantly with live preview.',
            ],
        ],
    ],
];

?>


<div class="faq-section">
    <div class="faq-container">
        <div class="faq-header">
            <span class="faq-badge">Frequently Asked Questions</span>
            <h1>
                Got Questions?<br>
                <span class="faq-gradient-text">We Have Answers.</span>
            </h1>
            <p>Find answers to the most common questions about Darklio. Can't find what you're looking for? Contact our support team.</p>
        </div>

        <!-- Category -->
        <?php foreach ($faqCategories as $category): ?>
            <div class="faq-category">
                <h2>
                    <span></span>
                    <?php echo htmlspecialchars($category['category']); ?>
                </h2>

                <?php foreach ($category['questions'] as $item): ?>
                    <div class="faq-item">
                        <button class="faq-question">
                            <?php echo htmlspecialchars($item['question']); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon"><path d="m6 9 6 6 6-6"></path></svg>
                        </button>

                        <div class="faq-answer">
                            <?php echo htmlspecialchars($item['answer']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php endforeach; ?>

        <!-- CTA -->
        <div class="faq-cta">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
            <h2>Still Have Questions?</h2>
            <p>Our support team is here to help. Get in touch and we'll respond as quickly as possible.</p>

            <div class="faq-buttons">
                <a href="#" class="faq-btn-primary">Contact Support</a>
                <a href="#" class="faq-btn-secondary">View Documentation</a>
            </div>
        </div>
    </div>

</div>




<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
