<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <nav class="bg-gray-900 text-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center">
          <a href="<?php echo home_url(); ?>" class="text-xl font-bold">
            <?php bloginfo( 'name' ); ?>
          </a>
        </div>
        <div class="hidden md:flex items-center space-x-8">
          <?php wp_nav_menu([
            'theme_location' => 'menuTop',
            'container' => false,
            'menu_class' => 'flex space-x-8',
            'fallback_cb' => false,
            'walker' => new Custom_Tailwind_Walker(),
          ]); ?>
        </div>
      </div>
    </div>
  </nav>
</header>
