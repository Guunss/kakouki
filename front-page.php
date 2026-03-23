<?php

get_header();
?>

    <main id="primary" class="site-main">
        <section class="banner">
            <video autoplay muted loop id="koukaki-video"
                poster="<?php echo get_template_directory_uri() . '/assets/images/banner.png'; ?>">
                <source src="<?php echo get_stylesheet_directory_uri() . '/assets/videos/Studio+Koukaki-video+header+sans+son.mp4'; ?>" type="video/mp4" />
            </video>
            <div class="logo">
                <div class="paralax" data-0="transform: translateY(0px);" data-500="transform: translateY(150px);">
                    <img src="<?php echo get_template_directory_uri() . '/assets/images/logo.png'; ?> " alt="logo Fleurs d'oranger & chats errants">
                </div>
            </div>
        </section>
        <section id="story" class="story">
            <h2><span class="anime">L'histoire</span></h2>
            <article id="" class="story__article">
                <p><?php echo get_theme_mod('story'); ?></p>
            </article>

            <?php get_template_part('template-parts/persos-template'); ?>

            <article id="place">
                <div>
                    <h3><span class="anime">Le Lieu</span></h3>
                    <img id="nuage_lieu" src="<?php echo get_stylesheet_directory_uri() . '/assets/images/nuage_lieu.png'; ?>" alt="nuage qui bougent vers la gauche quand scroll vers le bas" />
                    <p><?php echo get_theme_mod('place'); ?></p>
                </div>
            </article>
        </section>


        <section id="studio">
            <h2><span class="anime">Studio Koukaki</span></h2>
            <div>
                <p>Acteur majeur de l'animation, Koukaki est un studio intégré fondé en 2012 qui créé, produit et distribue des programmes originaux dans plus de 190 pays pour les enfants et les adultes. Nous avons deux sections en activité : le long métrage et le court métrage. Nous développons des films fantastiques, principalement autour de la culture de notre pays natal, le Japon.</p>
                <p>Avec une créativité et une capacité d'innovation mondialement reconnues, une expertise éditoriale et commerciale à la pointe de son industrie, le Studio Koukaki se positionne comme un acteur incontournable dans un marché en forte croissance. Koukaki construit chaque année de véritables succès et capitalise sur de puissantes marques historiques. Cette année, il vous présente “Fleurs d'oranger et chats errants”.</p>
            </div>
        </section>
        <?php get_template_part('template-parts/oscar-template'); ?>
    </main><!-- #main -->

<?php
get_footer();
