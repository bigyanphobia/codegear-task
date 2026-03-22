// Import Slick - adds jQuery plugin methods
// eslint-disable-next-line no-unused-vars
import Slick from 'slick-carousel';
import '../css/carousel.css';

// Wait for jQuery to be available when using ES modules
function waitForJQuery(callback, attempts = 0) {
  if (typeof window.jQuery !== 'undefined') {
    callback();
  } else if (attempts < 50) {
    // Check every 100ms for up to 5 seconds
    setTimeout(() => waitForJQuery(callback, attempts + 1), 100);
  } else {
    console.error('jQuery did not load within 5 seconds. Carousel will not work.');
  }
}

function initializeCarousels() {
  console.log('Carousel widget loaded');

  // Initialize Slick sliders
  const carousels = document.querySelectorAll('.carousel');
  
  carousels.forEach(function ($carousel) {
    // Check if already initialized
    if ($carousel.getAttribute('data-slick-initialized') === 'true') {
      return;
    }

    // Initialize with Slick
    const $jqueryCarousel = window.jQuery($carousel);
    
    $jqueryCarousel.slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      arrows: true,
      accessibility: true,
      variableWidth: false,
      focusOnSelect: false,
      centerMode: false,
      responsive: [
        {
          breakpoint: 1440,
          settings: {
            slidesToShow: 2,
            slidesToScroll: 1,
          },
        },
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
          },
        },
      ],
    });

    // Mark as initialized
    $carousel.setAttribute('data-slick-initialized', 'true');
  });
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function () {
    waitForJQuery(initializeCarousels);
  });
} else {
  // DOM is already loaded
  waitForJQuery(initializeCarousels);
}
