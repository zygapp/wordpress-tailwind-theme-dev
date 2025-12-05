<?php get_header(); ?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <?php if (have_posts()) : ?>
                <div class="space-y-8">
                    <?php while (have_posts()) : the_post(); ?>
                        <article <?php post_class('bg-white rounded-xl shadow-sm overflow-hidden'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="block aspect-video overflow-hidden">
                                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-300']); ?>
                                </a>
                            <?php endif; ?>

                            <div class="p-6">
                                <header class="mb-4">
                                    <h2 class="text-2xl font-bold mb-2">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-blue-600 transition-colors">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time datetime="<?php echo get_the_date('c'); ?>">
                                            <?php echo get_the_date(); ?>
                                        </time>
                                        <span><?php the_author(); ?></span>
                                    </div>
                                </header>

                                <div class="text-gray-600 mb-4">
                                    <?php the_excerpt(); ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                    Read More
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <nav class="mt-8">
                    <?php
                    the_posts_pagination([
                        'mid_size'  => 2,
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                        'class'     => 'flex items-center gap-2',
                    ]);
                    ?>
                </nav>
            <?php else : ?>
                <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                    <h2 class="text-2xl font-bold mb-4">No posts found</h2>
                    <p class="text-gray-600">There are no posts to display yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <aside class="lg:col-span-1">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</div>

<?php get_footer(); ?>
