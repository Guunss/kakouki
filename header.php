<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Fleurs_d\'oranger_&_Chats_errants
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'foce' ); ?></a>
 
	<header id="masthead" class="site-header">
        <div class="enteteSite">
            <div class="title-container">
                <a class="titre-site" href="#"><?php bloginfo('name'); ?></a>
            </div>
            <div id="burger-menu">
                <span class="trait"></span>
                <span class="trait"></span>
                <span class="trait"></span>
            </div>
        </div>
        <div id="menu">
            <nav>
                <ul>
                    <li id="logo-menu"><img class="logo_menu" src="<?php echo get_stylesheet_directory_uri() . '/assets/images/logo_menu.png'; ?> " alt="Fleurs d'oranger & chats errants"></li>
                    <li><a href="#story">Histoire</a></li>
                    <li><a href="#characters">Personnages</a></li>
                    <li id="place-menu"><a href="#place">Lieu</a></li>
                    <li><a href="#studio">Studio</a></li>
                </ul>
                <p>STUDIO KOUKAKI</p>
            </nav>
            <div class="fleurs">
                <img class="orchid" src="<?php echo get_template_directory_uri() . '/assets/images/orchid.png'; ?>" alt="orchidée violette qui tourne"/>
                <img class="sunflower" src="<?php echo get_template_directory_uri() . '/assets/images/Sunflower.png'; ?>" alt="fleur avec des pétales blanches qui tourne"/>
                <img class="flower" src="<?php echo get_template_directory_uri() . '/assets/images/flower.png'; ?>" alt="petites fleurs rouge qui tourne"/>
                <img class="random-flower" src="<?php echo get_template_directory_uri() . '/assets/images/random_flower.png'; ?>" alt="fleur mauve qui tourne"/>
                <img class="hibiscus" src="<?php echo get_template_directory_uri() . '/assets/images/hibiscus.png'; ?>" alt="petites fleurs rouge qui tourne"/>
            </div>
            <div class="chats">
                <img class="cat-blue" src="<?php echo get_stylesheet_directory_uri() . '/assets/images/cat_blue.png'; ?>" alt="chat bleu qui flotte"/>
                <img class="cat-black" src="<?php echo get_stylesheet_directory_uri() . '/assets/images/cat_black.png'; ?>" alt="chat noir qui flotte"/>
                <img class="cat-orange" src="<?php echo get_stylesheet_directory_uri() . '/assets/images/cat_orange.png'; ?>" alt="chat orange qui flotte"/>
           </div>
        </div>
		<!-- #site-navigation -->
	</header><!-- #masthead -->
