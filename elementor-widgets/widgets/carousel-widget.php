<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit;

class Carousel_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'mytheme_card';
    }

    public function get_title()
    {
        return 'Carousel Widget';
    }

    public function get_icon()
    {
        return 'eicon-post';
    }

    public function get_categories()
    {
        return ['layout'];
    }

    public function get_style_depends()
    {
        return ['carousel-widget-style'];
    }

    public function get_script_depends()
    {
        return ['carousel-widget-script'];
    }

    protected function register_controls()
    {
        // Include controls from separate file
        require_once __DIR__ . '/carousel-widget-controls.php';
    }

    protected function render()
    {
        // Include render from separate file
        require_once __DIR__ . '/carousel-widget-render.php';
    }
}
