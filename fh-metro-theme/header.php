<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
  <div class="site-title">
    <?php
    if (has_custom_logo()) {
      the_custom_logo();
    } else {
      ?>
      <a href="<?php echo home_url(); ?>">
        <?php bloginfo('name'); ?>
      </a>
      <?php
    }
    ?>
  </div>

  <nav>
    <?php wp_nav_menu(array('theme_location' => 'main-menu')); ?>
  </nav>
</header>