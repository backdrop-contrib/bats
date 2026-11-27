<?php
/**
 * @file
 * Theme settings for Bats. Opera's settings form is added to this one too.
 */

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function bats_form_system_theme_settings_alter(&$form, &$form_state, $form_id = NULL) {
  $theme_key = isset($form_state['build_info']['args'][0]) ? $form_state['build_info']['args'][0] : 'bats';

  $form['animated_effects'] = array(
    '#type' => 'checkbox',
    '#title' => t('Show animated bat effects'),
    '#default_value' => theme_get_setting('animated_effects', $theme_key),
    '#description' => t('Flying bats, twinkling stars, echo pings around links and buttons, and bats that peek over cards. People can turn them off for themselves with the switch in the header; that choice is kept in their browser. They are never shown to people whose device is set to reduce motion. The sleeping bats, bat bullets and dividers always stay.'),
    '#weight' => -10,
  );
}
