<?php get_header(); ?>

<div class="max-w-4xl mx-auto px-4 py-24 text-center">
    <h1 class="text-6xl font-bold text-gray-300 mb-4">404</h1>
    <h2 class="text-2xl font-bold mb-4">Page Not Found</h2>
    <p class="text-gray-600 mb-8">
        The page you're looking for doesn't exist or has been moved.
    </p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
        Back to Home
    </a>
</div>

<?php get_footer(); ?>
