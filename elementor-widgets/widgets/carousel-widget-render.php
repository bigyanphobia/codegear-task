<?php
$settings = $this->get_settings_for_display();

if (empty($settings['slides'])) {
    return;
}

$slider_id = 'carousel-slider-' . $this->get_id();

?>
<section class="carousel-container">
    <figure class="carousel-container__left">
        <img class="carousel-container__main-image" src="<?php echo esc_url($settings['main_image']['url']); ?>" alt="Main Image">
    </figure>
    <section class="carousel-container__right">
        <h1 class="carousel-section__heading"><?php echo esc_html($settings['heading']); ?></h1>
        <div class="carousel" id="<?php echo esc_attr($slider_id); ?>" data-slick-initialized="false">
            <?php foreach ($settings['slides'] as $slide) : ?>
                <article class="carousel-slide">
                    <article class="carousel-card">
                        <?php if (!empty($slide['image']['url'])) : ?>
                            <figure class="carousel-card__image">
                                <p class="carousel-card__tag"><?php echo esc_html($slide['tag']); ?></p>
                                <img class="image-container"
                                    src="<?php echo esc_url($slide['image']['url']); ?>"
                                    alt="<?php echo esc_attr($slide['title'] ?: 'Card Image'); ?>">
                            </figure>
                        <?php endif; ?>

                        <section class="carousel-card__content">
                            <div class="carousel-card__section-title">
                                <?php if (!empty($slide['title'])) : ?>
                                    <h3 class="carousel-card__title">
                                        <?php echo esc_html($slide['title']); ?>
                                    </h3>
                                <?php endif; ?>

                                <?php if (!empty($slide['description'])) : ?>
                                    <p class="carousel-card__description">
                                        <?php echo esc_html($slide['description']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="carousel-card__meta">
                                <div class="price-link">
                                    <?php if (!empty($slide['price'])) : ?>
                                        <span class="carousel-card__price">
                                            <?php echo esc_html($slide['price']); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($slide['unit'])) : ?>
                                        <span class="carousel-card__unit">
                                            <?php echo esc_html($slide['unit']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($slide['link']['url'])) : ?>
                                    <a href="<?php echo esc_url($slide['link']['url']); ?>" target="<?php echo $slide['link']['is_external'] ? '_blank' : '_self'; ?>" rel="<?php echo $slide['link']['nofollow'] ? 'nofollow' : ''; ?>">
                                        <img src="/wp-content/uploads/2026/03/arrow-right.svg" alt="Link Icon">
                                    </a>

                                <?php endif; ?>
                                </footer>
                        </section>
                    </article>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="carousel-section__description"><?php echo esc_html($settings['section_description']); ?></p>
    </section>
</section>