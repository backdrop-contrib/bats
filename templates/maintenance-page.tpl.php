<?php
/**
 * @file
 * Bats theme implementation to display the maintenance page.
 *
 * Like Opera's, with bats flying across the moon in place of the dragon. Uses
 * Opera's header classes so the Design Tokens colors apply.
 *
 * Available variables:
 * - $base_path: The base URL path of the Backdrop installation.
 * - $front_page: The URL of the home page.
 * - $logo: The path to the logo image.
 * - $site_name: The name of the site.
 * - $site_slogan: The site slogan.
 * - $head_title: The title of the page.
 * - $title: The page title.
 * - $content: The main content of the page.
 * - $messages: Status/warning/error messages.
 *
 * @see template_preprocess_maintenance_page()
 */
?>
<!DOCTYPE html>
<html<?php print backdrop_attributes($html_attributes); ?>>

<head>
  <?php print backdrop_get_html_head(); ?>
  <title><?php print $head_title; ?></title>
  <?php print backdrop_get_css(); ?>
  <?php print backdrop_get_js(); ?>
</head>

<body class="<?php print implode(' ', $classes); ?>">

  <div class="l-header" role="banner">
    <div class="l-header-inner maintenance-header-inner">
      <?php if ($logo || $site_name || $site_slogan): ?>
        <div class="header-identity-wrapper">
          <?php if ($logo || $site_name): ?>
            <div class="header-site-name-wrapper">
              <a href="<?php print $front_page; ?>" title="<?php print t('Home'); ?>" class="header-site-name-link" rel="home">
                <?php if ($logo): ?>
                  <div class="header-logo-wrapper">
                    <img src="<?php print $logo; ?>" alt="<?php print t('Home'); ?>" class="header-logo" />
                  </div>
                <?php endif; ?>
                <?php if ($site_name): ?>
                  <strong><?php print $site_name; ?></strong>
                <?php endif; ?>
              </a>
            </div>
          <?php endif; ?>
          <?php if ($site_slogan): ?>
            <div class="header-site-slogan"><?php print $site_slogan; ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="maintenance-content">
    <div class="maintenance-container">
      <div class="maintenance-image" role="img" aria-label="<?php print t('Bats flying across the moon'); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 200" aria-hidden="true" focusable="false">
          <defs>
            <radialGradient id="bats-glow">
              <stop offset="55%" stop-color="#f2e6b1" stop-opacity="0.22"/>
              <stop offset="100%" stop-color="#f2e6b1" stop-opacity="0"/>
            </radialGradient>
            <symbol id="bats-bat" viewBox="0 2 64 30">
              <path d="M32 7 30 3 28.5 8.5C20 8 10 2 1 5 4 14 10 17 10 17 15 13 20 19 20 19 24 15 28 24 28 24L32 31 36 24C36 24 40 15 44 19 44 19 49 13 54 17 54 17 60 14 63 5 54 2 44 8 35.5 8.5L34 3Z"/>
            </symbol>
          </defs>
          <circle cx="160" cy="100" r="98" fill="url(#bats-glow)"/>
          <circle cx="160" cy="100" r="68" class="bats-moon"/>
          <circle cx="136" cy="78" r="11" class="bats-crater"/>
          <circle cx="188" cy="118" r="15" class="bats-crater"/>
          <circle cx="150" cy="128" r="7" class="bats-crater"/>
          <circle cx="182" cy="76" r="6" class="bats-crater"/>
          <use href="#bats-bat" xlink:href="#bats-bat" class="bats-fly bats-fly-1 bats-dark" x="112" y="72" width="76" height="36"/>
          <use href="#bats-bat" xlink:href="#bats-bat" class="bats-fly bats-fly-2 bats-dark" x="196" y="52" width="38" height="18"/>
          <use href="#bats-bat" xlink:href="#bats-bat" class="bats-fly bats-fly-3" x="52" y="132" width="44" height="21"/>
          <use href="#bats-bat" xlink:href="#bats-bat" class="bats-fly bats-fly-4" x="238" y="142" width="30" height="14"/>
          <use href="#bats-bat" xlink:href="#bats-bat" class="bats-fly bats-fly-5" x="30" y="40" width="24" height="11"/>
        </svg>
      </div>

      <main role="main">
        <?php if (!empty($title)): ?>
          <h1><?php print $title; ?></h1>
        <?php endif; ?>
        <p class="bats-maintenance-note"><?php print t('The bats are hanging upside down while we fix a few things.'); ?></p>
        <?php if (!empty($messages)): print $messages; endif; ?>
        <?php print $content; ?>
      </main>
    </div>
  </div>

</body>
</html>
