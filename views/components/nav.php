<nav class="site-header">
    <div class="nav-container">
        <div class="nav-header-inner">
            <a href="<?= $host; ?>" class="nav-logo">
                <img src="<?= $host; ?>styles/img/logo_full.png" class="nav-logo-icon" alt="Darklio Logo"/>
            </a>

            <div class="nav-links hidden-mobile">
                <a href="<?= $host; ?>" class="<?php echo ($selected == 'home' ? 'active' : '') ?>">Home</a>
                <a href="<?= $host; ?>features" class="<?php echo ($selected == 'features' ? 'active' : '') ?>">Features</a>
                <a href="<?= $host; ?>pricing" class="<?php echo ($selected == 'pricing' ? 'active' : '') ?>">Pricing</a>
                <a href="<?= $host; ?>faq" class="<?php echo ($selected == 'faq' ? 'active' : '') ?>">FAQ</a>
<!--                <a href="--><?php //echo $host; ?><!--docs" class="--><?php //echo ($selected == 'docs' ? 'active' : '') ?><!--">Docs</a>-->
                <a href="<?= $host; ?>about" class="<?php echo ($selected == 'about' ? 'active' : '') ?>">About</a>
                <a href="<?= $host; ?>contact-us" class="<?php echo ($selected == 'contact-us' ? 'active' : '') ?>">Contact Us</a>
            </div>

            <div class="nav-header-actions hidden-mobile">
                <?php if(isset($isLoggedIn) && $isLoggedIn): ?>
                    <a href="<?= $host; ?>dashboard" class="btn btn-ghost">Dashboard</a>
                <?php else: ?>
                    <a href="<?= $host; ?>login" class="btn btn-ghost">Log In</a>
                <?php endif; ?>

                <a href="https://wordpress.org/plugins/darklio/" target="_blank" class="btn btn-primary">Download Free</a>
            </div>
            <div class="mobile-nav-btn hidden-desktop" id="mobileMenuBtn">
                <svg width="64px" height="64px" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" class="mobile-nav-menu nav-close"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M3 7C3 6.44771 3.44772 6 4 6H24C24.5523 6 25 6.44771 25 7C25 7.55229 24.5523 8 24 8H4C3.44772 8 3 7.55229 3 7Z" fill="currentColor"></path><path d="M3 14C3 13.4477 3.44772 13 4 13H24C24.5523 13 25 13.4477 25 14C25 14.5523 24.5523 15 24 15H4C3.44772 15 3 14.5523 3 14Z" fill="currentColor"></path><path d="M4 20C3.44772 20 3 20.4477 3 21C3 21.5523 3.44772 22 4 22H24C24.5523 22 25 21.5523 25 21C25 20.4477 24.5523 20 24 20H4Z" fill="currentColor"></path></g></svg>
                <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mobile-nav-menu nav-open"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z" fill="currentColor"></path> </g></svg>
            </div>
        </div>
        <div class="mobile-nav-container hidden-desktop" id="mobileMenuContent">
            <div class="mobile-nav-links">
                <a href="<?= $host; ?>" class="<?php echo ($selected == 'home' ? 'active' : '') ?>">Home</a>
                <a href="<?= $host; ?>features" class="<?php echo ($selected == 'features' ? 'active' : '') ?>">Features</a>
                <a href="<?= $host; ?>pricing" class="<?php echo ($selected == 'pricing' ? 'active' : '') ?>">Pricing</a>
                <a href="<?= $host; ?>faq" class="<?php echo ($selected == 'faq' ? 'active' : '') ?>">FAQ</a>
                <!--                <a href="--><?php //echo $host; ?><!--docs" class="--><?php //echo ($selected == 'docs' ? 'active' : '') ?><!--">Docs</a>-->
                <a href="<?= $host; ?>about" class="<?php echo ($selected == 'about' ? 'active' : '') ?>">About</a>
                <a href="<?= $host; ?>contact-us" class="<?php echo ($selected == 'contact-us' ? 'active' : '') ?>">Contact Us</a>
            </div>
            <div class="mobile-nav-header-actions">
                <?php if(isset($isLoggedIn) && $isLoggedIn): ?>
                    <a href="<?= $host; ?>dashboard" class="btn btn-ghost">Dashboard</a>
                <?php else: ?>
                    <a href="<?= $host; ?>login" class="btn btn-ghost">Log In</a>
                <?php endif; ?>

                <a href="https://wordpress.org/plugins/darklio/" target="_blank" class="btn btn-primary">Download Free</a>
            </div>
        </div>
    </div>
</nav>