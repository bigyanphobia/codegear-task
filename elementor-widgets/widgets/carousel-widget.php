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
    //added content template for the widget to load Slick Slider JS while editing
    protected function content_template()
    {
?>
        <#
            var sliderId='carousel-slider-preview' ;
            #>
            <section class="carousel-container">
                <figure class="carousel-container__left">
                    <# if ( settings.main_image && settings.main_image.url ) { #>
                        <img class="carousel-container__main-image"
                            src="{{ settings.main_image.url }}"
                            alt="Main Image">
                        <# } #>
                </figure>

                <section class="carousel-container__right">
                    <# if ( settings.heading ) { #>
                        <h1 class="carousel-section__heading">{{{ settings.heading }}}</h1>
                        <# } #>

                            <div class="carousel" id="{{ sliderId }}" data-slick-initialized="false">
                                <# if ( settings.slides ) {
                                    _.each( settings.slides, function( slide ) { #>
                                    <article class="carousel-slide">
                                        <article class="carousel-card">
                                            <# if ( slide.image && slide.image.url ) { #>
                                                <figure class="carousel-card__image">
                                                    <# if ( slide.tag ) { #>
                                                        <p class="carousel-card__tag">{{ slide.tag }}</p>
                                                        <# } #>
                                                            <img class="image-container"
                                                                src="{{ slide.image.url }}"
                                                                alt="{{ slide.title || 'Card Image' }}">
                                                </figure>
                                                <# } #>

                                                    <section class="carousel-card__content">
                                                        <div class="carousel-card__section-title">
                                                            <# if ( slide.title ) { #>
                                                                <h3 class="carousel-card__title">{{ slide.title }}</h3>
                                                                <# } #>
                                                                    <# if ( slide.description ) { #>
                                                                        <p class="carousel-card__description">{{ slide.description }}</p>
                                                                        <# } #>
                                                        </div>

                                                        <div class="carousel-card__meta">
                                                            <div class="price-link">
                                                                <# if ( slide.price ) { #>
                                                                    <span class="carousel-card__price">{{ slide.price }}</span>
                                                                    <# } #>
                                                                        <# if ( slide.unit ) { #>
                                                                            <span class="carousel-card__unit">{{ slide.unit }}</span>
                                                                            <# } #>
                                                            </div>
                                                            <# if ( slide.link && slide.link.url ) { #>
                                                                <a href="{{ slide.link.url }}">
                                                                    <img src="/wp-content/uploads/2026/03/arrow-right.svg" alt="Link Icon">
                                                                </a>
                                                                <# } #>
                                                        </div>
                                                    </section>
                                        </article>
                                    </article>
                                    <# }); #>
                                        <# } #>
                            </div>

                            <# if ( settings.section_description ) { #>
                                <p class="carousel-section__description">{{ settings.section_description }}</p>
                                <# } #>
                </section>
            </section>
    <?php
    }
}
