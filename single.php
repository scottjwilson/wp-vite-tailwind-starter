<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<main class="site-main bg-gray-100 py-8">
  <article class="max-w-4xl mx-auto bg-white rounded-lg shadow-sm">

    <!-- Post Header -->
    <header class="px-6 py-8">
      <?php
      $categories = get_the_category();
      if ( ! empty( $categories ) ) : ?>
        <div class="flex items-center justify-center gap-2 mb-4">
          <?php foreach ( array_slice( $categories, 0, 2 ) as $category ) : ?>
            <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="text-blue-600 text-xs font-bold uppercase tracking-wide">
              <?php echo esc_html( $category->name ); ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <p class="text-sm text-gray-500 text-center mb-4"><?php echo get_the_date( 'M j, Y' ); ?></p>

      <h1 class="text-3xl md:text-4xl font-bold text-center"><?php the_title(); ?></h1>
    </header>

    <!-- Featured Image -->
    <?php if ( has_post_thumbnail() ) : ?>
      <div class="px-6">
        <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto rounded-lg' ) ); ?>
      </div>
    <?php endif; ?>

    <!-- Content -->
    <div class="px-6 py-8">
      <div class="prose max-w-none">
        <?php the_content(); ?>
      </div>

      <!-- Post Footer -->
      <?php if ( ! empty( $categories ) ) : ?>
        <div class="mt-12 pt-8 border-t border-gray-200">
          <div class="flex items-center gap-2 flex-wrap">
            <span class="text-sm text-gray-600 font-medium">Categories:</span>
            <?php foreach ( $categories as $category ) : ?>
              <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="text-blue-600 hover:underline text-sm font-medium">
                <?php echo esc_html( $category->name ); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </article>

  <!-- Related Posts -->
  <?php
  $related_posts = new WP_Query( array(
    'post_type' => 'post',
    'posts_per_page' => 3,
    'post__not_in' => array( get_the_ID() ),
    'category__in' => wp_list_pluck( $categories, 'term_id' ),
    'orderby' => 'rand',
  ) );

  if ( $related_posts->have_posts() ) : ?>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <h2 class="text-2xl font-bold mb-8">Related Articles</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <?php while ( $related_posts->have_posts() ) : $related_posts->the_post(); ?>
          <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
            <a href="<?php the_permalink(); ?>" class="block">
              <?php if ( has_post_thumbnail() ) : ?>
                <div class="aspect-video overflow-hidden">
                  <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-full object-cover' ) ); ?>
                </div>
              <?php endif; ?>
              <div class="p-6">
                <h3 class="text-lg font-bold mb-2"><?php the_title(); ?></h3>
                <p class="text-sm text-gray-500"><?php echo get_the_date( 'M j, Y' ); ?></p>
              </div>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
    </section>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>
</main>

<?php endwhile; ?>

<?php get_footer(); ?>
