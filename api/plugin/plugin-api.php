<?php
require_once('../../Config.php');


$update = array(
    'name' => 'Darklio',
    'slug' => 'darklio-pro',
    'author' => "<a href='".HOST."'>Darklio</a>",
    'author_profile' => "https://profiles.wordpress.org/darklio",
    'version' => PRO_PLUGIN_VERSION,
    'download_url' => FILE_DIR."/darklio-pro-".PRO_PLUGIN_VERSION.".zip",
    'requires' => "4.8",
    'tested' => "6.4",
    'requires_php' => "5.4",
    'last_updated' => "2026-02-07 00:00:00",
    'sections' => array('description' => '<h4>Darklio is an AI-powered dark mode plugin for WordPress that intelligently converts light websites into dark mode while preserving your brand’s theme colors.</h4>
<p>Dark mode, also known as night mode, is a display setting that changes your website color scheme to reduces the amount of white light coming from a screen significantly and helps reduce eye strain.</p>
<p>As a website owner, you might want to consider adding dark mode to your website and making it easy for your visitors to enjoy your content without straining their eyes. Darklio can make doing so easy, and give you a bit more control over your site’s appearance and usability by creating a dark version of your website. Darklio allows your visitors who prefer browsing in dark mode to enable the option via a floating switch in your website.</p>',
                        'installation' => 'Download "Darklio" and then extract the zip file and just drop the contents in the wp-content/plugins/ directory of your WordPress installation and then activate the Plugin from Plugins page.',
                        'changelog' => '<p>1. Plugin has been modified to make cit compatible to latest WordPress version.</p><p>2. Some dark making techniques have been updated.</p>'),
    'banners' => array('low' => IMG_DIR.'/plugin/plugin-api-banner-772x250.png',
                       'high' => IMG_DIR.'/plugin/plugin-api-banner-1544x500.png'),
);

header( 'Content-Type: application/json' );
echo json_encode( $update );