<?php

add_action('elementor/widgets/register', function ($widgets_manager) {

    require_once __DIR__ . '/widgets/carousel-widget.php';

    $widgets_manager->register(new \Carousel_Widget());
});
