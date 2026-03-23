(function ($) {
  "use strict";

  function initCarousel($carousel) {
    // Already initialized — destroy first to re-init cleanly
    if ($carousel.attr("data-slick-initialized") === "true") {
      $carousel.slick("unslick");
      $carousel.attr("data-slick-initialized", "false");
    }

    $carousel.slick({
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

    $carousel.attr("data-slick-initialized", "true");
  }

  function initAllCarousels($scope) {
    var $carousels = $scope
      ? $scope.find(".carousel")
      : $(".carousel");

    $carousels.each(function () {
      initCarousel($(this));
    });
  }

  // --- Frontend (published page) ---
  $(document).ready(function () {
    // Only run on the frontend, not inside the Elementor editor iframe
    if (typeof elementorFrontend === "undefined" || !elementorFrontend.isEditMode()) {
      initAllCarousels(null);
    }
  });

  // --- Elementor editor ---
  $(window).on("elementor/frontend/init", function () {
    if (!elementorFrontend.isEditMode()) {
      return;
    }

    // Fires every time any widget finishes rendering in the editor
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/mytheme_card.default",
      function ($scope) {
        initAllCarousels($scope);
      }
    );
  });
})(jQuery);