<?php if (is_active_sidebar('sidebar-1')) : ?>
    <aside class="bg-white rounded-xl shadow-sm p-6">
        <?php dynamic_sidebar('sidebar-1'); ?>
    </aside>
<?php else : ?>
    <aside class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold mb-4">About</h2>
        <p class="text-gray-600 text-sm">
            This is a starter theme built with Tailwind CSS v4. Add widgets to this sidebar from the WordPress admin.
        </p>
    </aside>
<?php endif; ?>
