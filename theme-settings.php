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

  $form['flying_bats'] = array(
    '#type' => 'checkbox',
    '#title' => t('Show flying bats'),
    '#default_value' => theme_get_setting('flying_bats', $theme_key),
    '#description' => t('Two small bats fly across every page. People can turn them off for themselves with the link in the footer; that choice is kept in their browser. The bats are never shown to people whose device is set to reduce motion.'),
    '#weight' => -10,
  );
}
