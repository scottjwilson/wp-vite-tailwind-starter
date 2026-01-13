<?php get_header(); ?>

<main class="site-main">
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold mb-6"><?php bloginfo( 'name' ); ?></h1>
      <p class="text-xl text-gray-600 mb-8"><?php bloginfo( 'description' ); ?></p>

      <?php if ( have_posts() ) : ?>
        <div class="grid md:grid-cols-3 gap-8">
          <?php while ( have_posts() ) : the_post(); ?>
            <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
              <a href="<?php the_permalink(); ?>" class="block">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="aspect-video overflow-hidden">
                    <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-full object-cover' ) ); ?>
                  </div>
                <?php endif; ?>
                <div class="p-6">
                  <h2 class="text-xl font-bold mb-2"><?php the_title(); ?></h2>
                  <p class="text-sm text-gray-500"><?php echo get_the_date(); ?></p>
                </div>
              </a>
            </article>
          <?php endwhile; ?>
        </div>
      <?php else : ?>
        <p class="text-gray-600">No posts found.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
