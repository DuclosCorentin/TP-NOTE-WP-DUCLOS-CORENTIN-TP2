<?php
$post_id = get_the_ID();

$rando_distance = get_field('distance_km');
$rando_duree = get_field('duree');        
$rando_image = get_field('image');

if (have_rows('points_interets')):
    while (have_rows('points_interets')): the_row();
        $name = get_sub_field('nom');
        $difficile = get_sub_field('acces_difficile');
    endwhile;
endif;

?>

<section>

        <h2>Nom de la randonnée : <?= $name; ?></h2>
        <img src ="<?= $rando_image; ?>" alt ="Image randonnée" />
        <p>La randonnée est-elle difficille d'accès (1= oui, vide = non) ? <?= $difficile; ?></p>

        <p> Durée de la Randonnée : <?= $rando_duree; ?> ainsi que la distance : <?= $rando_distance; ?></p>

    
</section>
