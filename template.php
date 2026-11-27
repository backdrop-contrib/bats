<?php
/**
 * @file
 * Template overrides and Design Tokens integration for the Bats theme.
 */

/**
 * Returns the Midnight Cave palette: Bats' default token values.
 *
 * Used for the token defaults and for the preset scheme. These values must
 * match css/bats-variables.css, the static fallback used when the Design
 * Tokens module is not active.
 *
 * @return array
 *   Token values keyed by token name.
 */
function bats_palette() {
  return array(
    'color-primary'      => '#0b1026',
    'color-primary-text' => '#ecebf5',
    'color-primary-link' => '#f2e6b1',
    'color-secondary'    => '#ff7a3d',

    'color-header-bg'    => '#0b1026',
    'color-header-text'  => '#ecebf5',

    'color-hero'         => '#1b1f4b',
    'color-hero-text'    => '#ecebf5',
    'color-hero-link'    => '#f2e6b1',

    'button-bg'          => '#ff7a3d',
    'button-text'        => '#0b1026',
    'button-bg-hover'    => '#ff9560',

    'link-color'          => '#f2e6b1',
    'link-color-hover'    => '#ff9560',
    'link-color-visited'  => '#c3a6ff',
    'link-color-inverted' => '#f2e6b1',
    'color-text-inverted' => '#ecebf5',

    'color-card-bg'      => '#151b3d',
    'color-page-bg'      => '#0d1229',
    'color-page-text'    => '#ecebf5',
    'color-bats'         => '#5a63ad',

    'color-block-1'      => '#0b1026',
    'color-block-2'      => '#1b1f4b',
    'color-block-3'      => '#2a1c4e',
    'color-block-4'      => '#14323f',
    'color-block-5'      => '#3a1f2e',
    'color-block-6'      => '#2b2f5e',
    'color-block-7'      => '#14382f',
    'color-block-8'      => '#4a3512',
    'color-block-9'      => '#171320',

    'font-heading'       => "'Bangers', cursive",
  );
}

/**
 * Implements hook_design_tokens_info_alter().
 *
 * Opera declares the tokens. Bats changes their defaults to the Midnight Cave
 * palette, adds page background and text tokens (Opera's pages are light, so
 * it has none), replaces Opera's preset schemes, and also removes its own
 * static variables file when Design Tokens is active.
 */
function bats_design_tokens_info_alter(array &$info, $theme_name) {
  if ($theme_name !== 'bats') {
    return;
  }

  $palette = bats_palette();

  $info['groups']['page'] = t('Page Background, Text & Bats');
  $info['tokens']['color-page-bg'] = array(
    'label'   => t('Page background'),
    'type'    => 'color',
    'default' => $palette['color-page-bg'],
    'group'   => 'page',
  );
  $info['tokens']['color-page-text'] = array(
    'label'   => t('Page text'),
    'type'    => 'color',
    'default' => $palette['color-page-text'],
    'group'   => 'page',
  );
  $info['tokens']['color-bats'] = array(
    'label'   => t('Bat color'),
    'type'    => 'color',
    'default' => $palette['color-bats'],
    'group'   => 'page',
  );

  // Show the new group with the site colors.
  if (!empty($info['sections'])) {
    foreach ($info['sections'] as $key => $section) {
      if (in_array('header', $section['groups'])) {
        $info['sections'][$key]['groups'][] = 'page';
        break;
      }
    }
  }

  foreach ($palette as $token_name => $value) {
    if (isset($info['tokens'][$token_name])) {
      $info['tokens'][$token_name]['default'] = $value;
    }
  }

  // Opera's schemes are light-themed. Bats offers its own.
  $scheme_tokens = array_diff_key($palette, array('font-heading' => TRUE));
  $info['schemes'] = array(
    'midnight_cave' => array(
      'title'  => t('Midnight Cave'),
      'tokens' => $scheme_tokens,
    ),
  );

  // Remove Opera's static variables file and Bats' own.
  $info['variables_file'] = array('css/opera-variables.css', 'css/bats-variables.css');
}

/**
 * Implements hook_preprocess_page().
 *
 * Backdrop has no html preprocess hook; the page's classes become the body's
 * classes. Adds:
 * - 'bats-effects' when the animated effects are turned on in the theme
 *   settings, plus a tiny script in the head that applies a person's own
 *   choice to turn them off (kept in their browser) before the page is
 *   drawn, so there is no flash of flying bats.
 * - 'bats-404' on "page not found" pages, for the lost-bats decoration.
 */
function bats_preprocess_page(&$variables) {
  if (theme_get_setting('animated_effects', 'bats')) {
    $variables['classes'][] = 'bats-effects';
    backdrop_add_js("try{if(localStorage.getItem('bats-off')==='1'){document.documentElement.classList.add('bats-off');}}catch(e){}", array(
      'type' => 'inline',
      'scope' => 'header',
      'group' => JS_LIBRARY,
      'weight' => -1000,
    ));
  }

  if (strpos((string) backdrop_get_http_header('status'), '404') === 0) {
    $variables['classes'][] = 'bats-404';
  }
}
