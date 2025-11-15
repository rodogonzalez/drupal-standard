/**
 * @file
 * Global utilities.
 *
 */


 document.addEventListener('DOMContentLoaded', () => {
        const elementsToAnimate = document.querySelectorAll('.animated-element');

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    //const animationClass =   element.dataset.animationClass;
                    element.classList.remove('animated-element')
                    //
                    element.classList.add("animate__animated");
                    element.classList.add("animate__fadeIn");



                    //animate__bounce
                    //element.classList.add(animationClass);
                    observer.unobserve(element); // Stop observing after the first animation


                    console.log("aquiioiiii ");
                }
            });
        }, {
            threshold: 0.3
        }); // Trigger when 50% of the element is visible

        elementsToAnimate.forEach(element => {
            observer.observe(element);

        });
    });



(function (Drupal) {

  'use strict';

  Drupal.behaviors.super_info = {
    attach: function (context, settings) {

    }
  };

})(Drupal);







