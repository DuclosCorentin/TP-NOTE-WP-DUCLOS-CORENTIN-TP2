<div class="randonnee-archive-list">
    <?php while (have_posts()): the_post(); 
        $rando_distance = get_field('distance_km');
        $rando_duree = get_field('duree');        
        $rando_image = get_field('image');
    ?>

        <article class="randonnee-archive-item">
            <p> Durée de la Randonnée : <?= $rando_duree; ?> ainsi que la distance : <?= $rando_distance; ?></p>
            <img src ="<?= $rando_image; ?>" alt ="Image randonnée" />
            <a href="<?= get_permalink(); ?>">Voir la randonnée</a>
        </article>
    <?php endwhile; ?>
</div>