<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $seo_head_title; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">

    <meta name='description' content="Darklio is an AI-powered dark mode plugin for WordPress that intelligently converts light websites into dark mode while preserving your brand’s theme colors."/>
    <link rel="canonical" href="<?php echo $host; ?>" />
    <meta property="og:locale" content="en_US" />
    <meta property='og:type' content="website" />
    <meta property='og:title' content="Darklio - AI-Powered Dark Mode plugin for WordPress."/>
    <meta property='og:description' content="Darklio is an AI-powered dark mode plugin for WordPress that intelligently converts light websites into dark mode while preserving your brand’s theme colors." />
    <meta property="og:url" content="<?php echo $host; ?>" />
    <meta property="og:site_name" content="Darklio" />
    <meta property="og:image" content="<?php echo $host . "assets/img/cover.png"; ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Darklio - AI-Powered Dark Mode plugin for WordPress." />
    <meta name="twitter:description" content="Darklio is an AI-powered dark mode plugin for WordPress that intelligently converts light websites into dark mode while preserving your brand’s theme colors." />
    <meta name="twitter:image" content="<?php echo $cover_image ?? $host . "/assets/img/cover.png"; ?>" />

    <link rel="icon" type="image/png" href="<?php echo $host; ?>assets/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo $host; ?>assets/img/favicon/favicon.svg" />
    <link rel="shortcut icon" href="<?php echo $host; ?>assets/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $host; ?>assets/img/favicon/apple-touch-icon.png" />
    <link rel="manifest" href="<?php echo $host; ?>assets/img/favicon/site.webmanifest" />


    <script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>

    <?php if (!empty($styles) && is_array($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?php echo $host; ?>assets/css/<?php echo htmlspecialchars($style); ?>.css">
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($schema_markup)){ ?>
        <?php echo $schema_markup; ?>
    <?php } ?>
</head>
<body>
<div class="main_container">
