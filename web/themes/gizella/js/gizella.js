/**
 * @file
 * gizella behaviors.
 */

(function ($, Drupal) {

  'use strict';

  /**
   * Behavior description.
   */
  Drupal.behaviors.gizella = {
    attach: function (context, settings) {

      $('body', context).once('gizellaBehaviour').each(function() {

        $('#block-sponsors .sponsor-item').each(function() {
          $(this).prepend('<span class="popup" style="position: absolute; color: #fff; padding: 12px 6px;top: -15px;width: ' + $('a', this).attr('data-width') + 'px;display: none;">' + $('a', this).attr('data-name') + '</span>');
          $(this).css('position', 'relative');
          $('.popup', this).css('left', '-' + (($('a', this).attr('data-width') - 124) / 2) + 'px');
        })
        $('#block-sponsors .sponsor-item').hover(function() {
          $('.popup', this).show();
        },
        function() {
          $('.popup', this).hide();
        })

      })
    }
  };

} (jQuery, Drupal));
