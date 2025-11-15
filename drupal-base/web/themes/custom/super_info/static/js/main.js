import '../scss/main.scss';

/**
 * @file
 * theme behaviors.
 */

(function (Drupal) {
  'use strict';
  Drupal.behaviors.cryptotaller = {
    attach(context, settings) {

      if (!jQuery) {
        // jQuery is not loaded
        alert("It requires JQUERY , but it looks it is not installed so there could parts working wrong");
        return;
      }
      
      $ = jQuery;
     
    }
  };
}(Drupal));