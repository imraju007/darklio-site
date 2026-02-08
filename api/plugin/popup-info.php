<?php
require_once('../../Config.php');

$update = array(
    'type' => 'promotion',
    'title' => 'Great Offer',
    'message' => 'Upgrade to Pro for more features',
    'image' => IMG_DIR . '/plugin/promotion-imge.jpg',
    'offer' => '35% OFF',
    'start_date' => '2021-01-01',
    'end_date' => '2021-12-31',
    'discount_code' => 'PRO35',
    'actions' => array(
        'label' => 'Claim 35% Discount',
        'link' => 'https://darklio.com/pricing/'
    ),
    'demo_link' => 'https://darklio.com/pricing/'
);

$update = array(
    'type' => 'pro-popup',
    'action_link' => 'https://darklio.com/pricing/'
);

header( 'Content-Type: application/json' );
echo json_encode( $update );
