/**
 * @file
 * Adds a footer link that lets a person turn the flying bats off and on.
 *
 * The choice is kept in the browser (localStorage, key 'bats-off'). A small
 * script in the head applies it before the page is drawn; see
 * bats_preprocess_html() in template.php.
 */
(function ($) {

  'use strict';

  /**
   * Reads or writes the stored choice, without failing if storage is blocked.
   */
  function batsStore(value) {
    try {
      if (value === undefined) {
        return window.localStorage.getItem('bats-off') === '1';
      }
      if (value) {
        window.localStorage.setItem('bats-off', '1');
      }
      else {
        window.localStorage.removeItem('bats-off');
      }
    }
    catch (e) {}
    return value;
  }

  Backdrop.behaviors.batsToggle = {
    attach: function (context, settings) {
      // Only when the flying bats are on in the theme settings.
      if (!$('body').hasClass('bats-flying')) {
        return;
      }

      $('.l-footer-inner', context).once('bats-toggle', function () {
        var $html = $('html');
        var $button = $('<button type="button" class="bats-toggle"></button>');

        function label() {
          var off = $html.hasClass('bats-off');
          $button
            .text(off ? Backdrop.t('Turn the flying bats on') : Backdrop.t('Turn the flying bats off'))
            .attr('aria-pressed', off ? 'true' : 'false');
        }

        // The head script covers browsers where storage works; this covers the
        // case where it was written before this page loaded.
        $html.toggleClass('bats-off', batsStore() || $html.hasClass('bats-off'));
        label();

        $button.on('click', function () {
          var off = !$html.hasClass('bats-off');
          $html.toggleClass('bats-off', off);
          batsStore(off);
          label();
        });

        $(this).append($('<div class="bats-toggle-wrapper"></div>').append($button));
      });
    }
  };

})(jQuery);
