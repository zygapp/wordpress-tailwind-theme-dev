<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-gray-50 text-gray-900 antialiased'); ?>>
<?php wp_body_open(); ?>

<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-4">
        <nav class="flex items-center justify-between">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="text-xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                <?php bloginfo('name'); ?>
            </a>

            <?php if (has_nav_menu('primary')) : ?>
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex items-center gap-6',
                    'fallback_cb'    => false,
                    'link_before'    => '<span class="hover:text-blue-600 transition-colors">',
                    'link_after'     => '</span>',
                ]);
                ?>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="min-h-screen">
