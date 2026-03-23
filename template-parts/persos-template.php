<?php
$args = array(
    'post_type' => 'characters',
    'posts_per_page' => -1,
    'meta_key' => '_main_char_field',
    'orderby' => 'meta_value_num',

);
$characters_query = new WP_Query($args);
?>
<article id="characters">
    <div class="titre">
        <h3><span class="anime">Les personnages</span></h3>
    </div>
    <!-- Slider main container -->

    <div class="swiper-container">
        <div class="swiper-wrapper">
            <?php foreach ($characters_query->posts as $character) {
                echo '<div class="swiper-slide">';
                echo '<figure>';
                echo get_the_post_thumbnail($character->ID, 'full');
                echo '<figcaption>' . $character->post_title . '</figcaption>';
                echo '</figure>';
                echo '</div>';
            } ?>
        </div>
    </div>
</article>