<?php get_header(); ?>

<main class="site-main">
  <!-- Category Header -->
  <section class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold mb-4"><?php single_cat_title(); ?></h1>
      <?php if ( category_description() ) : ?>
        <p class="text-xl text-gray-300"><?php echo wp_strip_all_tags( category_description() ); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Category Posts -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <?php if ( have_posts() ) : ?>
        <div class="space-y-6">
          <?php while ( have_posts() ) : the_post(); ?>
            <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
              <a href="<?php the_permalink(); ?>" class="block">
                <div class="md:flex">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <div class="md:w-1/3 flex-shrink-0">
                      <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
                    </div>
                  <?php endif; ?>
                  <div class="<?php echo has_post_thumbnail() ? 'md:w-2/3' : 'w-full'; ?> p-6">
                    <h2 class="text-xl font-bold mb-2"><?php the_title(); ?></h2>
                    <p class="text-sm text-gray-500 mb-3"><?php echo get_the_date( 'F j, Y' ); ?></p>
                    <?php if ( has_excerpt() ) : ?>
                      <p class="text-gray-700"><?php echo esc_html( get_the_excerpt() ); ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              </a>
            </article>
          <?php endwhile; ?>
        </div>

        <div class="mt-12 flex justify-center">
          <?php
          the_posts_pagination( array(
            'mid_size' => 2,
            'prev_text' => __( '&larr; Previous', 'developer starter' ),
            'next_text' => __( 'Next &rarr;', 'developer starter' ),
          ) );
          ?>
        </div>
      <?php else : ?>
        <p class="text-gray-600">No posts found in this category.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
