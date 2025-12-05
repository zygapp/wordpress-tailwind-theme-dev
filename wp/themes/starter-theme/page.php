<?php get_header(); ?>

<article <?php post_class('max-w-4xl mx-auto px-4 py-12'); ?>>
    <?php while (have_posts()) : the_post(); ?>
        <header class="mb-8">
            <h1 class="text-4xl font-bold text-balance">
                <?php the_title(); ?>
            </h1>
        </header>

        <?php if (has_post_thumbnail()) : ?>
            <figure class="mb-8 rounded-xl overflow-hidden">
                <?php the_post_thumbnail('full', ['class' => 'w-full h-auto']); ?>
            </figure>
        <?php endif; ?>

        <div class="prose prose-lg max-w-none">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</article>

<?php get_footer(); ?>
