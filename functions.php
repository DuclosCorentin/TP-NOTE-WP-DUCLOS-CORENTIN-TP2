<?php

function register_randonnee_cpt() {

    $labels = array(
        'name'               => 'Randonnées',
        'singular_name'      => 'Randonnée',
        'menu_name'          => 'Randonnées',
        'add_new'            => 'Ajouter Randonnées',
        'add_new_item'       => 'Ajouter Nouvelle Randonnée',
        'edit_item'          => 'Éditer Randonnée',
        'new_item'           => 'Nouvelle Randonnée',
        'view_item'          => 'Voir Randonnées',
        'search_items'       => 'Chercher Randonnées',
        'not_found'          => 'Aucune Randonnées Trouvé',
        'not_found_in_trash' => 'Aucun Randonnée dans la Corbeille',
        'featured_image'    => 'Image à la Une',
        'set_featured_image' => 'Définir l\'Image à la Une',
        'remove_featured_image' => 'Retirer l\'Image à la Une',
    );

    $args = array(
        'labels'             => $labels,
        'description'        => 'Custom post type for Randonnées',
        'public'             => true,
        'has_archive'        => true,
        'show_in_rest'       => true, // Gutenberg / API REST
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite'            => array('slug' => 'randonnee'),
        );

    register_post_type('randonnee', $args);
}

add_action('init', 'register_randonnee_cpt');

function outdoor_register_difficulte_taxonomy() {
    register_taxonomy(
        'difficulte',
        ['randonnee'], // associé au slug
        [
            'labels' => [
                'name' => 'Difficultes',
                'singular_name' => 'Difficulte',
            ],
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
            'rewrite' => ['slug' => 'difficulte'],
        ],
    );
}

add_action('init', 'outdoor_register_difficulte_taxonomy');