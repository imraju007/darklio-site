<?php
date_default_timezone_set( "Africa/Abidjan" );
define("DEBUG", true);

define("PRO_PLUGIN_VERSION", "1.0.0");
define("HOST", "https://darklio.com");
define("ROOT", $_SERVER['DOCUMENT_ROOT'] . "/");
define("IMG_DIR", HOST . "/assets/img");
define("CSS_DIR", HOST . "/assets/css");
define("JS_DIR", HOST . "/assets/js");
define("FILE_DIR", HOST . "/assets/files");

if(DEBUG){
    $logFilePath =  $_SERVER['DOCUMENT_ROOT'] . "darklio" . "/error.log";
    if (!file_exists($logFilePath)) {
        if (touch($logFilePath)) {
            chmod($logFilePath, 0644);
        } else {
            die('Unable to create the log file.');
        }
    }
    error_reporting(E_ALL);
    ini_set('log_errors', 1);
    ini_set('error_log', $logFilePath);
}

class Config
{
    public $host = "https://localhost/darklio/";
    public $VERSION = "1.0.0";


    public $paddle_api_key = "pdl_sdbx_apikey_01kgbzef2pm9g1qe5gj72pk9ww_n23sYG9MDK12KMyYJQgDEF_AqJ";
    public $paddle_token = "test_04cc22f509eda09f195cfd4efaf";
    public $support_email = "support@darklio.com";
    public $free_plugin_url = "https://wordpress.org/plugins/search/darklio/";
    public $default_email = "no-reply@mailer.darklio.com";
    public $download_plugin_link = "https://github.com/barchart/marketdata-api-js/archive/refs/heads/master.zip";

    public $compatibility_list = [
            "themes"  => [ 'Astra', 'GeneratePress', 'OceanWP', 'Neve', 'Kadence', 'Divi', 'Avada', 'Elementor', 'Flatsome', 'Hello' ],
            "plugins" => [ 'WooCommerce', 'Elementor', 'Yoast SEO', 'WPForms', 'Contact Form 7', 'Jetpack', 'ACF', 'MonsterInsights', 'Wordfence', 'Rank Math' ]
        ];
    public $pricing_list = [
            [
                'id' => 'pri_01kgbz562zk9y86fpf1aaknpxq',
                'priceId' => 'pri_01kgbz562zk9y86fpf1aaknpxq',
                'featured' => false,
                'type'     => 'Standard',
                'price'    => 19,
                'period'   => 'Forever',
                'desc'     => 'Perfect for small sites',
                'maxSites' => 2,
                'features' => [
                    'Auto dark mode detection',
                    'Floating toggle button',
                    'Basic color customization',
                    '2 website',
                    'Community support',
                    'WordPress.org updates'
                ],
                'action'   => [
                    'type'  => 'secondary',
                    'label' => 'Get Started',
                    'link'  => 'registration?type=standard'
                ]
            ],
            [
                'id' => 'pri_01kgcaqbt5g1cjb04r260wd3rj',
                'priceId' => 'pri_01kgcaqbt5g1cjb04r260wd3rj',
                'featured' => true,
                'badge'    => 'Most Popular',
                'type'     => 'Premium',
                'price'    => 49,
                'period'   => 'Forever',
                'desc'     => 'For professional websites',
                'maxSites' => 10,
                'features' => [
                    'Everything in Standard',
                    '10 websites',
                    'Advanced color controls',
                    'Custom CSS injection',
                    'White label options',
                    'Priority support',
                    'Early access to features',
                    'Lifetime updates',
                    'Premium Button design'
                ],
                'action'   => [
                    'type'  => 'primary',
                    'label' => 'Get Premium',
                    'link'  => 'registration?type=premium'
                ]
            ],
            [
                'id' => 'pri_01kgcasefrec7hyjb7yrpvkk3a',
                'priceId' => 'pri_01kgcasefrec7hyjb7yrpvkk3a',
                'featured' => false,
                'type'     => 'Enterprise',
                'price'    => 129,
                'period'   => 'Forever',
                'desc'     => 'For agencies and teams',
                'maxSites' => 100,
                'features' => [
                    'Everything in Premium',
                    '100 websites',
                    'Advanced color controls',
                    'Custom CSS injection',
                    'White label options',
                    'Priority support',
                    'Early access to features',
                    'Lifetime updates',
                    'Premium Button design'
                ],
                'action'   => [
                    'type'  => 'secondary',
                    'label' => 'Get Enterprise',
                    'link'  => 'registration?type=enterprise'
                ]
            ]
        ];

    public $testimonials_list = [
            [
                'stars'   => '★★★★★',
                'message' => "Darklix transformed our client projects. The customization options are incredible and it works flawlessly with every theme we've tested.",
                'user'    => [
                    'name'        => 'Sarah Johnson',
                    'short'       => 'SJ',
                    'designation' => 'Web Developer',
                    'company'     => 'TechFlow Studios'
                ]
            ],
            [
                'stars'   => '★★★★★',
                'message' => "We use Darklix Pro on all 50+ client sites. The white label feature and developer API make it perfect for agencies. Best investment we've made.",
                'user'    => [
                    'name'        => 'Michael Chen',
                    'short'       => 'MC',
                    'designation' => 'Agency Owner',
                    'company'     => 'Digital Craft Co.'
                ]
            ],
            [
                'stars'   => '★★★★',
                'message' => "The smooth transitions and auto-detection are game changers. Our users love having dark mode, and implementing it was literally one click.",
                'user'    => [
                    'name'        => 'Emily Rodriguez',
                    'short'       => 'ER',
                    'designation' => 'UX Designer',
                    'company'     => 'DesignHub'
                ]
            ]
        ];

    public $faq_list = [
            [
                'question' => 'Does it work with my WordPress theme?',
                'answer'   => 'Yes. Darklix is built to work with all modern WordPress themes including Astra, Divi, Avada, GeneratePress, and custom themes.'
            ],
            [
                'question' => 'Will it affect my site performance?',
                'answer'   => 'No. Darklix loads lightweight CSS variables and does not block rendering. Most sites see zero measurable performance impact.'
            ],
            [
                'question' => 'Do I need coding skills?',
                'answer'   => 'Not at all. Everything works with one click. No coding, no configuration files, and no technical setup required.'
            ],
            [
                'question' => 'Can I customize the dark mode colors?',
                'answer'   => 'Yes. You can fully control background, text, link, and accent colors from the visual settings panel in real time.'
            ],
            [
                'question' => "What's included in the Pro version?",
                'answer'   => 'Pro includes advanced color controls, per-page rules, WooCommerce optimization, white labeling, and developer API access.'
            ],
            [
                'question' => 'How does auto-detection work?',
                'answer'   => 'Darklio automatically detects your visitor’s system dark mode preference and switches your site theme instantly.'
            ]
        ];

    private $icons = [
            'Logo'          => '<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g clip-path="url(#clip0_29_285)"><rect width="40" height="40" rx="3.36667" fill="white"/><rect width="40" height="40" fill="url(#pattern0_29_285)"/><path d="M25.3376 20.0001C25.3376 21.4157 24.7752 22.7734 23.7742 23.7744C22.7732 24.7754 21.4156 25.3378 20 25.3378V14.6625C21.4156 14.6625 22.7732 15.2248 23.7742 16.2258C24.7752 17.2268 25.3376 18.5845 25.3376 20.0001Z" fill="white"/><path d="M20 8.25727C22.3225 8.25727 24.5928 8.94597 26.5239 10.2363C28.455 11.5266 29.9601 13.3606 30.8489 15.5063C31.7377 17.652 31.9702 20.0131 31.5171 22.291C31.064 24.5688 29.9456 26.6612 28.3034 28.3035C26.6611 29.9457 24.5688 31.0641 22.2909 31.5172C20.013 31.9703 17.6519 31.7378 15.5062 30.849C13.3605 29.9602 11.5265 28.4551 10.2362 26.524C8.94588 24.5929 8.25718 22.3226 8.25718 20.0001C8.25011 18.456 8.54902 16.9258 9.13665 15.4979C9.72428 14.07 10.589 12.7727 11.6808 11.6809C12.7726 10.5891 14.07 9.72437 15.4979 9.13674C16.9257 8.54911 18.4559 8.2502 20 8.25727ZM29.6077 20.0001C29.5937 17.4563 28.577 15.0206 26.7782 13.2218C24.9794 11.4231 22.5438 10.4063 20 10.3923V14.6624C18.5843 14.6624 17.2267 15.2248 16.2257 16.2258C15.2247 17.2268 14.6623 18.5844 14.6623 20.0001C14.6623 21.4157 15.2247 22.7733 16.2257 23.7743C17.2267 24.7753 18.5843 25.3377 20 25.3377V29.6078C22.5438 29.5938 24.9794 28.577 26.7782 26.7783C28.577 24.9795 29.5937 22.5439 29.6077 20.0001Z" fill="white"/></g><defs><pattern id="pattern0_29_285" patternContentUnits="objectBoundingBox" width="1" height="1"><use xlink:href="#image0_29_285" transform="translate(-0.388889) scale(0.000925926)"/></pattern><clipPath id="clip0_29_285"><rect width="40" height="40" rx="3.36667" fill="white"/></clipPath><image id="image0_29_285" width="1920" height="1080" preserveAspectRatio="none" xlink:href="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAYGBgYHBgcICAcKCwoLCg8ODAwODxYQERAREBYiFRkVFRkVIh4kHhweJB42KiYmKjY+NDI0PkxERExfWl98fKcBBgYGBgcGBwgIBwoLCgsKDw4MDA4PFhAREBEQFiIVGRUVGRUiHiQeHB4kHjYqJiYqNj40MjQ+TERETF9aX3x8p//CABEIBDgHgAMBIQACEQEDEQH/xAAaAAEBAQEBAQEAAAAAAAAAAAAAAQIGBwMF/9oACAEBAAAAAPJFoAFAAAFQoAALFUClAACEAAoFCqUq0oq1aqqtqrbVtq2rbSqVQAAiESMxMxJIkCAH4i0AFAAAKRQAAUKLKKBQAhCAKAoVRSlpSrVU0q2lttVpbaq2qqqKACBIJJJEzJEhIIBfw1oAUABUFEUAAKsUoFClAAkIiwUFBVFKVSqtVS2qtWtKtttWraqrSgAAgkRJJIzJEREAH4bQAKACiFAAFgWgUFKFKAEEiAAoKooKqqppRbVpba0WtVbVtqqtUCgCBCRGUkkkkQhAD8JoAKACiKAAAKoKClFKKBARIQAKKKFKWqVapWlVbVtWtLVttq1aUAAoIQkSSJJJJCEAH4LQLBQBQigABQUCllKoooAQEJCFACqFKWqVaVVtLatW1bbVtaq1aoAKABCJIkkSSSQQIqX8BoFhQAolAABQosooVRSgWAECJBFAVQopaVVUtWqtq00trS1bdKtqxQUAAEIyiSSJJIiAB+BaAKAKAACwtAVKKFoqhRQQhAhIAqVQopaVRaqtKW2qtq21bbbVtooUAAAQjKJlJIkSEArn7QsKAKAACoqgoFC0VVFAARCBCQLZQUKWlKWqq1VtpWlttW21bbaKKAAAAiSJJEkiIkALz1oBQCgAAtigKChaUpVKAECQgQQCigpVKU0VbS1pVW2tK00tttpRQAoIAERJEkkZIhCUXnbQCgFAAFsFFlApSqLSqoAgQiECBBRRQqlKtVVWraq21bVttrVtpRQUsAVEsCESRMpJCEAHO2gKAUAAWkooBSlKVaqlAgQQiEBAAUUVVKtVS1a0WtLbVttq3TRSgooAEsQQRlJJEkEEA520WFAKAFhVAoLFKVRbVqlAEgghIIAgUFFpSmiqaVbVW2tKt1VtttUoUpKAARBBJIkkSRAEVzlosUAoAaktAKCyi0UttWqUCCIEIJBFgAFFoqlqlW1Wi22qtttrVtq0ooChKAEuRCJJGUiQgA5y0WKAoAthQsKWUFopVttWioECIEEIglIBQqilWqVatVa1Vq222rdVbSlEWiUAAGRCMxJEiQQFc3aBQFALSULClCxaKq21pVAQEEgIQRAAAqilWiq0qrVttWrbbbba0qlItJQAAEuSCSSJIiQAOb0AosUAtAKilCiiqt0ulUQAghICCCIAFFFFUqqtWltrSrbbaura0qlhalJQAACQhGUkiISALzWhYoBQLQBUpQtlFVbbbbVRUCBCEgEEEIFFBRRapbVVbVtqtVqrdVbaoGkqUAAAEQhJJEkIIBeZ0LFAUWLQBQULQVat1bpQAEQQgkAggQAooFWlVpVLbWlW2222222qC2UAAAAERBJJJEIAHM6FiioostAFBSy0FW1q6uhQCAiEEJAIEAACilpVWqW2ratttW3Vq6Wg0AAAAAEhCSRJIEAOZ0LFFiipaAUFKVUVbbda0oAAgiCEEgEBAAUKWlVapbVtq1qrbbqrbaDUoAAAAAiEJJIkgIBzOhZQsUazVAUFKVSWrbrWtFAAgQSCCEQBAAAUWlU0pVtW1bba01bbbVqWgAAAAAJCETKMoICuY0LKKiludAFBS0UK1W9atKBAEEEQggiAEABQqlUtUtq21bbatuq01VWalAAAAAAJCEkiSEAHMaBRUo1CgUWUtFWLbbvelKAQgQIJBBBIACCgVRVLSq0tWrbbbbbbbbVUAAAAAAERCJlEhAK5fRUoqUpQsUULRVS22/TelAAEQIIIgggiKgAClKUtKq2rVttq3VttttWygBQBAAASkhCSREgAvLaKlFBpFFlFC0VRbdfT6KoAICIIEEgggQlARRQpSqVbVq2tNLbdVdW1aAKAAEAAASIhMkSAK5elAspVBQUKpVFt39dqKIAQIgQQRBAgQLAoFFFpVaVVtttatttt0toBQAABAACEIiSEQRRy9LKKlLYpQUFotUuvp9qoACAgRAggiCCAQUAooWlVbVW22rbqtW22tAKAAAAgAJZZEQkkBFheWoUUGkpQKFqyrS6+31ooEAQICIIEEQQIAAoClpVWrTS2222226tq0FAAAABAAQhESRAQpy1KChalKChaUtp9Pt9LQBCyAgQEgQQIggEACgpaVVqqtttXVttt1atCgAAAACABCIhJEAF5WlBQ0iqChaUtp9fr9aqAAhAQIEQQIEQQAACiqVVqltrVW3VXVultCgAAAAAgBLLkiGUICnK0oUKoUFFpS2n1+v1tACAS5BAQJAgQIgIACgtKVapWltrVttt1bbRQAAAIUAIAM1EQkQAXlKUKFoKFKVS2r9Pt9VUQBAIgICCIEBAkAAAVSlWlVbbVurWrdW20UAAAAIKAgCXNhEJEAVylUFDQKFKVStL9Pt9bZQCCAEQEBBECAgSAAFUKVaLVtaW26XVurWhQAAAAEFAgBCIgkIUOUqgoqhQqlKW27+/1tWUuQQgIEAgIIgIECAAUFKWiratrTVtt1dVooAAAAAIUCAiLCIJABylKKFoUKUqltu/v9bVoIgIQIgAQICIEBAAAUUVSratW26rVurbbQAAAAAASggCQRCWIA5SqFDQKKUqltb+/11aqwEIIQCQAIEBEBAQAChRVKrS1bbdLq3VtqgAAAAAASggS5CEICC8nVCiqKFWiqtt+/wBtW2gIIggQIQEAICEBAigAoLSqtqtNW23V1baoACggAAAEoICQQgZA05KqFFoUUtFpq37fbWraqVCBEQCBCAgEBBBAQUAUVVKtqrbq1q6uraoAUEAAAABKECXIQgiVKvJVQotFCrRVW37fbWtWqWBIEJAICWQEBAQgBAAKKpSraW2223V1dWqAKBAAAAAAEBIIQBFOSqihaKKWlVbfp9t71bRQiEBIgEAiAQIAhACBQVSlNKW222261bqqAoACAAAAABAZCEAByVUUVRVlWi01d/be9aq2gSIQGQgIBEAgIAgIACqKVapWq1a1q6t0oFACAAAAAABAkEEADkqootFKVSq1dfX6b3batWBIggkBAQCEAgEAIAlKFKWqVpbdLrV1baBQAAEAAAAAIDIQQBXI1RRoKotKq3X1+m9a1bVUESIEJAIBAIQEAIAAApRaVWlttt3bq2goAAACAAAAAhCCAgU5GqKLRVLRat19PpvWtatqhYRIgIiAQBASxAIAQACii0VWltta1q6tKUAFQAAQAAAAIGQgIocjVFKpVFpVtv03vet3TSqBERECEQBAIBCACAAAoUpVaW21q7urVFAKgAAABABYAEEsggAORqlFoqlpVXWvpvet3VtqioIiQgghAEAgCEAEACgKpVaWtVda1dVSgVcqAIAAAIBUAEEQIAVyFUotFUtLVu9b3vd1dWqtEIiMhCBCAIAgBBAAAKFKVpWlt1d3VUoKFAAQgAACBUAEBkIBTkLRSqVS0q261ve9a1q6q1QEiRICEBBAEAgAggAUVKUq1Vttuta1VUKoAAARAAACKIAgGQQUchaKVSqWltbut73rWtW22qBEkRECEAQgBACAAQFAKKtVbbbd61VUVQAABKAggABKCAgRAAXj6pVUVTRbWta1vW9a1dWtFLBEiISCBAEEAQAQAAAUUtWra1dbulUqgAAAAAIgAACAgJABXH1SjRVLS23Wta3vWtXWltqgJEhERCAQBLBAEABAKRQpaqra1da3VVVKSgAEAAAQgAAIEAkAWuOqlLSqaLbbrWt63rV1q22qUliRIiCEQBACCACAAACiqqra1da1paqlAAABCgQASAAAQQCQFpx1opbZVWq0uta1vetXWrq2qpSIiSIgRBABAECABAUgoVSq0rV1rWlqqoAAAAAAQCQAAEEBLBQ460o0pTRbbda1re7rWtW6qrQDKJIhBIBACABBAAABVFVatt1rWlq1RSUAgAAAACAQIakECBAocepRpSrVatuta3rWta1q22qpQiSRERBEAIAIAIAIAVQpVtNXWtaW1aUAAAhQAAEBAAiaiEEAAXjlKqqVatt1bvW9a1rWrq1dFAIkiREEQQAQAIABEFFCirVq3Wtaq1ooAAAAKABAQIAEpIgQAFccpS2lNLWrq3e9a1rWrq3S1SgSJISRAgggAgAQBCygKFLVq3WtatW1RQAEAoUAAhAIIAJUiBABV44LS0q2rbq61rW9a1rVurVtUCxEkRJECAQIAIAQABQUWqq3Wt22tKUoABAoCgCAQQEJSBLIgICjXGlKqlq2tW61rW9Xd3dW3S1S1FSJJEiIQgAQQAgCFAChVLVaut2220qiwAAUFACAIARCAIJCAAVeNKWlWraturret3etXV1bbS0oEkiRERBCAAgggAACgqlVbbvVtttWqAABQoAAgAQQSEAhkIAFW8ZQ0VVq21q61vWtbu7q3Vq1aBUSRJEIkEAgixAAAAClFKW3WtW26tVSiAClKFBAABBCEIiASQEAVbeMFUqtK001d61rWtburq221VKAkiSIiIhABAgEAACqClLWrrV01bbVAAClUoAABAIQhERCWJEAgotvGDRSmqttt3d3eta1q6t1atUoUiSJEiIQggEAIAAKAoott1q3VurWgoAS1SlBQAAIEQhEiJAkSWAAtt4tVKWraturu71rWtautW222qKASRJEhCEgECAAAAKCiq1bq6t1bdKKBKi1VKFAFABCIQiIkREJEIAWrXF0paWrWrdXW9a1rWtat1ba0UoaiEiSJEIhAQEBAAFAKKVbdatt1q20oADSqUUKApRAgiIiIkSIkIiWJpnUqreLUpVqtLdXW9XW9a1q6tuqtWiiiREkSEiEASBAAAAoKKrVurbrV1aooAWrSlKAoqgCEQkJEiRIkSEQlgqrbxYUtWrbbrWrrW9a1q6t1ba0UqgEkSJESEBBIAQAKAUUVbq23V1q6UoAVpVLRRQpVAARERIkiJIkiIkIAq264oFLVXVurq61retautW6atVVKKISJEiJCCEEWCAACigKturbbrWrpRQA1VpSqUFVVKAERESREkiSJJERIRQtt1xUFLVW26urrWtb1q61dW22rVpQAkSJEiEEIEBIFAUAKW2223WtXVpQpUW1VVVKCqqqUoggkRJIkkSRJJIhIQVbda4gFVVtt1dautbu9XV1bqrpTQooliRIiJCCQQICKAAClW21pq61rVUUKFtWlVSgtWqpSgEIiSJJIkkjKSSJCEpbbdcQClW23VurrWt6u7q3VtttLSigIiRESIQkEAEAUEULVtW23WtatqlApbaVVUUVatUqlBYIiIkkkZSSSSSSQkBV1beIAqrbbbq61rW7u61bpq2rVoopFREiIkREEEBAAAFVaq21rWtXVVQoVpVVVKUVatUq0UoRBESMxmJlmSSSSRCUW23XDgLVttt1q63q7utXVttttpShqURESESIhCBIACKAqlLaturrWrbRRQulVVKopVq1S0qigBCJIkkmZJJMySSIgWtW3h0oNK1bdXV3d6utXVuq1atVSigJCIkREQhBAICkUoqrVturrV1aUUUtqqqqUotWqtVSloCiERJJJlmSZkkmZJAFtt1woLS1bq3WtXerrWrdW26VpVGgqKiIhEhIkIEAIUAopatq61q6tqqKotWlqlUKW1aqqqlUFUCIkkkkmZMyTMkkkAttt4UUVbVurrWta1q61bq22tVVFoUBEREJERECBAAUFLVW261dXVVVKUW1VVSlFWrVWrRVKUtFIRJEkzJmTMmZMyJEVVt1wgUWrbq6uta1q61dW6tW20tFKAsQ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KpVChQVQAoKEBUAUUoIKttumltVVUqiqpRaoUtlqrSlWlUqltaLbVW00q1a0ulttQRMySSeXlUq1VLVKVRQUFKKAKACFAA0AArVttttWlpVLLVFLSiqUqrSlqlUtFtWqttWqtqratttttUhGZJJPLilVVWqqlKFKFUCgAKAAABVFQFLbq221aWqpbKUpVUVRSqtKW1Si0Wraq2raq2qq21q2tVaISSSZnl1KVaWqUqlChVAUABRYAFihQCwFF1dW21atKqlKUWqKtiqFtKW1SlUqrVVqq0VpVq1bbbbbaoRJJmTy1VVS0qqUUoFKBQCgLGpSBFVKAAUFurq22rVpVsqhSrRSqUUtKq0qloqltVbaq1bVVpaturWqtBEmZJ5ZSqq0paKUUCgKLKAFiqAAACgAW3Vt1VrSlVVClVSqUpQtKq0qlotKtVbVtVbS1attttttttQhMyTywqqpS0ootlBQAoABbKAABQAAVdXVttrSqWqFFqiqpSiqUq1VKpVFqrbVaKtq1atW23VatW0hGZJ5WVVVS0oUKAoBQAKUAAAUAAFW6t1bbVqqqiirRVKopaFKtVSqVTUqrVq1atqqtWrdW22222iEkk8qVVVSlFUFSgAUChQAFBAUAAFLq6t1VtqrVFFVSlVRVUFK0pS0VVUqraq1VtWrVq226aattWkIknlNKqqVRQFAoALSUAAKAAABYFLdXVtttqrVKLSiqpSloULVVS0qi1RbVWrVtVWi1bbq1q2222wiMzylVqqKoUACgA0SgABQAAAFEUturbq21VtLSqoVaKKqilFpVLSqalUVpVq1bS1atWtW226q6W2wkSeUVaUqhQKEoAFqUAAKAAAAUAW6urbbbVtVVUopVUVVFKFpVLSqLVFW0tqraq2mi2226attttUQk8oUpVCgUAUgBaAAFAAABQAFturq221Vq1VUVVFFqilCqVS0qlpSlWrVq2lqratW3TVttt0tqxEnlBaLRQCoAqoBQAUAAKAAAAs01dW3S22rVqqKWyqKtFKFUVVUtFqirSq0VbVW1VW1dW223Vttq1ETydVKFBSywTUoABRKAABQAAAClt1bq2221VqqVSilVSilKoVaVS0pSqpatW1VWrVq2223VtulttqEnk6lFBRQAlAAoAAAKEoAAUjSVdXVumqttW1SlUUWqKKpShVpVLVFVSlq1bS1aqratt01bbq2tVbCPJiihaAAAABQAABQAACllihbq3Vtttq1bSqpQq0UUtFKFpVLVKVSlq1VqqtWrVW6attt1bbbbUR5LRVKUAAACAoAAKAAURVACUurdW23TS1aq2yqFVRSlopQWlotUpaUVotWqW1VW1V1bbdVq3Vq6VE8lLVFAAAAAAAFAAAtMqoSglLbdW6tttq1atKoqqKKtFKFKWlqilpRVqraWrS1aqtW23TVt1dLbVR5HaooKAAIAACgAAAtMlUEollK1bdW22222qtVRVUUVSqUKoqlqlKqilWraWrS0tqrbbdW26auqt0qPJFKFKAgAEACgAAAtZCqCUCUq3Vtt1bWltq1VUqiilpShVFKWqUtKKtKq1VWrS1VXS26tt1bdW21pHkhRSqRQhAAQUAAABQCoqUABV1bbqtW22rVtpSqUKtlVQtCilpVLVFWylq1VWrS0tLpdW23Vt1bpbbU8joqqlAAQgAAAAApQAAAAU1bq2226W6WrVpaKKKqlFoUoW0UtUVbKpbVVbSrSqttat0urbq26tq2eRlWpQAAEQAAACgoAAAABS3VturbbbbatVVpQqqKoqilKVSlWimpSltLVqqtUqrbbdW23VturbbV8hq1KAAABCAChQAAAAAAFLbbdW26arS1pVtFFVRSlUUoWlKWqKtlUpaqrVpbSltW26at1bbq3Vq2+QrZQAAAACFSgAAAAAAAUq26atturbbVq1opSlFUWilC0UpaoqqUpaqrVpaqmlLbq23Vturbq22vIrKAAAAAEoEUAAAAAABRV01bbq23S2tKtWiqoqi0KUWiilqlNSqKqqq1VWlq1StW226tt1bq6XS+RAAoCAAAAAAABSAAAKC22223VtttttW2qVaKUVRSi0oKWqVaKUtFq1VWlWrSrbdLdW26t1dW1fIgFEUlBAAAAAACgIAACgrS226ttumqttW1VpVKFoopaUKFtFVVFVRaW1S1VWqVpbpdW3Ta61bbb//EABoBAQEBAQEBAQAAAAAAAAAAAAEAAgMHBAb/2gAIAQIQAAAA/fkVVVVVVCVUVUEVVS1FFEAWYAyAZMmMmcZzgzkyRUqrrW9bdM1F+kgqqqqqoqqiqCiiqZqooggAgyGQMmc5znGc5znOQimbS61vWtOmqL9LZqqqqqGKqioiKKKZmqIgggLIGQyGc5znOcZwZzkCqZdOta3rTqai/TWaqqqGJKqioKIiKpWSorNEAAZAyGcmc4znGcZyZCKmV1rWt61pmov09mqqqqhKqioKCgqqlaqgiAIDIGQyYM5zjOM4znIUVUrrWtb1rS1RfqLNVVUMVVFVBQUFFNMtUVmgAsgGQyZyYznGcZxnOYIqpXWta3rWlpI/U2aqqiSqoqoKCgKqplmKs0EAAGQyZyZzjOcYzjOQAqpl1rWt61pWoP1QVVVCVVRUREUBRU0y1QURZgAyGTJnOc5xnGM4zkAippdO9a3p0tEfqoqqokqhKoKIgIqqaZagiICAyZDJnJjOcZxjGc5AKJpl1ret60rRH6uKqqKqiqiKIgAiplploIiALIZAzkznOM4zjGM5yARUzOnW9b1pWoP1kVVUVVFQVREABE0yzUxRAQAZAzkznOc4xnGMZzkAiplV1vW9aVqD9bFVUVQlUFREBkKqmWZqqIggDIGTOcmM5xnGMYznIBVVKrret60rUH66KqoqKqgqggDIVUzaqaaiICyAGTJnOc5xnGMYxgyBFVMrp3retaaqP1xVVRUVUFUEBkAqZmlpqqizAAGTJnOc5zjGcYxjBkIqiWXWta3rWloj9hmqqKiqgqIrNnJmKlmlmmqiCAyWTJkwYMYzjHPGM5CIqqW061retaWoP2OaqoqKoKiiDOcgTUs0s0lVBBkshnJnOc5xnGOeMYzkIiqmVda3rW1ag/ZZqqiiqCoigM5zkaplmaZqoiALJkM5MZznGcY54xjOSCippXTrW96dTAfs81VFFUFRFAZznJVTMs00zFEQAZDJnOc5xnGMc8YxkAiqqZda073rTSR+zzVURVBUUUGc4yFUzMrU1NRFAGQyZznOc4zjHPGOecgRFU0q61rW9aWoP2maqKKiKiBAxjAVUszK1NVVEABkM5M5xnOMY5454yZIKqqZXWta3rS1F+0zVFFUFRBQZxjIVNama1NVNURAZAyZznOcZxjHPnjGTJFFTUquta3rWpiP2uaooqCqCKM454KqptTMs1VVRAAGTJgxnGcYxz54xkAgqpmVdu9a1pqD9tmqKKCqICjGOQVU0ssyzVVFBBkDJnOc4zjGOeOfPOQIKqqVbWta1t0sB+3zVFEFURBGccsVVUzLMzNVVQQAGTJgxjOMY58+eM5AgqqaVXWta3pUrP7jNRRQVRAVnPHmRTNNKzMzVVBEAZMmc5xnOOeOfPnjOQIqhpltLreta00Wf3OaiiCqIILPLiFVS0zapmZqIogAMmcmM4zjnjlz55yBmiqpmVda1rW1qD9zmoorNRQBGPmzFTUtMszNNFURAGTOTOM4zzxz58sZyGaKKmZtK61relqD91moogqIILPzcyJqaWmZZmqqigADJnOc4zjnjlz54zkCIGoWVV1retKwX7kqIiKKAI4/MVU1NLS0tM1UUQAZM5MZxnHPHLljGchAVVSaW0uta1rUxH7ooorNRWSDHy86qaaaWlpaaSqIAAyZznGcY58+XPnnOSCKqqlVdOta1pSD92UUVmigAOHzA1MzTTMzLU1UQQBkznOc4xjny58sZyARFVTKtp1p26WA/eFFEFFGYMfJyhplppqVppamKCCyGTOcZxjHLny54wAEVVVTaV061rStGf3pRQRFAAfP8pC0y001K01aqqCIDIZznOMY58+XLnnAAVFU1M6V061p1UZ/fFFAUUAHP5OQSyzTNTMtTNVRQABnOc5xjHPly5YwGQoqqpmVdOta0rAfviiCIosxn5/lyVKtNM1NLNTTFRAGTJnGcYxy5cueMGQiIaamZ0unWtKkH78iiCIgDHx8c1NqWlqmmlmpqooADJnOcYxz58eXPGTIRRU00yrp07dTEfvyKCIiM2eHyYzUqy0tU1MzTVVEEGTOc5xjHPlx5YxkyRFVVLSzp061pag9AIoIKADPx8MA2pVmpammmamoogAyYMYxz58uPLGcmYIqqmWWdLp1rTUHoBFARQBnl8fLITpbTTUzTTTNTRQQZDOc4xjny48ueM5ACqqqlZbTp07VgPQSKM0RZLHy/PzyCqtpqalpmqmmqCAMmc5xjHLlx5YxnJmIqqmmVl06dadUWfQiIIKADn8fHGQbWmVampmmaqaSIADOc5xjny5ceWM4MkUTVUtKq6dadNQehERZiswZ4fLxwFLpVZqmmZqmqkoIMmTGcY58ePHGMZyRENTUzKy61p0tQehkQERZDHzfPywArrUqzVNTNNVVJEAZM5xjnz48OfPGc5IKqqWmZ1Lp061NGfRCICIAzy+bhzxmpdaZWZqmpmmqqiAAznOMc+XDjzxjBkioqaWmVVdOnSwHogUAUGbHD5+PLOal1pVmaappmqqqgIyZznHPnx4cueMZyFFVU0szOpdadOqLPopEZiCyc/n4ceeTMrrSqzNTVNNNVERAZznGMcuHDnzxgMlUVNUssqrp06ag9FIjMQBnl8/DlzyArt0sszVNTVTUVFGTOc4xz5fPx5455yFFVU1SrKra06VgPRgrJFmyZ4cOHPnnJLp1pVmmaqaaqqioMmc5xjlx+flz54yBUVTVMysqrrSrFn0cIswRk58fn48+eQF1p0qs1NNVNTFUUGTOc458vn48ufPOQiqK1VTNplVdLpqD0cIAgDPLj8/LljOSta060ys1U01NVUUQGc5xjnx+fjz588hBVVUzSyrKutOprJ6QEAQGccuPDlyxgKd6daVZpqqaaqqiIDOc4xy+fhy5c8ARVVVIszKqq6dNQekBAFkM45cOHLnjAU6260qs1TVTU1RFAGc4zz4/Ny48+ecxFVNVUssrLpXSsB6SBAAGMceHHlz55AXW9OtMrNVU1TVFRAGcZxy4fPy5csZIqqqqmlZlVV0uqjPpQAQBnHPjw5cuWMhVvenWlZmpqqaqqKAMmM8+Pz8OXLngIqqpqprUy2p0rpag9KAAgznHPjw48sc8gTre3WlWZqpqqkqiAM5zjn8/z8uPLGSKqqqqZmZVVdKrFn0qACyGMc+HHjy54MlWt61rSq001VU1UUAGc558vm4cePPIVFVTDU0ysquldNRn0uACyZxjlw48uXPOckLveta1KtNTVVVVBAGc45/Pw4ceOAKKqqqZmZlbSrpVgPSyAAMYxx48ePPnjIEu961p0szVVNU1BQBnOccvm4cOPPBFVVVDUzM2pVXTq1Vk9LoADOM8+HHjy588ZAl1venWlZpqqqaiiAM5zy4fPx+fljJUVVVVTTLLatWldLUZ9MiAM5zjlx48eXPnjIFO961t0q01VTVVEQGTGOXz8Pn4c8lFVRVVTTLKtpXTpmDPppAAYzjlw5ceXLGDIU63vW3SrM1VTUVBAZznn8/Dh8/HEEVVRE1M0yqqunSzAemUAZMZxx48ePLHPOchTret61pVmapqqiggM5xx+fh8/wA+MhUVRVVU0zKqrpdKsGfTSLIZzjnx5cePLnjOQCXe9b06VZmqqqoIgznPP5+HD5uOQoKoqiaqZWVV0ul1MGfTYgMmMc+PHjy5Y55yBU63venTqaWqkYigLJnnx4cPm+fOQKqIqqoamVVXS6XS0GfTiLIZzz5cuPHjzxjGQKHe9b1rTqaWqmoogAznlw4fP83LIFFRFUVVTK2lXSutKsZPTYgyZzz5cePHlzxjGQIbW963rS6hWaqoogAxjjw4fLwwZKqAqKqKaZVdK6dOlWMnpxRkyY5cuXHjy54xjIFVrW961rSzLNVVEEBnHLjw+b5ueAioKKKKomVnS6XTp1pmMnp1AGc8+fLjx5cufPOMgRLvW9b1pZlmkqgiDOefHj8/y8cZCigoqCiGpW0unTp060zBn01rIZxjlz48ePPnjGDJBLret61rU2ppmKgiM5xy48Pm+bnkIhCCiiCqmVV1p06060tBj05oM5xjly48eXLGMZzkIrWtb1vWlWWamIiAzjny4/P8vHAEUERFBEVNKrp061p1pdUZz6c0Gc458uXHly5YxjOQCG1vW9a1qVWZqIoDOefPjw+X5+eYKIIiiAiqplXTrWnWtOlYzn06qyYxjly48eXPGMZyBFWta3rW1VZaaIoM5545cfm+bjnJREEUQQRFUsrp1rWnWtaWjOfTmgznHPnx48uXPGMZyBFWta1retKrM1UUGc5xz48Pl4c8kRQQUQQBVVLK6da271pVjOfTmgznHPlx5cefPGMZyBFTrWt61rSstNREGc4xy4/N83LARRAUFAERRTSq61rW9a06UDPpzRkxjny5ceXPnjGMmQip1rWta1rUstVUAZxjny+f5uGMhUBEFQBBQVUyrrWta3rWlYyenSBnOOfLjy5csYxnOckFS61rWta0q01RAZzjHLj83DlgIoIgogCIiiiW06db1retaaA9OqDOccuXHly54xjOcgEUunWta1rSzNUAGcY58vn4cMZIiIIigCIIqCqXTrWt63rWlgz6c0GcY5cuXLlzxjGc5AKJdOtOta0rNURZznGOXH5+PLARRAURAQERQRTLp3rW9a3pYD06SyY58uXLlz54xjOcgRFOtOtOtadTVUAZxjny4cOOMhRQBRQEAURBFTOtOt63rWtNGfTmgzjny5c+XPnzzjOQAiq06dadadNMUBnOMcuPHjyzkiiAoogAKIICqp061ret61poPTWrOcc+XPlz5YxjGTIEUSrp0606ZqgDOMc+XHjy55IKgKKCAIiCshVDada1ret601HpslnOOfPlz5c8c84M5AioW06dOlVSIM5xz58uPLliAqAooIICIIshFUrrTvW9b01HprRnOOfPlz588c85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VEFFQEUUFBARBBkMmTIX7gqKqqppqqqqiqKqqCDOQDIQUVEFFRZoigoizEQFkDJkwF+4qKqqqppqqqKoqqqIjJkyAEEVEFFFBRFBEVmIAgDIZMAfuaKqqqqmqqqqiqqqgoyZyAAEVEFEVBRFBFEBARAGQznIH7mKGoaqqmqqqiqqqCqyGcgZgIioIooKKIKKLMEBEBkyZyB+4oYpqqqqmqoqqqqgqshnIGSzEVZiogqiIKKgArMRGQMmcmb/xAAcAQEBAQEBAQEBAQAAAAAAAAABAAIDBAcFBgj/2gAIAQMQAAAAxLLSzMtLKyyq6VVqgzmKllXTp1rW9a1vet73vp06b306dOm9adNURnOOfPly58sYMlT85llmWZmWVlZV0q6WoDJmqZVdOnWta3rW971vpvfTpvp06dN71rSzEBnHPny5c+WMZCq+cSyyy0stOq0yrp0umaoyZCplVdOta1rW9b3vXTe+m+m+nTp06b1p01QBnPPny58uWMZzE3zaZ1SrS0sqrK6XS6VagM5CqZV1p1rWta3re973vpvpvp06dOnTWtaWqIyYxz5c+XLGM5Kn5parUstLLKzqV0ul1pWYsmTJVMrpda063ret73ve+m+m+nXfTrvetLNUBnOOfLny5YxgCX5lalmVlmbTKqunTp1pVoDJnJVLK6dada1vet73vfTfTfTp06dOu9a0s1QGc558+XLnzxjJVr5gstqWtTMq2lXS6da06WosmcgEsqunWta3rW973vfTfTfTp06dem96VmqjJnGOXLnz5Yzkqfl6yrLaplbU6VdOnWtadMxBnJkKpVXTrWta3re97303vpvr06dOvTetKzVEZzjHPnxxyxnJU/LVlWVllZV0q6da1rWtLUQZM5ChlXTrWta1vW973vpvfTp06dOvTpvWlZoqM5xjHLlz54wBL8rW1KsrWpVXVpdadb1rWligMmchDSrp1rWta1ve976b3vp06denXp026VqSiMZxz58uWMYyVPypVlVllW0qul1rWtb3pUiAyZMwSyrrWnWt63ve99N76b69OnXr06adLLUQBjGOfLlzxnIS/KFW1alZWVXTpdad63vbqogDJkAqlV061rWt73ve+m99OnTp169Ou9aVaqoAxjHPny5Zzgpfkyqtq1LK2ldLp1rWt9N61MQGQDIESqrrWta1ve97303vp06devTr03rSs1UQZOeMcufLGclT8lVW1atNaZdLpdOtb3vpvSxWQyAGQiZdLrWnet71vpvpvfXfXr069emtaVmqKDJjnjny5YzmKfkiqqqsqqunTrWtb313taoDOQADMUqutOtb1vW99N9N9OnTp169eu9ulaqqAM5xz58+OM5Kn5GupdS6lZdLp061re+vTelogyZAAAhlXTrWt61vfTe+m+nTp169evTe3S1TVAGc4545csYAm+RLq1aVbUqunTp1re+nbprTRAZDIAAQyq61rWt63vfTfTpvp169evXfTWlpmqgMmcY58+XPAEvyDVpZ0qs6tLrTp3rfTr23pqgDJkAACqW061rWt63vfTfTpvr069e3TpvWmlqqoyGM458+XPAEvx/VptKqqq6dada1rr17ddLRAZAyAARUzrTrWta3ve+m+nTp069evXrve5WpqKsmc5xz58sYyEvx7TaV1OpdKutOta3vr37bWogMhkAAIplXWta1re976b6dOnTt169enTarNVVEZM5xzxy54yE6+OOlXU6VVdLt1rW+vb0ddTEFmyBkAAimVdOtb1ve99N9d9OvXr26dd7WWqqqAyZxzxy55zml+NulXSqup06da1vW+/p7baoAAAyAARTKunWtb3ve+nTp06devXr16b0q1VVVBnOc458uechL8a0q6VdKq6061vW+vp9O9VRAABkAAIplXTrWt73vfTp06dOvbr1673pWpqKqAznOOfPnjJU/GdLq0rpV1a061re9+j2ddTFAAAZAACqpVda1vW97306dOnXr269enTatNVVFQZznHPnzxkJfjGl1a1a1OldOta3vfX2+nTURAAGQAAKJlV1rW9b3vfTp069evbr16b1ppqqqigMZzz588ZKtfFtK6XS6VdOta1vfT1+7bVEAEGbIAEETKrrWt63vfTfTr16duvXr03pWqqqqIDOcY5455KtfFrWl0rpdLp1rW977/p9WqggAAAACCqm0uta3re99N9enXr269eu96aaqqqigznGOeMYKtfFV0ul06Vdad63vr+l61ooIAAAAAKKpV061vW976dOnXp269uvXetU1VVVUQGM4xzxgp18TXS6dLpdOtO9b6e39LbURAQAAAARFTK6da1ve99OnTr17de3XpvTNVVVVUWTOcY54zmnXxJdLu1pdLrTre99/1u+koiACAAAAiKaV061re976dOvXr269uu96mqqqqqiDOM454yE6+Irp1pdLrS61re+n6X6GliICAIAAACipldOta3vfTfXr169e3bp00zVVVVVRBnOM4xgq18QXTrS6daXWta309P6vo00EQEAQAAAUVMrp1rW976dOnXr269u3TepqqqqqqiM5xjOMAr8PXWnTrS6da1re+n6X6O1oIICACAAIIqZXTrW96306devXt17dt7WqqqpKqiDGcZxgp18NdadLrTp07d736f1++1oICAgAgAgKqmXTrW973vr069u3bt03uaqmKpiqgM4zjOci6+GOnWnWnWl1rW99P0v0t7aggIAgCACAiml06d63vfTp169u3bt02tUtRFVVUAYxnOc06+FutOnWnWtOta3v0fsenemoAiACAIAgCpmdOta1ve+nXr17du3belpaqqCqqiyZxnOc06+FOtOtOtadO9a309/6vTemoAggAICAggplV1rWt76dOnXt27duu9NLFTVBVVQGcYyBL8Kdada1p1p1t307frevpvTVkIggCAICCiqVdOtb1vp069e3bv26aWUiqZoiqoDOM5AZ+Eu3WnWnbrWtb6e39Xt01poAgggIICAoKmXTp1ve+nTr17du/bemUJaqGoJKLJjBkpfhGnWtOta1p3rXTr+p7e29aaACCCCCAIigmW06d630316du3fv10rE1NVDUFVBnOMhU/CHbrWnbt1re9+n9X09d600ABEBEBBBFEMquta10306de3fv26aZFqqqomgqgMZzmJfg7t1rWta1rWt76foe/0dN61JAARBBBBBRFUq6da3vpvr179+/XatNVVVVVQVRnOMhS/Bnbt1rWta1ve+/wCn6u/TeloLMEEQEERERVKunW97306du/fv1dM1VVVVUMFUGM5AnXwV3rWnbvWtb309f6Hp773paACCIIIIgoopl061re+nTr19HfvtVqqqqqqhgqDODMS/Bda1rWta1vWt77e72entvWtTABBBEEEREVVTpda3rpvp27ej0dXVqqKpqqqiQqDOchS/BNa1rWta3rW99PR7vX37b1pUIAggiIIiKKqVda1re+nTt39HfelYpqqqqqsqFRnBmFfgetuta3rW9b319fs9XfrvWlogAiCIgiKCqmXTrW9dN9e/f09daWBiZqqqhJs1GcmYl+B6263rWt63vff1+v09+m9umggAiIIiIiiqZ06d63vp27en0b06IqqpaqqqyoUGchS/Ata3rWtb1veuvp9Xr9HbpvaqRZCgIiIigoqZXTrW976dvR6e2nVFVVUzVVQShWcmYV+A63rWtb1ve99fV6vT6O3TenTRAEQRERFEVVNpXWt76de3p9HTTqCqqqqZqqCYrJkGtfANb1rW9b3rfTv6fV6e/XrrbpoICCCKIiKKqlV1rW99O3b1dt6UiqqqqqZqgmIyBS/ANb1vWt63vfXv6fV6O/XpvWlSCAiIIooKKqlXTreunTt6PV00sQ1VVVVTNUEkGSpf8/63ret63vfTr39Pq9Hbr03p01BAQRQURRFVKq61rfTr29XfemIqmqqqqlqiGLIFOv8AP2t63reum99O3f0+rv269Na0rEEEEREURRVLK6db307d/XvalFVU1RNVM1QJBmp1/n3W9b3re99Onb0en09+3Xe9aVggiCIiiIqKZVXWt769vV33qqKqqqqqaWKoqrISv+fd63vW973069vR6fR37dOmtqtEQERERRFRMyrp3vp17+rptqKqqqqqmpmiKYArT/nzet71ve+nTr39Hp79+vXprTpYiIIgoiiiqaWdOt76dvV33qoqqqqKmpqmYKYCpf8APut63ve99OnXv6PV37denTWtKpEQRERRFRU0qutb317+rptiiqmKqqmpqaolzFTf591vet76b6dO3b0+nv269OmtOlooIgoiiKqqZnTrW+nb0996iKqqopqqmpmqhQim/wA/a1ve976dOnbv6fR37dem9a0qxERERFFFVUyrp306d/VvaQVUlRNVNU0zVGoiqf8APut63vfTp069fR6PR37dOm960rUUEURFFRVNLOnW+nb09t6IgqmKqqpmppaq0EVN/n7Wt73vpvp27d/T379evTetaVYooKIqIqqqZV1vfT0ejpqiCqoqqqapmmZJ1BVT/n3W9b30306du3o9Hfv16dN706WqKIiiooqqmVXW+nX09dsBVUQlVTVNLSyTooqn/P2tb3vfTp069/T379+vTpvWtKsVRRBRVFVUsrre+no7dNQFFUVFU1VMzLLSxRTf5+1vW99OnTp27+j0d+vXrve3SqlFRQRVRVTSq6307d+nSM1RUFFVVU0yyyyyVE3+f9a3ve+nXp29Hf0d+vXp03rWlWqiiiIqiqaVtO99O/bejMVFEUVVVUyyysrSVVfAHet9N9OvXt37+jv169N726XU0VRQUVVVUrOtb3269d2IqiCKGKKpllZVWZoqvgLre99OnTt27+jv369d9N606VqqioKKqqmZXWt9e3To5CiiCKooqqZVZVVmSqPgbreum+vTt379+/fr06b3t0qtFVREVVVMyunfTr066MhVWSIqKIqaZ0rKqrTFHwR1re+nXr27d+/o7dOu+m9OnVqqqqIoSqaZV1rp06dN2QqoyQVRFFVSqqq6WWaA+Drre+nXr27d/R369eu971rSq1FNEUVTUsq630306JmIoAiioIKqWVdKrpZaoPhDrW99Onbr379+/Xr06b1vSqs1VREVUzSq61vfTpqyAVAFFEEUVTM6V0q6WWgPhTrW99OvXt279+/Xr03vetOllqqkiimmZVdb3ve3IBUAFRQQUVVKzp0unSsxB8NXW+m+vbr379u/Xp06b1t0qtNVVFVVMsunet76JkgKMxRRBBRVVLOnWl06VqI+HOtb306de3fv37denTe960urU1VNRVVMyrp3re9WQgizFEFEBRVEzaXTrTp0qUHxDTre+nXr27d+/br06b3ra6VapqaKqpZlda3re3OQiIAqzRQERUVU6V3pda0rRHxJdb6b69e3fv269eu973rSqs1TTRVNLKutb3ps5IIgKCKICiiKqbTrTrWnTpqD4o61rp06du3bv269enTet7VdS1NNTVVMy6db1pTIEBBQRRAURFETNrTrWtadK0Hxddb3069u3bt269em973p02pZppqpqllXWtumzkCCCgiKAoCoiKlXWta1rTppD41ad76duvbt27devTe961pVWZqaammmXTrTpTJkggiCiIIgooCqlda1rWta01R8dnW99enbt27devXfTetbVVZaammZpZXWldBnJAREFERBBFEBVUuta1rWtq0Xx9db3069u3Xt169Om971p0rNqmmmaWZVVdMGcwQRBRBQVmKICKqtOta1vWnTRfIl1vfTr17duvXr06b3rWtKrLTNLTMrLOlWyZAggiiCiICiCCBqdOta1rWtNV8lXW99Onbt169evTe963pVWWaZaZlZlVVMmQiAiiCoCCKCAgalda1retK0fKbWtdN9e3Xr169em963rS6lZalaZlllVVDIZIgoiCoCCKCIAqqXWta3p06q+V2ne+nTt269enXfTW9a1pVlmmVppVllVrJkAoIiCogIiCICCJrWnWtbdOpvlq71vp07devXp13ve9a0qrLTSszLMqssGcgUERBUQQRBFABBNOnWta1rS18xXW99Onbr069d9N71rWnTKzNSrMyssrMZyZgiIgqIIIgoIIAqpXWta3pVvmi63vfXr169Ou+m9b1p0rLMzTOpmVllqM5AIiIKKIIKAigAgqm061relV+brre99evTr06dOmt7dadSszUsyrKzNqqznIEREFFEQRBEQEBEUzp1t2um+drre99evTp1306a3rWnTKzMzTKrLMs0ZyAEUBRREQQRFAAQRTLp3rWnU/Pl1ve+vTp16b6dNa26dLKzTMzLKrMzWc5AIoCiiKAgiEAgIIJlda1rWlv4J073vp16dOnTe961p0qrNM0zKyrNLBgACIKIqIIgISzEZgIGmda1rWtT/Cuta3031306dN9HW3TpZZmaaZVtTNNWc5AIoIiiiCCKICAICKmdOtutL/EOta3vp06b6dN9HWtOlWZlqaVllZpozkyEQVERRBWYigiMwQFEy61rTrT/ABlrWt9N9N9Om971rTpVWa1UzWqW1M1NnOTMEFRERUEECBEAQEETK61rWl/j9Otb3vp06b3venTrSrNLTUysss01nOcgQVERFEQRQQUGaAIgrVrTrbp/k11vW99N9Om9bdadKrSzNNLM2pmqs5zkgEiIiiiAigKAICCCqXWta0v8uutb3vpvpvetunSqrMzU0syyzVGc5ACoiKIogiIIoAgICIpXW3Wn+Z1p3re+m973vS6dKrM000zMq01RgwEFFBRFFAUBFAQBBBBMuta1p/nV1vW97303rW1dLpmlppplmVpqs5zkCIoiIooCKAqAICAIgZtuta1+A61rW973vetbV0qzLTTTMzLM1Gc5ACKIiIqgIgiiALMQBBU2ta1p/Eda1vW973rW9NpVWWmmmaZlamjOcAEUREUUQRWYoggCAIIKnTt1r8fTrW9b3reta0rpVmaZqZmllpoM5yAFERFFBQUBUQEBAEEBS61rT+XrTvWt63rWtqqq0rTUzNMszFGM5AiIiiKCigIorMFmAIgAmda07/N1rWta3retO1W1Ky01LU0yzVVnOAAiKCigoigKIiAIAgICp061rxOta1vWta06dSqstNUtTNLNVWcZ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"/></defs></svg>',
            'Dark'          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>',
            'Light'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path></svg>',
            'Users'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'Love'          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>',
            "Star"          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>',
            'Check'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M20 6 9 17l-5-5"></path></svg>',
            'RightArrow'    => '<svg class="{{class}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
            'RightArrow2'   => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>',
            'Zap'           => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path></svg>',
            'Moon'          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>',
            'Palette'       => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path></svg>',
            'Settings'      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>',
            'Code'          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>',
            'Gauge'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="m12 14 4-4"></path><path d="M3.34 19a10 10 0 1 1 17.32 0"></path></svg>',
            'Eye'           => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>',
            'Smartphone'    => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg>',
            'Globe'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>',
            'Shield'        => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path></svg>',
            'Layers'        => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"></path><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"></path><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"></path></svg>',
            'Workflow'      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><rect width="8" height="8" x="3" y="3" rx="2"></rect><path d="M7 11v4a2 2 0 0 0 2 2h4"></path><rect width="8" height="8" x="13" y="13" rx="2"></rect></svg>',
            "Sparkle"       => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path><path d="M20 3v4"></path><path d="M22 5h-4"></path><path d="M4 17v2"></path><path d="M5 18H3"></path></svg>',
            "Bug"           => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="m8 2 1.88 1.88"></path><path d="M14.12 3.88 16 2"></path><path d="M9 7.13v-1a3.003 3.003 0 1 1 6 0v1"></path><path d="M12 20c-3.3 0-6-2.7-6-6v-3a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v3c0 3.3-2.7 6-6 6"></path><path d="M12 20v-9"></path><path d="M6.53 9C4.6 8.8 3 7.1 3 5"></path><path d="M6 13H2"></path><path d="M3 21c0-2.1 1.7-3.9 3.8-4"></path><path d="M20.97 5c0 2.1-1.6 3.8-3.5 4"></path><path d="M22 13h-4"></path><path d="M17.2 17c2.1.1 3.8 1.9 3.8 4"></path></svg>',
            "Lock"          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
            "UserCheck"     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><polyline points="16 11 18 13 22 9"></polyline></svg>',
            "Database"      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5V19A9 3 0 0 0 21 19V5"></path><path d="M3 12A9 3 0 0 0 21 12"></path></svg>',
            "File"          => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>',
            "Scale"         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>',
            "CircleCheck"   => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>',
            "Alert"         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>',
            "Rocket"        => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path></svg>',
            "ThumbsUp"      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M7 10v12"></path><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"></path></svg>',
            "MessageSquare" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>',
            "Clock"         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
            "Download"      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg>',
            "Domain"        => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a15 15 0 0 1 0 18"/><path d="M12 3a15 15 0 0 0 0 18"/><path d="M16 10l2 2 4-4"/></svg>',
            "Calender"      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><circle cx="16" cy="16" r="3"/><path d="M16 15v2l1 1"/></svg>',
            "Delete"        => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9.845 12.176" class="{{class}}"><g id="delete-button-svgrepo-com" transform="translate(-46.155 0.003)" fill="currentColor"><g id="Group_1" data-name="Group 1" transform="translate(46.155)"><path id="Path_1" data-name="Path 1" d="M54.608,1.458H52.714a1.647,1.647,0,0,0-3.273,0H47.546a1.392,1.392,0,0,0-1.391,1.391V2.92a1.392,1.392,0,0,0,.879,1.292v6.57a1.392,1.392,0,0,0,1.391,1.391h5.3a1.392,1.392,0,0,0,1.391-1.391V4.213A1.392,1.392,0,0,0,56,2.921V2.849a1.392,1.392,0,0,0-1.392-1.391ZM51.077.66a.99.99,0,0,1,.97.8h-1.94a.99.99,0,0,1,.97-.8Zm3.384,10.123a.732.732,0,0,1-.731.731H48.425a.732.732,0,0,1-.731-.731V4.311h6.767Zm.879-7.862a.732.732,0,0,1-.731.731H47.546a.732.732,0,0,1-.731-.731V2.849a.732.732,0,0,1,.731-.731h7.063a.732.732,0,0,1,.731.731V2.92Z" transform="translate(-46.155)" fill="currentColor"/><path id="Path_2" data-name="Path 2" d="M158.4,253.944a.33.33,0,0,0,.33-.33V249.9a.33.33,0,1,0-.66,0v3.713a.33.33,0,0,0,.33.331Z" transform="translate(-155.251 -243.273)" fill="currentColor"/><path id="Path_3" data-name="Path 3" d="M228.475,253.944a.33.33,0,0,0,.33-.33V249.9a.33.33,0,0,0-.66,0v3.713a.33.33,0,0,0,.33.331Z" transform="translate(-223.553 -243.273)" fill="currentColor"/><path id="Path_4" data-name="Path 4" d="M298.544,253.944a.33.33,0,0,0,.33-.33V249.9a.33.33,0,0,0-.66,0v3.713a.33.33,0,0,0,.33.331Z" transform="translate(-291.854 -243.273)" fill="currentColor"/></g></g></svg>',
            "Close"         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="{{class}}"><path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            "Mail" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>',
            "Send" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{class}}"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>',
            "Menu" => '<svg width="64px" height="64px" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" class="{{class}}"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M3 7C3 6.44771 3.44772 6 4 6H24C24.5523 6 25 6.44771 25 7C25 7.55229 24.5523 8 24 8H4C3.44772 8 3 7.55229 3 7Z" fill="currentColor"></path><path d="M3 14C3 13.4477 3.44772 13 4 13H24C24.5523 13 25 13.4477 25 14C25 14.5523 24.5523 15 24 15H4C3.44772 15 3 14.5523 3 14Z" fill="currentColor"></path><path d="M4 20C3.44772 20 3 20.4477 3 21C3 21.5523 3.44772 22 4 22H24C24.5523 22 25 21.5523 25 21C25 20.4477 24.5523 20 24 20H4Z" fill="currentColor"></path></g></svg>',
            "Copy" => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" class="{{class}}"><path d="M9 15C9 12.1716 9 10.7574 9.87868 9.87868C10.7574 9 12.1716 9 15 9L16 9C18.8284 9 20.2426 9 21.1213 9.87868C22 10.7574 22 12.1716 22 15V16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H15C12.1716 22 10.7574 22 9.87868 21.1213C9 20.2426 9 18.8284 9 16L9 15Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9999 9C16.9975 6.04291 16.9528 4.51121 16.092 3.46243C15.9258 3.25989 15.7401 3.07418 15.5376 2.90796C14.4312 2 12.7875 2 9.5 2C6.21252 2 4.56878 2 3.46243 2.90796C3.25989 3.07417 3.07418 3.25989 2.90796 3.46243C2 4.56878 2 6.21252 2 9.5C2 12.7875 2 14.4312 2.90796 15.5376C3.07417 15.7401 3.25989 15.9258 3.46243 16.092C4.51121 16.9528 6.04291 16.9975 9 16.9999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'
        ];

    public function getIcon( $name, $className = '' )
    {
        if ( !isset( $this->icons[$name] ) ) {
            return '';
        }

        $svg = $this->icons[$name];

        $className = htmlspecialchars( $className, ENT_QUOTES, 'UTF-8' );

        return str_replace( '{{class}}', $className, $svg );
    }

    public function getAllIcons()
    {
        return $this->icons;
    }


    public function makeNotifyText( $array )
    {
        $response = "";
        foreach ( $array as $code ) {
            $response_msg = $this->resCode( $code );
            if ( strlen( $response_msg['msg'] ) > 1 ) {
                $response = $response . "
				<div class='alert " . $response_msg['type'] . "'>
					<a class='close' data-dismiss='alert' href='#'>×</a>" . $response_msg['msg'] . "
				</div>
			";
            }

        }
        return $response;
    }

    public function resCode( $code )
    {
        switch ( $code ) {
            case "101":
                return array( 'msg' => 'Something went wrong', 'type' => 'alert-danger' );
                break;
            case "102":
                return array( 'msg' => 'Email already exits', 'type' => 'alert-danger' );
                break;
            case "103":
                return array( 'msg' => 'Password length should be 8 or greater.', 'type' => 'alert-danger' );
                break;
            case "104":
                return array( 'msg' => 'Great. Check your email to confirm.', 'type' => 'alert-success' );
                break;
            case "105":
                return array( 'msg' => 'Email already confirmed.', 'type' => 'alert-success' );
                break;
            case "106":
                return array( 'msg' => 'Invalid confirmation link.', 'type' => 'alert-danger' );
                break;
            case "107":
                return array( 'msg' => 'Email confirmed. Login to your account', 'type' => 'alert-success' );
                break;
            case "108":
                return array( 'msg' => 'Invalid account credentials.', 'type' => 'alert-danger' );
                break;
            case "109":
                return array( 'msg' => "Verification mail sent to the Institute, you'll be informed once they verify your registration.", 'type' => 'alert-success' );
                break;
            case "110":
                return array( 'msg' => "Please Check your email.", 'type' => 'alert-success' );
                break;
            case "111":
                return array( 'msg' => "Both Field value are not match.", 'type' => 'alert-danger' );
                break;
            case "112":
                return array( 'msg' => "Successfully updated.", 'type' => 'alert-success' );
                break;
            case "113":
                return array( 'msg' => "Don't input the same value.", 'type' => 'alert-danger' );
            case "114":
                return array( 'msg' => "Successfully recorded.", 'type' => 'alert-success' );
            case "115":
                return array( 'msg' => 'Please input all the field.', 'type' => 'alert-danger' );
                break;
            case "116":
                return array( 'msg' => "Password length must be 8 or more.<br>Password must contain at least one character and one digit.", 'type' => 'alert-danger' );
                break;
            case "117":
                return array( 'msg' => "Name length must be 3 or more.<br>Name can contain only contain characters, dot, hyphen, single quotation and space.", 'type' => 'alert-danger' );
                break;
            case "118":
                return array( 'msg' => 'Invalid Email Address.', 'type' => 'alert-danger' );
                break;

        }
    }


    public function schemaMarkupGenerator($page_url, $page_title, $pageType, $data = Null){

        $organization = array(
            "@context" => "https://schema.org/",
            "@type" => "Organization",
            "name" => "Darklio",
            "url" => $this->host,
            "logo" => $this->host."assets/img/schema/schema_logo.png",
            "description" => "Darklio - AI-Powered Dark Mode plugin for WordPress.",
            "sameAs" => array(
                "https://www.facebook.com/darklio.official",
                "https://www.youtube.com/@darklio_official",
                "https://www.linkedin.com/company/darklio",
                "https://x.com/darklioOfficial"
            ),
            "contactPoint" => array(
                "@type" => "ContactPoint",
                "telephone" => "+880-171-407-2390",
                "contactType" => "customer service"
            )
        );





        $product_all = array(
            "@context" => "https://schema.org/",
            "@type" => "Product",
            "name" => "Darklio - AI-Powered Dark Mode plugin for WordPress.",
            "image" => $this->host."assets/img/schema/schema_logo.png",
            "description" => "Darklio is an AI-powered dark mode plugin for WordPress that intelligently converts light websites into dark mode while preserving your brand’s theme colors.",
            "brand" => array(
                "@type" => "Thing",
                "name" => "Darklio"
            ),
            "offers" => array(
                "@type" => "Offer",
                "availability" => "https://schema.org/InStock",
                "price" => "19.00",
                "priceCurrency" => "USD"
            ),
            "review" => array(
                array(
                    "@context" => "https://schema.org/",
                    "@type" => "Review",
                    "author" => array(
                        "@context" => "https://schema.org/",
                        "@type" => "Person",
                        "name" => "Ferdousur Rahman",
                    ),
                    "datePublished" => "January 6, 2026, 10:05 p.m.",
                    "reviewBody" => "I am super impressed with Darklio. The setup process is incredibly simple, and the step-by-step videos are short and easy to follow. Darklio converted my website from light to dark mode automatically while perfectly matching my theme colors. Customer support was fast and helpful, responding within hours and resolving my questions quickly. Highly recommended for anyone looking to add dark mode to their WordPress site.",
                    "name" => "Best AI dark mode plugin for WordPress",
                    "reviewRating" => array(
                        "@type" => "Rating",
                        "ratingValue" => "5",
                        "bestRating" => "5",
                        "worstRating" => "1",
                    )
                ),
                array(
                    "@context" => "https://schema.org/",
                    "@type" => "Review",
                    "author" => array(
                        "@context" => "https://schema.org/",
                        "@type" => "Person",
                        "name" => "Ragib Anjum",
                    ),
                    "datePublished" => "November 12, 2025, 06:12 p.m.",
                    "reviewBody" => "Darklio is an excellent AI-powered dark mode plugin. It instantly transformed my WordPress website into a beautiful dark version without breaking the design. The color adaptation is smart and looks natural with my existing theme. Performance is smooth and the support team is very responsive and professional.",
                    "name" => "Smart and beautiful dark mode solution",
                    "reviewRating" => array(
                        "@type" => "Rating",
                        "ratingValue" => "5",
                        "bestRating" => "5",
                        "worstRating" => "1",
                    )
                ),
                array(
                    "@context" => "https://schema.org/",
                    "@type" => "Review",
                    "author" => array(
                        "@context" => "https://schema.org/",
                        "@type" => "Person",
                        "name" => "Israfil Mahmud",
                    ),
                    "datePublished" => "October 23, 2025, 09:26 p.m.",
                    "reviewBody" => "The Darklio team is very enthusiastic and supportive. Even though my English is not very strong, they helped me understand how to properly set up dark mode on my website. Darklio works perfectly and automatically applies dark mode while keeping the design consistent. Thank you, Darklio team!",
                    "name" => "Great support and excellent dark mode",
                    "reviewRating" => array(
                        "@type" => "Rating",
                        "ratingValue" => "5",
                        "bestRating" => "5",
                        "worstRating" => "1",
                    )
                )
            ),
            "aggregateRating" => array(
                "@type" => "AggregateRating",
                "ratingValue" => "4.5",
                "bestRating" => "4.5",
                "worstRating" => "3",
                "ratingCount" => "12"
            )
        );



        if($pageType == "home"){
            $output = "
            <script type=\"application/ld+json\" data-hid=\"pdp-schema\">".json_encode($product_all, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)."</script>
            <script type=\"application/ld+json\" data-hid=\"organization-schema\">".json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)."</script>
            ";
            return $output;
        }else{
            $output = "
            <script type=\"application/ld+json\" data-hid=\"organization-schema\">".json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)."</script>
            ";
            return $output;
        }
    }


    public function getPriceItem($priceId){
        foreach ($this->pricing_list as $key => $value) {
            if($value['priceId'] == $priceId){
                return $value;
            }
        }
        return Null;
    }

    public function generateLicenseKey() {
        return strtoupper(
            implode('-', [
                bin2hex(random_bytes(3)),
                bin2hex(random_bytes(3)),
                bin2hex(random_bytes(3)),
                bin2hex(random_bytes(3)),
            ])
        );
    }

}