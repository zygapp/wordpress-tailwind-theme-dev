<?php get_header(); ?>

<article <?php post_class('max-w-4xl mx-auto px-4 py-12'); ?>>
    <?php while (have_posts()) : the_post(); ?>
        <header class="mb-8">
            <h1 class="text-4xl font-bold mb-4 text-balance">
                <?php the_title(); ?>
            </h1>
            <div class="flex items-center gap-4 text-gray-500">
                <time datetime="<?php echo get_the_date('c'); ?>">
                    <?php echo get_the_date(); ?>
                </time>
                <span><?php the_author(); ?></span>
                <?php if (has_category()) : ?>
                    <span><?php the_category(', '); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <?php if (has_post_thumbnail()) : ?>
            <figure class="mb-8 rounded-xl overflow-hidden">
                <?php the_post_thumbnail('full', ['class' => 'w-full h-auto']); ?>
            </figure>
        <?php endif; ?>

        <div class="prose prose-lg max-w-none">
            <?php the_content(); ?>
        </div>

        <?php if (has_tag()) : ?>
            <footer class="mt-8 pt-8 border-t border-gray-200">
                <div class="flex flex-wrap gap-2">
                    <?php the_tags('<span class="text-gray-500">Tags:</span> ', ' '); ?>
                </div>
            </footer>
        <?php endif; ?>

        <nav class="mt-8 flex justify-between">
            <?php
            previous_post_link('<div class="text-left">%link</div>', '&larr; %title');
            next_post_link('<div class="text-right">%link</div>', '%title &rarr;');
            ?>
        </nav>

        <?php if (comments_open() || get_comments_number()) : ?>
            <section class="mt-12">
                <?php comments_template(); ?>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</article>

<?php get_footer(); ?>
