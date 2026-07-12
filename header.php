<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php 
                        $logo_url = function_exists('get_field') && get_field('header_logo', 'option') ? get_field('header_logo', 'option') : get_template_directory_uri() . '/assets/logo.png';
                    ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>">
                </a>
            </div>
            
            <nav class="navbar">
                <button class="menu-toggle" id="mobile-menu-btn" aria-label="Toggle Menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 18L20 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M4 12L20 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M4 6L20 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-links',
                        'menu_id'        => 'nav-links',
                    ) );
                } else {
                ?>
                <ul class="nav-links" id="nav-links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="active">الرئيسية</a></li>
                    <li><a href="#about">من نحن</a></li>
                    <li><a href="#services">خدماتنا</a></li>
                    <li><a href="#coverage">مناطق التغطية</a></li>
                    <li><a href="#contact">تواصل معنا</a></li>
                    <?php 
                        $whatsapp_number = function_exists('get_field') && get_field('whatsapp_number', 'option') ? get_field('whatsapp_number', 'option') : '966506939654';
                        $whatsapp_link = "https://wa.me/" . $whatsapp_number;
                    ?>
                    <li class="mobile-only-btn"><a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-outline-sm">احجز الان</a></li>
                </ul>
                <?php } ?>
            </nav>

            <div class="header-action">
                <?php 
                    $whatsapp_number = function_exists('get_field') && get_field('whatsapp_number', 'option') ? get_field('whatsapp_number', 'option') : '966506939654';
                    $whatsapp_link = "https://wa.me/" . $whatsapp_number;
                ?>
                <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-outline-sm">احجز الان</a>
            </div>
        </div>
    </header>
