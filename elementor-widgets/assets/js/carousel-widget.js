(function ($) {
  $(document).ready(function () {
    console.log("Carousel widget loaded");

    // Initialize Slick sliders
    $(".carousel").each(function () {
      var $carousel = $(this);

      // Check if already initialized
      if ($carousel.attr("data-slick-initialized") === "true") {
        return;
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

      // Mark as initialized
      $carousel.attr("data-slick-initialized", "true");
    });
  });
})(jQuery);
