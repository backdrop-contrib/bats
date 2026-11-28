<?php
/**
 * @file
 * Template overrides and Design Tokens integration for the Bats theme.
 */

/**
 * Implements hook_design_tokens_info_alter().
 *
 * Opera declares the tokens. Bats adds page background, text and bat color
 * tokens (Opera's pages are light, so it has none), replaces Opera's preset
 * schemes with Midnight Cave, and removes its own static variables file as
 * well as Opera's when Design Tokens is active.
 *
 * Bats' default values, the Midnight Cave palette, are written only in
 * css/bats-variables.css. Design Tokens reads them from there; values in that
 * file override Opera's defaults.
 */
function bats_design_tokens_info_alter(array &$info, $theme_name) {
  if ($theme_name !== 'bats') {
    return;
  }

  $info['groups']['page'] = t('Page Background, Text & Bats');
  $info['tokens']['color-page-bg'] = array(
    'label' => t('Page background'),
    'type'  => 'color',
    'group' => 'page',
  );
  $info['tokens']['color-page-text'] = array(
    'label' => t('Page text'),
    'type'  => 'color',
    'group' => 'page',
  );
  $info['tokens']['color-bats'] = array(
    'label' => t('Bat color'),
    'type'  => 'color',
    'group' => 'page',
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

  // Opera's schemes are light-themed. Bats offers its own; with no 'tokens'
  // it uses the defaults from css/bats-variables.css.
  $info['schemes'] = array(
    'midnight_cave' => array(
      'title' => t('Midnight Cave'),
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
