/**
 * @file
 * Bats behaviors: a switch in the header that lets a person turn the animated bat
 * effects off and on, and an easter egg (one roosting bat flies away when touched).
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
      if (!$('body').hasClass('bats-effects')) {
        return;
      }

      $('.l-header', context).once('bats-toggle', function () {
        var $html = $('html');
        var $switch = $('<button type="button" class="bats-toggle" role="switch"></button>');
        var $state = $('<span class="bats-toggle-state" aria-hidden="true"></span>');

        // The visible label is "Bat effects" plus On or Off; the icon is
        // drawn by CSS. On narrow screens only the icon shows.
        $switch.append('<span class="bats-toggle-icon" aria-hidden="true"></span>')
          .append($('<span class="bats-toggle-text"></span>').text(Backdrop.t('Bat effects') + ': ').append($state));

        function update() {
          var off = $html.hasClass('bats-off');
          $state.text(off ? Backdrop.t('Off') : Backdrop.t('On'));
          $switch.attr('aria-checked', off ? 'false' : 'true')
            .attr('title', off ? Backdrop.t('Turn the bat effects on') : Backdrop.t('Turn the bat effects off'));
        }

        // The head script covers browsers where storage works; this covers the
        // case where it was written before this page loaded.
        $html.toggleClass('bats-off', batsStore() || $html.hasClass('bats-off'));
        update();

        $switch.on('click', function () {
          var off = !$html.hasClass('bats-off');
          $html.toggleClass('bats-off', off);
          batsStore(off);
          update();
        });

        $(this).append($('<div class="bats-toggle-wrapper"></div>').append($switch));
      });
    }
  };

  /**
   * Easter egg: the fifth roosting bat in the footer flies away when someone
   * hovers over it (or taps it), and comes back to the roost 20 seconds later.
   *
   * Only when the flying bats are on in the theme settings and the device is
   * not set to reduce motion. The person's own off switch is handled in CSS.
   */
  Backdrop.behaviors.batsEgg = {
    attach: function (context, settings) {
      if (!$('body').hasClass('bats-effects')) {
        return;
      }
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
      }

      $('.l-footer', context).once('bats-egg', function () {
        var $footer = $(this);

        function addBat(returning) {
          var $egg = $('<div class="bats-egg" aria-hidden="true"></div>');
          var awake = false;

          if (returning) {
            $egg.addClass('bats-egg-return').one('animationend', function () {
              $egg.removeClass('bats-egg-return');
            });
          }

          $egg.on('mouseenter touchstart click', function () {
            if (awake) {
              return;
            }
            awake = true;
            // Start as a flying bat at the roost's position, in window coordinates.
            var rect = $egg[0].getBoundingClientRect();
            var rem = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 16;
            $egg.removeClass('bats-egg-return').addClass('bats-egg-awake').css({
              top: Math.round(rect.top) + 'px',
              left: Math.round(rect.left + rect.width / 2 - 1.6 * rem) + 'px'
            });
          });

          $egg.on('animationend', function (event) {
            if (event.originalEvent && event.originalEvent.animationName === 'bats-egg-away') {
              $egg.remove();
              window.setTimeout(function () {
                addBat(true);
              }, 20000);
            }
          });

          $footer.append($egg);
        }

        $footer.addClass('bats-egg-ready');
        addBat(false);
      });
    }
  };

})(jQuery);
